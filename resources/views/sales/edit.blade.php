@extends('layouts.app')

@section('title', 'Edit Transaksi ' . $sale->invoice_number)
@section('page-title', 'Edit Transaksi')
@section('page-subtitle', $sale->invoice_number)

@section('content')
    <form method="POST" action="{{ route('sales.update', $sale) }}" id="sale-edit-form" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="customer_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Pelanggan <span class="text-rose-500">*</span></label>
                    <select id="customer_id" name="customer_id" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id', $sale->customer_id) == $customer->id)>
                                {{ $customer->customer_name }} ({{ $customer->phone }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="sale_date" class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                    <input id="sale_date" type="date" name="sale_date" value="{{ old('sale_date', $sale->sale_date->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Item Produk</h2>
                <button type="button" onclick="addItemRow()"
                        class="px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 cursor-pointer">
                    + Tambah Baris Produk
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Produk</th>
                            <th class="px-5 py-3 font-semibold text-right w-36">Harga Satuan</th>
                            <th class="px-5 py-3 font-semibold text-center w-28">Jumlah</th>
                            <th class="px-5 py-3 font-semibold text-right w-40">Subtotal</th>
                            <th class="px-5 py-3 font-semibold text-center w-16">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="items-body" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>

            <div class="p-6 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="text-xs uppercase font-semibold text-slate-500">Total Harga Baru</div>
                    <div id="grand-total" class="text-2xl font-extrabold text-blue-600 mt-0.5">Rp 0</div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('sales.show', $sale) }}" class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 shadow-sm cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    const productsData = @json($products->mapWithKeys(fn($p) => [
        $p->id => [
            'name' => $p->product_name . ' (' . $p->brand . ')',
            'price' => (float) $p->price,
            'stock' => (int) $p->stock,
        ]
    ]));

    let rowIndex = 0;

    function formatRupiah(amount) {
        return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
    }

    function addItemRow(selectedProductId = '', qty = 1) {
        const tbody = document.getElementById('items-body');
        const idx = rowIndex++;
        const tr = document.createElement('tr');
        tr.className = 'item-row';

        let options = '<option value="">-- Pilih Produk --</option>';
        for (const [id, p] of Object.entries(productsData)) {
            const selected = String(selectedProductId) === String(id) ? 'selected' : '';
            options += `<option value="${id}" ${selected}>${p.name} (Stok gudang: ${p.stock})</option>`;
        }

        tr.innerHTML = `
            <td class="px-5 py-3">
                <select name="items[${idx}][product_id]" required onchange="recalcRow(this)"
                        class="product-select w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    ${options}
                </select>
            </td>
            <td class="px-5 py-3 text-right font-medium text-slate-700 unit-price">Rp 0</td>
            <td class="px-5 py-3 text-center">
                <input type="number" name="items[${idx}][quantity]" value="${qty}" min="1" required oninput="recalcRow(this)"
                       class="qty-input w-20 px-2.5 py-1.5 rounded-xl border border-slate-300 text-sm text-center focus:ring-2 focus:ring-blue-500 outline-none">
            </td>
            <td class="px-5 py-3 text-right font-bold text-slate-900 row-subtotal">Rp 0</td>
            <td class="px-5 py-3 text-center">
                <button type="button" onclick="removeRow(this)" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 cursor-pointer">&times;</button>
            </td>
        `;

        tbody.appendChild(tr);
        recalcRow(tr.querySelector('.product-select'));
    }

    function removeRow(btn) {
        const rows = document.querySelectorAll('#items-body .item-row');
        if (rows.length <= 1) {
            alert('Minimal harus ada 1 baris produk.');
            return;
        }
        btn.closest('tr').remove();
        recalcTotal();
    }

    function recalcRow(el) {
        const row = el.closest('tr');
        const productId = row.querySelector('.product-select').value;
        const qty = Math.max(1, parseInt(row.querySelector('.qty-input').value || '1', 10));

        if (productId && productsData[productId]) {
            const p = productsData[productId];
            row.querySelector('.unit-price').textContent = formatRupiah(p.price);
            const subtotal = p.price * qty;
            row.querySelector('.row-subtotal').textContent = formatRupiah(subtotal);
            row.dataset.subtotal = subtotal;
        } else {
            row.querySelector('.unit-price').textContent = 'Rp 0';
            row.querySelector('.row-subtotal').textContent = 'Rp 0';
            row.dataset.subtotal = 0;
        }
        recalcTotal();
    }

    function recalcTotal() {
        let total = 0;
        document.querySelectorAll('#items-body .item-row').forEach(row => {
            total += parseFloat(row.dataset.subtotal || '0');
        });
        document.getElementById('grand-total').textContent = formatRupiah(total);
    }

    const existingItems = @json(old('items', $sale->saleDetails->map(fn($d) => ['product_id' => $d->product_id, 'quantity' => $d->quantity])->values()));
    if (existingItems.length > 0) {
        existingItems.forEach(item => addItemRow(item.product_id, item.quantity));
    } else {
        addItemRow();
    }
</script>
@endpush
