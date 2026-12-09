@extends('layouts.app')

@section('title', 'Invoice ' . $sale->invoice_number)
@section('page-title', 'Detail Transaksi')
@section('page-subtitle', $sale->invoice_number)

@section('content')
    <div class="max-w-4xl space-y-5">
        <div class="no-print flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('sales.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">&larr; Kembali ke Daftar</a>
            <div class="flex items-center gap-2">
                <a href="{{ route('sales.edit', $sale) }}" class="px-4 py-2 rounded-xl bg-amber-50 text-amber-700 text-sm font-semibold hover:bg-amber-100">Edit Transaksi</a>
                <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 cursor-pointer">
                    Cetak Invoice
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 pb-6 border-b border-slate-200">
                <div>
                    <div class="text-2xl font-extrabold text-slate-900">ElectroStore</div>
                    <div class="text-xs text-slate-500 mt-1">Sistem Penjualan Elektronik</div>
                </div>
                <div class="sm:text-right">
                    <div class="text-xs uppercase font-semibold text-slate-500">Nomor Invoice</div>
                    <div class="text-lg font-extrabold text-blue-600">{{ $sale->invoice_number }}</div>
                    <div class="text-sm text-slate-600 mt-0.5">Tanggal: {{ $sale->sale_date->format('d F Y') }}</div>
                </div>
            </div>

            <div class="py-5 border-b border-slate-100">
                <div class="text-xs uppercase font-semibold text-slate-500 mb-1">Pelanggan</div>
                <div class="text-base font-bold text-slate-900">{{ $sale->customer->customer_name ?? '-' }}</div>
                <div class="text-sm text-slate-600">Telp: {{ $sale->customer->phone ?? '-' }}</div>
                <div class="text-sm text-slate-600">{{ $sale->customer->address ?? '-' }}</div>
            </div>

            <div class="overflow-x-auto mt-5">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-semibold">No</th>
                            <th class="px-4 py-3 font-semibold">Produk</th>
                            <th class="px-4 py-3 font-semibold text-right">Harga</th>
                            <th class="px-4 py-3 font-semibold text-center">Qty</th>
                            <th class="px-4 py-3 font-semibold text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($sale->saleDetails as $i => $detail)
                            <tr>
                                <td class="px-4 py-3 text-slate-500">{{ $i + 1 }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900">{{ $detail->product->product_name ?? '-' }}</div>
                                    <div class="text-xs text-slate-500">{{ $detail->product->brand ?? '' }}</div>
                                </td>
                                <td class="px-4 py-3 text-right text-slate-700">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center font-semibold">{{ $detail->quantity }}</td>
                                <td class="px-4 py-3 text-right font-bold text-slate-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-slate-200 bg-slate-50">
                            <td colspan="4" class="px-4 py-4 text-right font-bold text-slate-700 uppercase text-xs">Total Pembayaran</td>
                            <td class="px-4 py-4 text-right text-lg font-extrabold text-blue-600">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
