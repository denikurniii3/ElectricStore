@extends('layouts.app')

@section('title', 'Tambah Detail Penjualan')
@section('page-title', 'Tambah Detail Penjualan')
@section('page-subtitle', 'Tambahkan item produk ke transaksi penjualan yang ada')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <form method="POST" action="{{ route('sale-details.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="sale_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Transaksi (Invoice) <span class="text-rose-500">*</span></label>
                <select id="sale_id" name="sale_id" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">-- Pilih Transaksi --</option>
                    @foreach ($sales as $sale)
                        <option value="{{ $sale->id }}" @selected(old('sale_id') == $sale->id)>
                            {{ $sale->invoice_number }} — {{ $sale->customer->customer_name ?? '-' }} ({{ $sale->sale_date->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="product_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Produk <span class="text-rose-500">*</span></label>
                <select id="product_id" name="product_id" required onchange="updateDetailPreview()"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id') == $product->id) @disabled($product->stock <= 0)>
                            {{ $product->product_name }} ({{ $product->brand }}) — Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="quantity" class="block text-sm font-semibold text-slate-700 mb-1.5">Jumlah Barang <span class="text-rose-500">*</span></label>
                <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required oninput="updateDetailPreview()"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-3 gap-3 text-sm">
                <div>
                    <div class="text-xs text-slate-500">Harga Satuan</div>
                    <div id="preview-price" class="font-bold text-slate-800 mt-0.5">Rp 0</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Stok Tersedia</div>
                    <div id="preview-stock" class="font-bold text-slate-800 mt-0.5">-</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Perkiraan Subtotal</div>
                    <div id="preview-subtotal" class="font-extrabold text-blue-600 mt-0.5">Rp 0</div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition cursor-pointer">Simpan Detail</button>
                <a href="{{ route('sale-details.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const detailProducts = @json($products->mapWithKeys(fn($p) => [
        $p->id => ['price' => (float) $p->price, 'stock' => (int) $p->stock]
    ]));

    function updateDetailPreview() {
        const pid = document.getElementById('product_id').value;
        const qty = Math.max(1, parseInt(document.getElementById('quantity').value || '1', 10));
        if (pid && detailProducts[pid]) {
            const p = detailProducts[pid];
            document.getElementById('preview-price').textContent = 'Rp ' + Math.round(p.price).toLocaleString('id-ID');
            document.getElementById('preview-stock').textContent = p.stock + ' unit';
            document.getElementById('preview-subtotal').textContent = 'Rp ' + Math.round(p.price * qty).toLocaleString('id-ID');
        } else {
            document.getElementById('preview-price').textContent = 'Rp 0';
            document.getElementById('preview-stock').textContent = '-';
            document.getElementById('preview-subtotal').textContent = 'Rp 0';
        }
    }
    updateDetailPreview();
</script>
@endpush
