@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan operasional dan performa penjualan ElectroStore')

@section('content')
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pendapatan</span>
                <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-extrabold text-slate-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="mt-1 text-xs text-slate-500">Hari ini: <span class="font-semibold text-emerald-600">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</span></div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Transaksi</span>
                <span class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-extrabold text-slate-900">{{ number_format($totalSalesCount) }}</div>
            <div class="mt-1 text-xs text-slate-500">Transaksi hari ini: <span class="font-semibold text-slate-700">{{ $todaySalesCount }}</span></div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Produk &amp; Kategori</span>
                <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-extrabold text-slate-900">{{ number_format($totalProducts) }}</div>
            <div class="mt-1 text-xs text-slate-500">Dalam <span class="font-semibold text-slate-700">{{ $totalCategories }}</span> kategori produk</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pelanggan</span>
                <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-extrabold text-slate-900">{{ number_format($totalCustomers) }}</div>
            <div class="mt-1 text-xs text-slate-500">Pelanggan terdaftar</div>
        </div>
    </div>

    <!-- Quick Menu (Sesuai Flowchart Pilih Menu) -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Akses Cepat Menu</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <a href="{{ route('categories.index') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition text-center group">
                <div class="text-sm font-semibold text-slate-800 group-hover:text-blue-700">Kelola Kategori</div>
                <div class="text-xs text-slate-500 mt-0.5">{{ $totalCategories }} data</div>
            </a>
            <a href="{{ route('products.index') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition text-center group">
                <div class="text-sm font-semibold text-slate-800 group-hover:text-blue-700">Kelola Produk</div>
                <div class="text-xs text-slate-500 mt-0.5">{{ $totalProducts }} item</div>
            </a>
            <a href="{{ route('customers.index') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition text-center group">
                <div class="text-sm font-semibold text-slate-800 group-hover:text-blue-700">Kelola Pelanggan</div>
                <div class="text-xs text-slate-500 mt-0.5">{{ $totalCustomers }} orang</div>
            </a>
            <a href="{{ route('sales.create') }}" class="p-3.5 rounded-xl border border-blue-200 bg-blue-50/60 hover:border-blue-500 hover:bg-blue-100/70 transition text-center group">
                <div class="text-sm font-semibold text-blue-800">Buat Transaksi</div>
                <div class="text-xs text-blue-600 mt-0.5">Kasir Penjualan</div>
            </a>
            <a href="{{ route('sale-details.index') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition text-center group">
                <div class="text-sm font-semibold text-slate-800 group-hover:text-blue-700">Detail Penjualan</div>
                <div class="text-xs text-slate-500 mt-0.5">Kelola item</div>
            </a>
            <a href="{{ route('reports.sales') }}" class="p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition text-center group">
                <div class="text-sm font-semibold text-slate-800 group-hover:text-blue-700">Laporan</div>
                <div class="text-xs text-slate-500 mt-0.5">Rekap &amp; Cetak</div>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Transaksi Terbaru -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Transaksi Penjualan Terbaru</h2>
                <a href="{{ route('sales.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3 font-semibold">No. Invoice</th>
                            <th class="px-5 py-3 font-semibold">Pelanggan</th>
                            <th class="px-5 py-3 font-semibold">Tanggal</th>
                            <th class="px-5 py-3 font-semibold text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentSales as $sale)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-blue-600">
                                    <a href="{{ route('sales.show', $sale) }}" class="hover:underline">{{ $sale->invoice_number }}</a>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $sale->customer->customer_name ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-slate-500">{{ $sale->sale_date->format('d M Y') }}</td>
                                <td class="px-5 py-3.5 text-right font-semibold text-slate-900">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada transaksi penjualan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Stok Menipis & Produk Terlaris -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900">Peringatan Stok Menipis</h2>
                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">&le; 5 unit</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($lowStockProducts as $product)
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-slate-800 truncate">{{ $product->product_name }}</div>
                                <div class="text-xs text-slate-500">{{ $product->brand }} &bull; {{ $product->category->category_name ?? '-' }}</div>
                            </div>
                            <span class="shrink-0 px-2.5 py-1 rounded-lg text-xs font-bold {{ $product->stock <= 2 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $product->stock }} pcs
                            </span>
                        </div>
                    @empty
                        <div class="px-5 py-6 text-center text-sm text-slate-400">Semua stok produk aman.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h2 class="text-base font-bold text-slate-900">Produk Terlaris</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($topProducts as $item)
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-slate-800 truncate">{{ $item->product->product_name ?? '-' }}</div>
                                <div class="text-xs text-slate-500">Rp {{ number_format($item->total_amount, 0, ',', '.') }}</div>
                            </div>
                            <span class="shrink-0 px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-700">
                                {{ $item->total_qty }} terjual
                            </span>
                        </div>
                    @empty
                        <div class="px-5 py-6 text-center text-sm text-slate-400">Belum ada data penjualan produk.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
