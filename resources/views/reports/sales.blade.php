@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')
@section('page-subtitle', 'Rekapitulasi omzet, jumlah transaksi, dan rincian penjualan')

@section('content')
    <div class="space-y-6">
        <!-- Filter -->
        <div class="no-print bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 mr-1">Periode Cepat:</span>
                <a href="{{ route('reports.sales', ['start_date' => now()->toDateString(), 'end_date' => now()->toDateString()]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 hover:bg-slate-100 text-slate-700">Hari Ini</a>
                <a href="{{ route('reports.sales', ['start_date' => now()->subDays(6)->toDateString(), 'end_date' => now()->toDateString()]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 hover:bg-slate-100 text-slate-700">7 Hari Terakhir</a>
                <a href="{{ route('reports.sales', ['start_date' => now()->startOfMonth()->toDateString(), 'end_date' => now()->toDateString()]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 hover:bg-slate-100 text-slate-700">Bulan Ini</a>
            </div>

            <form method="GET" action="{{ route('reports.sales') }}" class="flex flex-wrap items-end gap-4">
                <div>
                    <label for="start_date" class="block text-xs font-semibold text-slate-600 mb-1">Dari Tanggal</label>
                    <input id="start_date" type="date" name="start_date" value="{{ $startDate }}"
                           class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label for="end_date" class="block text-xs font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
                    <input id="end_date" type="date" name="end_date" value="{{ $endDate }}"
                           class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition cursor-pointer">
                    Tampilkan Laporan
                </button>
                <button type="button" onclick="window.print()" class="px-5 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition cursor-pointer ml-auto">
                    Cetak Laporan
                </button>
            </form>
        </div>

        <!-- Ringkasan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase text-slate-500">Total Omzet Periode</div>
                <div class="mt-2 text-2xl font-extrabold text-blue-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase text-slate-500">Jumlah Transaksi</div>
                <div class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($totalTransactions) }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="text-xs font-semibold uppercase text-slate-500">Total Unit Terjual</div>
                <div class="mt-2 text-2xl font-extrabold text-emerald-600">{{ number_format($totalItemsSold) }} unit</div>
            </div>
        </div>

        <!-- Tabel Laporan -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Laporan Penjualan ElectroStore</h2>
                    <p class="text-xs text-slate-500">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold">No</th>
                            <th class="px-5 py-3.5 font-semibold">No. Invoice</th>
                            <th class="px-5 py-3.5 font-semibold">Tanggal</th>
                            <th class="px-5 py-3.5 font-semibold">Pelanggan</th>
                            <th class="px-5 py-3.5 font-semibold">Rincian Item</th>
                            <th class="px-5 py-3.5 font-semibold text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($sales as $i => $sale)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5 text-slate-500">{{ $i + 1 }}</td>
                                <td class="px-5 py-3.5 font-semibold text-blue-600">
                                    <a href="{{ route('sales.show', $sale) }}" class="hover:underline">{{ $sale->invoice_number }}</a>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $sale->sale_date->format('d M Y') }}</td>
                                <td class="px-5 py-3.5 font-medium text-slate-900">{{ $sale->customer->customer_name ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">
                                    @foreach ($sale->saleDetails as $d)
                                        <div>{{ $d->product->product_name ?? '-' }} &times; {{ $d->quantity }}</div>
                                    @endforeach
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold text-slate-900">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-slate-400">Tidak ada transaksi pada periode tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($sales->isNotEmpty())
                        <tfoot>
                            <tr class="bg-slate-50 border-t-2 border-slate-200">
                                <td colspan="5" class="px-5 py-4 text-right font-bold text-slate-700 uppercase text-xs">Grand Total</td>
                                <td class="px-5 py-4 text-right text-base font-extrabold text-blue-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
@endsection
