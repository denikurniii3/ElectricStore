<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleDetailController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $saleDetails = SaleDetail::with(['sale.customer', 'product.category'])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('sale', fn ($q) => $q->where('invoice_number', 'like', "%{$search}%"))
                    ->orWhereHas('product', fn ($q) => $q->where('product_name', 'like', "%{$search}%"));
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('sale-details.index', compact('saleDetails', 'search'));
    }

    public function create(): View
    {
        $sales = Sale::with('customer')->latest('sale_date')->latest('id')->get();
        $products = Product::with('category')->orderBy('product_name')->get();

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

        return view('sale-details.create', compact('sales', 'products', 'productsJson'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sale_id' => ['required', 'exists:sales,id'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'sale_id.required' => 'Transaksi penjualan wajib dipilih.',
            'product_id.required' => 'Produk wajib dipilih.',
            'quantity.min' => 'Jumlah minimal 1.',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $qty = (int) $validated['quantity'];

            if ($product->stock < $qty) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok produk \"{$product->product_name}\" tidak mencukupi (tersedia: {$product->stock}).",
                ]);
            }

            $price = (float) $product->price;
            $subtotal = $price * $qty;

            SaleDetail::create([
                'sale_id' => $validated['sale_id'],
                'product_id' => $product->id,
                'quantity' => $qty,
                'price' => $price,
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stock', $qty);
            $this->recalculateSaleTotal((int) $validated['sale_id']);
        });

        return redirect()->route('sale-details.index')
            ->with('success', 'Detail transaksi berhasil ditambahkan, stok & total transaksi diperbarui.');
    }

    public function show(SaleDetail $saleDetail): View
    {
        $saleDetail->load(['sale.customer', 'product.category']);

        return view('sale-details.show', compact('saleDetail'));
    }

    public function edit(SaleDetail $saleDetail): View
    {
        $sales = Sale::with('customer')->latest('sale_date')->latest('id')->get();
        $products = Product::with('category')->orderBy('product_name')->get();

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

        return view('sale-details.edit', compact('saleDetail', 'sales', 'products', 'productsJson'));
    }

    public function update(Request $request, SaleDetail $saleDetail): RedirectResponse
    {
        $validated = $request->validate([
            'sale_id' => ['required', 'exists:sales,id'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'sale_id.required' => 'Transaksi penjualan wajib dipilih.',
            'product_id.required' => 'Produk wajib dipilih.',
            'quantity.min' => 'Jumlah minimal 1.',
        ]);

        DB::transaction(function () use ($saleDetail, $validated) {
            $oldSaleId = $saleDetail->sale_id;

            // Kembalikan stok produk lama
            $oldProduct = Product::lockForUpdate()->find($saleDetail->product_id);
            if ($oldProduct) {
                $oldProduct->increment('stock', $saleDetail->quantity);
            }

            // Validasi & kurangi stok produk baru
            $newProduct = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $qty = (int) $validated['quantity'];

            if ($newProduct->stock < $qty) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok produk \"{$newProduct->product_name}\" tidak mencukupi (tersedia: {$newProduct->stock}).",
                ]);
            }

            $price = (float) $newProduct->price;
            $subtotal = $price * $qty;

            $saleDetail->update([
                'sale_id' => $validated['sale_id'],
                'product_id' => $newProduct->id,
                'quantity' => $qty,
                'price' => $price,
                'subtotal' => $subtotal,
            ]);

            $newProduct->decrement('stock', $qty);

            $this->recalculateSaleTotal((int) $validated['sale_id']);
            if ($oldSaleId !== (int) $validated['sale_id']) {
                $this->recalculateSaleTotal($oldSaleId);
            }
        });

        return redirect()->route('sale-details.index')
            ->with('success', 'Detail transaksi berhasil diperbarui.');
    }

    public function destroy(SaleDetail $saleDetail): RedirectResponse
    {
        DB::transaction(function () use ($saleDetail) {
            $saleId = $saleDetail->sale_id;
            $product = Product::lockForUpdate()->find($saleDetail->product_id);
            if ($product) {
                $product->increment('stock', $saleDetail->quantity);
            }

            $saleDetail->delete();
            $this->recalculateSaleTotal($saleId);
        });

        return redirect()->route('sale-details.index')
            ->with('success', 'Detail transaksi berhasil dihapus, stok & total transaksi diperbarui.');
    }

    private function recalculateSaleTotal(int $saleId): void
    {
        $sale = Sale::find($saleId);
        if ($sale) {
            $total = (float) $sale->saleDetails()->sum('subtotal');
            $sale->update(['total_price' => $total]);
        }
    }
}
