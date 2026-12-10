@extends('layouts.app')

@section('title', 'Buat Transaksi Penjualan')
@section('page-title', 'Buat Transaksi Penjualan')
@section('page-subtitle', 'Ketik nama pelanggan & produk untuk mencari dengan cepat')

@section('content')
    <form method="POST" action="{{ route('sales.store') }}" id="sale-form" class="space-y-6">
        @csrf
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">Informasi Transaksi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Searchable Customer -->
                <div class="relative">
                    <label for="customer_search" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Pelanggan <span class="text-rose-500">*</span>
                    </label>
                    <input type="hidden" name="customer_id" id="customer_id" value="{{ old('customer_id') }}" required>
                    <input id="customer_search" type="text" autocomplete="off"
                           placeholder="Ketik nama atau nomor HP pelanggan..."
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    <div id="customer_dropdown"
                         class="hidden absolute z-30 mt-1 w-full bg-white border border-slate-200 rounded-xl shadow-xl max-h-60 overflow-y-auto divide-y divide-slate-100">
                    </div>
                    <p id="customer_hint" class="text-xs text-slate-500 mt-1">Ketik untuk memilih pelanggan.</p>
                </div>

                <div>
                    <label for="sale_date" class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                    <input id="sale_date" type="date" name="sale_date" value="{{ old('sale_date', now()->toDateString()) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Daftar Produk Dibeli</h2>
                    <p class="text-xs text-slate-500">Ketik nama produk atau merek di kolom pencarian. Total &amp; stok dihitung otomatis.</p>
                </div>
                <button type="button" onclick="addItemRow()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition cursor-pointer">
                    + Tambah Baris Produk
                </button>
            </div>

            <div class="overflow-visible">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Cari &amp; Pilih Produk</th>
                            <th class="px-5 py-3 font-semibold text-right w-36">Harga Satuan</th>
                            <th class="px-5 py-3 font-semibold text-center w-24">Stok</th>
                            <th class="px-5 py-3 font-semibold text-center w-28">Jumlah</th>
                            <th class="px-5 py-3 font-semibold text-right w-40">Subtotal</th>
                            <th class="px-5 py-3 font-semibold text-center w-16">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="items-body" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>

            <div class="p-6 bg-slate-50 border-t border-slate-200 rounded-b-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="text-xs uppercase font-semibold text-slate-500">Total Harga Transaksi</div>
                    <div id="grand-total" class="text-2xl font-extrabold text-blue-600 mt-0.5">Rp 0</div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('sales.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 shadow-sm transition cursor-pointer">
                        Simpan Transaksi
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    const customersData = @json($customersJson);
    const productsData = @json($productsJson);
    const productsList = Object.values(productsData);
    const oldItemsRaw = @json(old('items', []));
    const oldItems = Array.isArray(oldItemsRaw) ? oldItemsRaw : Object.values(oldItemsRaw || {});

    let rowIndex = 0;

    function formatRupiah(amount) {
        return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
    }

    // --- Searchable Customer ---
    const custInput = document.getElementById('customer_search');
    const custHidden = document.getElementById('customer_id');
    const custDropdown = document.getElementById('customer_dropdown');
    const custHint = document.getElementById('customer_hint');

    function renderCustomerDropdown(query = '') {
        const q = query.trim().toLowerCase();
        const matches = customersData.filter(c =>
            c.name.toLowerCase().includes(q) || (c.phone && c.phone.toLowerCase().includes(q))
        ).slice(0, 15);

        if (matches.length === 0) {
            custDropdown.innerHTML = '<div class="px-4 py-3 text-xs text-slate-400">Pelanggan tidak ditemukan.</div>';
        } else {
            custDropdown.innerHTML = matches.map(c => `
                <button type="button" onclick="selectCustomer(${c.id})"
                        class="w-full text-left px-4 py-2.5 hover:bg-blue-50 transition flex items-center justify-between gap-2 cursor-pointer">
                    <span class="font-semibold text-slate-800 text-sm">${c.name}</span>
                    <span class="text-xs text-slate-500">${c.phone || '-'}</span>
                </button>
            `).join('');
        }
        custDropdown.classList.remove('hidden');
    }

    function selectCustomer(id) {
        const found = customersData.find(c => Number(c.id) === Number(id));
        if (!found) return;
        custHidden.value = found.id;
        custInput.value = `${found.name} (${found.phone || '-'})`;
        custHint.textContent = `Pelanggan terpilih: ${found.name}`;
        custHint.className = 'text-xs text-emerald-600 font-medium mt-1';
        custDropdown.classList.add('hidden');
    }

    custInput.addEventListener('focus', () => renderCustomerDropdown(custInput.value));
    custInput.addEventListener('input', () => {
        custHidden.value = '';
        custHint.textContent = 'Pilih pelanggan dari daftar.';
        custHint.className = 'text-xs text-slate-500 mt-1';
        renderCustomerDropdown(custInput.value);
    });

    if (custHidden.value) {
        selectCustomer(custHidden.value);
    }

    // --- Searchable Product Rows ---
    function addItemRow(selectedProductId = '', qty = 1) {
        const tbody = document.getElementById('items-body');
        const idx = rowIndex++;
        const tr = document.createElement('tr');
        tr.className = 'item-row';

        tr.innerHTML = `
            <td class="px-5 py-3 relative">
                <input type="hidden" name="items[${idx}][product_id]" class="product-id-input" value="${selectedProductId}" required>
                <input type="text" autocomplete="off" placeholder="Ketik nama produk atau merek..."
                       class="product-search-input w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <div class="product-dropdown hidden absolute left-5 right-5 z-30 mt-1 bg-white border border-slate-200 rounded-xl shadow-xl max-h-60 overflow-y-auto divide-y divide-slate-100"></div>
                <div class="stock-warning hidden text-xs text-rose-600 font-medium mt-1"></div>
            </td>
            <td class="px-5 py-3 text-right font-medium text-slate-700 unit-price">Rp 0</td>
            <td class="px-5 py-3 text-center text-slate-500 stock-badge">-</td>
            <td class="px-5 py-3 text-center">
                <input type="number" name="items[${idx}][quantity]" value="${qty}" min="1" required oninput="recalcRow(this)"
                       class="qty-input w-20 px-2.5 py-1.5 rounded-xl border border-slate-300 text-sm text-center focus:ring-2 focus:ring-blue-500 outline-none">
            </td>
            <td class="px-5 py-3 text-right font-bold text-slate-900 row-subtotal">Rp 0</td>
            <td class="px-5 py-3 text-center">
                <button type="button" onclick="removeRow(this)" class="px-2 py-1 rounded-lg text-rose-600 hover:bg-rose-50 font-bold cursor-pointer" title="Hapus baris">&times;</button>
            </td>
        `;

        tbody.appendChild(tr);

        const searchInput = tr.querySelector('.product-search-input');
        const dropdown = tr.querySelector('.product-dropdown');
        const hiddenInput = tr.querySelector('.product-id-input');

        searchInput.addEventListener('focus', () => renderProductDropdown(tr, searchInput.value));
        searchInput.addEventListener('input', () => {
            hiddenInput.value = '';
            recalcRow(hiddenInput);
            renderProductDropdown(tr, searchInput.value);
        });

        if (selectedProductId && productsData[selectedProductId]) {
            selectProductForRow(tr, selectedProductId);
        } else {
            recalcRow(hiddenInput);
        }
    }

    function renderProductDropdown(row, query = '') {
        const dropdown = row.querySelector('.product-dropdown');
        const q = query.trim().toLowerCase();
        const matches = productsList.filter(p =>
            p.name.toLowerCase().includes(q) ||
            p.brand.toLowerCase().includes(q) ||
            p.category.toLowerCase().includes(q)
        ).slice(0, 15);

        if (matches.length === 0) {
            dropdown.innerHTML = '<div class="px-4 py-3 text-xs text-slate-400">Produk tidak ditemukan.</div>';
        } else {
            dropdown.innerHTML = matches.map(p => {
                const disabled = p.stock <= 0;
                return `
                    <button type="button" ${disabled ? 'disabled' : ''} onclick="selectProductFromBtn(this, ${p.id})"
                            class="w-full text-left px-4 py-2.5 transition flex items-center justify-between gap-2 ${disabled ? 'opacity-50 cursor-not-allowed bg-slate-50' : 'hover:bg-blue-50 cursor-pointer'}">
                        <div>
                            <div class="font-semibold text-slate-800 text-sm">${p.name}</div>
                            <div class="text-xs text-slate-500">${p.brand} &bull; ${p.category}</div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-xs font-bold text-slate-900">${formatRupiah(p.price)}</div>
                            <div class="text-[11px] ${p.stock <= 0 ? 'text-rose-600 font-semibold' : 'text-emerald-600'}">Stok: ${p.stock}</div>
                        </div>
                    </button>
                `;
            }).join('');
        }
        dropdown.classList.remove('hidden');
    }

    function selectProductFromBtn(btn, productId) {
        const row = btn.closest('tr');
        selectProductForRow(row, productId);
    }

    function selectProductForRow(row, productId) {
        const p = productsData[productId];
        if (!p) return;
        row.querySelector('.product-id-input').value = p.id;
        row.querySelector('.product-search-input').value = `${p.name} (${p.brand})`;
        row.querySelector('.product-dropdown').classList.add('hidden');
        recalcRow(row.querySelector('.product-id-input'));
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
        const productId = row.querySelector('.product-id-input').value;
        const qtyInput = row.querySelector('.qty-input');
        const warning = row.querySelector('.stock-warning');
        const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));

        if (productId && productsData[productId]) {
            const p = productsData[productId];
            row.querySelector('.unit-price').textContent = formatRupiah(p.price);
            row.querySelector('.stock-badge').textContent = p.stock + ' pcs';

            if (qty > p.stock) {
                warning.textContent = `Stok tidak cukup (tersedia ${p.stock} unit).`;
                warning.classList.remove('hidden');
            } else {
                warning.classList.add('hidden');
            }

            const subtotal = p.price * qty;
            row.querySelector('.row-subtotal').textContent = formatRupiah(subtotal);
            row.dataset.subtotal = subtotal;
        } else {
            row.querySelector('.unit-price').textContent = 'Rp 0';
            row.querySelector('.stock-badge').textContent = '-';
            row.querySelector('.row-subtotal').textContent = 'Rp 0';
            warning.classList.add('hidden');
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

    // Close dropdowns on outside click
    document.addEventListener('click', function (e) {
        if (!e.target.closest('#customer_search') && !e.target.closest('#customer_dropdown')) {
            custDropdown.classList.add('hidden');
        }
        document.querySelectorAll('.item-row').forEach(row => {
            if (!row.contains(e.target)) {
                row.querySelector('.product-dropdown').classList.add('hidden');
            }
        });
    });

    // Validate customer & product selection before submit
    document.getElementById('sale-form').addEventListener('submit', function (e) {
        if (!custHidden.value) {
            e.preventDefault();
            custInput.focus();
            alert('Silakan pilih pelanggan dari daftar terlebih dahulu.');
            return;
        }
        const missingProduct = Array.from(document.querySelectorAll('.product-id-input')).some(i => !i.value);
        if (missingProduct) {
            e.preventDefault();
            alert('Pastikan semua baris produk sudah dipilih dari daftar.');
        }
    });

    if (oldItems.length > 0) {
        oldItems.forEach(item => addItemRow(item.product_id || '', item.quantity || 1));
    } else {
        addItemRow();
    }
</script>
@endpush
