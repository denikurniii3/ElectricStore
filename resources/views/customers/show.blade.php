@extends('layouts.app')

@section('title', 'Detail Pelanggan')
@section('page-title', 'Detail Pelanggan')
@section('page-subtitle', $customer->customer_name)

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $customer->customer_name }}</h2>
                    <div class="text-sm text-slate-600 mt-1">Telepon: <span class="font-medium text-slate-800">{{ $customer->phone }}</span></div>
                    <div class="text-sm text-slate-600">Alamat: {{ $customer->address ?: '-' }}</div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('customers.edit', $customer) }}" class="px-4 py-2 rounded-xl bg-amber-50 text-amber-700 text-sm font-semibold hover:bg-amber-100">Edit</a>
                    <a href="{{ route('customers.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">Kembali</a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mt-6 pt-5 border-t border-slate-100">
                <div>
                    <div class="text-xs text-slate-500">Total Transaksi</div>
                    <div class="text-lg font-extrabold text-slate-900">{{ $customer->sales->count() }}x</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Total Nilai Belanja</div>
                    <div class="text-lg font-extrabold text-blue-600">Rp {{ number_format($customer->sales->sum('total_price'), 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 font-bold text-slate-900">Riwayat Transaksi ({{ $customer->sales->count() }})</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3 font-semibold">No. Invoice</th>
                            <th class="px-5 py-3 font-semibold">Tanggal</th>
                            <th class="px-5 py-3 font-semibold text-right">Total Belanja</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($customer->sales as $sale)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 font-semibold text-blue-600">
                                    <a href="{{ route('sales.show', $sale) }}" class="hover:underline">{{ $sale->invoice_number }}</a>
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ $sale->sale_date->format('d M Y') }}</td>
                                <td class="px-5 py-3 text-right font-semibold">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-8 text-center text-slate-400">Pelanggan ini belum memiliki transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
