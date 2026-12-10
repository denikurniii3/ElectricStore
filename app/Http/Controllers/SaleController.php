<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $sales = Sale::with('customer')
            ->withCount('saleDetails')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($q) => $q->where('customer_name', 'like', "%{$search}%"));
            })
            ->latest('sale_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('sales.index', compact('sales', 'search'));
    }

    public function create(): View
    {
        $customers = Customer::orderBy('customer_name')->get();
        $products = Product::with('category')->orderBy('product_name')->get();

        $customersJson = $customers->map(fn (Customer $c) => [
            'id' => $c->id,
            'name' => $c->customer_name,
            'phone' => $c->phone,
        ])->values();

        $productsJson = $products->mapWithKeys(fn (Product $p) => [
            $p->id => [
                'id' => $p->id,
                'name' => $p->product_name,
                'brand' => $p->brand,
                'category' => $p->category->category_name ?? '-',
                'price' => (float) $p->price,
                'stock' => (int) $p->stock,
            ],
        ]);

        return view('sales.create', compact('customers', 'products', 'customersJson', 'productsJson'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'sale_date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'customer_id.required' => 'Pelanggan wajib dipilih.',
            'sale_date.required' => 'Tanggal transaksi wajib diisi.',
            'items.required' => 'Minimal harus ada 1 produk dalam transaksi.',
            'items.*.product_id.required' => 'Produk wajib dipilih.',
            'items.*.quantity.min' => 'Jumlah barang minimal 1.',
        ]);

        $mergedItems = $this->mergeItems($validated['items']);

        $sale = DB::transaction(function () use ($validated, $mergedItems) {
            $totalPrice = 0;
            $preparedDetails = [];

            foreach ($mergedItems as $productId => $quantity) {
                $product = Product::lockForUpdate()->findOrFail($productId);

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok produk \"{$product->product_name}\" tidak mencukupi (tersedia: {$product->stock}, diminta: {$quantity}).",
                    ]);
                }

                $price = (float) $product->price;
                $subtotal = $price * $quantity;
                $totalPrice += $subtotal;

                $preparedDetails[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            $sale = Sale::create([
                'customer_id' => $validated['customer_id'],
                'invoice_number' => $this->generateInvoiceNumber($validated['sale_date']),
                'sale_date' => $validated['sale_date'],
                'total_price' => $totalPrice,
            ]);

            foreach ($preparedDetails as $detail) {
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $detail['product']->id,
                    'quantity' => $detail['quantity'],
                    'price' => $detail['price'],
                    'subtotal' => $detail['subtotal'],
                ]);

                $detail['product']->decrement('stock', $detail['quantity']);
            }

            return $sale;
        });

        return redirect()->route('sales.show', $sale)
            ->with('success', "Transaksi {$sale->invoice_number} berhasil disimpan dan stok produk telah diperbarui.");
    }

    public function show(Sale $sale): View
    {
        $sale->load(['customer', 'saleDetails.product.category']);

        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale): View
    {
        $sale->load(['saleDetails.product']);
        $customers = Customer::orderBy('customer_name')->get();
        $products = Product::with('category')->orderBy('product_name')->get();

        $customersJson = $customers->map(fn (Customer $c) => [
            'id' => $c->id,
            'name' => $c->customer_name,
            'phone' => $c->phone,
        ])->values();

        $productsJson = $products->mapWithKeys(fn (Product $p) => [
            $p->id => [
                'id' => $p->id,
                'name' => $p->product_name,
                'brand' => $p->brand,
                'category' => $p->category->category_name ?? '-',
                'price' => (float) $p->price,
                'stock' => (int) $p->stock,
            ],
        ]);

        $existingItemsJson = $sale->saleDetails->map(fn (SaleDetail $d) => [
            'product_id' => $d->product_id,
            'quantity' => $d->quantity,
        ])->values();

        return view('sales.edit', compact('sale', 'customers', 'products', 'customersJson', 'productsJson', 'existingItemsJson'));
    }

    public function update(Request $request, Sale $sale): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'sale_date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'customer_id.required' => 'Pelanggan wajib dipilih.',
            'sale_date.required' => 'Tanggal transaksi wajib diisi.',
            'items.required' => 'Minimal harus ada 1 produk dalam transaksi.',
        ]);

        $mergedItems = $this->mergeItems($validated['items']);

        DB::transaction(function () use ($sale, $validated, $mergedItems) {
            $sale->load('saleDetails');

            // Kembalikan stok dari item sebelumnya sebelum menghitung ulang
            foreach ($sale->saleDetails as $oldDetail) {
                $oldProduct = Product::lockForUpdate()->find($oldDetail->product_id);
                if ($oldProduct) {
                    $oldProduct->increment('stock', $oldDetail->quantity);
                }
            }

            $sale->saleDetails()->delete();

            $totalPrice = 0;
            $preparedDetails = [];

            foreach ($mergedItems as $productId => $quantity) {
                $product = Product::lockForUpdate()->findOrFail($productId);

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok produk \"{$product->product_name}\" tidak mencukupi (tersedia: {$product->stock}, diminta: {$quantity}).",
                    ]);
                }

                $price = (float) $product->price;
                $subtotal = $price * $quantity;
                $totalPrice += $subtotal;

                $preparedDetails[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            $sale->update([
                'customer_id' => $validated['customer_id'],
                'sale_date' => $validated['sale_date'],
                'total_price' => $totalPrice,
            ]);

            foreach ($preparedDetails as $detail) {
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $detail['product']->id,
                    'quantity' => $detail['quantity'],
                    'price' => $detail['price'],
                    'subtotal' => $detail['subtotal'],
                ]);

                $detail['product']->decrement('stock', $detail['quantity']);
            }
        });

        return redirect()->route('sales.show', $sale)
            ->with('success', "Transaksi {$sale->invoice_number} berhasil diperbarui.");
    }

    public function destroy(Sale $sale): RedirectResponse
    {
        DB::transaction(function () use ($sale) {
            $sale->load('saleDetails');

            foreach ($sale->saleDetails as $detail) {
                $product = Product::lockForUpdate()->find($detail->product_id);
                if ($product) {
                    $product->increment('stock', $detail->quantity);
                }
            }

            $sale->delete();
        });

        return redirect()->route('sales.index')
            ->with('success', 'Transaksi berhasil dihapus dan stok produk telah dikembalikan.');
    }

    /**
     * Menggabungkan item dengan product_id yang sama agar stok dihitung akurat.
     *
     * @param  array<int, array{product_id: int|string, quantity: int|string}>  $items
     * @return array<int, int>
     */
    private function mergeItems(array $items): array
    {
        $merged = [];
        foreach ($items as $item) {
            $productId = (int) $item['product_id'];
            $quantity = (int) $item['quantity'];
            $merged[$productId] = ($merged[$productId] ?? 0) + $quantity;
        }

        return $merged;
    }

    private function generateInvoiceNumber(string $saleDate): string
    {
        $datePart = date('Ymd', strtotime($saleDate));
        $prefix = "INV-{$datePart}-";

        $lastInvoice = Sale::where('invoice_number', 'like', "{$prefix}%")
            ->orderByDesc('invoice_number')
            ->value('invoice_number');

        $nextNumber = 1;
        if ($lastInvoice) {
            $parts = explode('-', $lastInvoice);
            $lastSeq = (int) end($parts);
            $nextNumber = $lastSeq + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
