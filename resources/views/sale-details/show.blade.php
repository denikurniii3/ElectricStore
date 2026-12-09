@extends('layouts.app')

@section('title', 'Lihat Detail Penjualan')
@section('page-title', 'Lihat Detail Penjualan')
@section('page-subtitle', $saleDetail->sale->invoice_number ?? '-')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <div class="text-xs text-slate-500">Nomor Invoice</div>
                <div class="font-bold text-blue-600">
                    <a href="{{ route('sales.show', $saleDetail->sale_id) }}" class="hover:underline">{{ $saleDetail->sale->invoice_number ?? '-' }}</a>
                </div>
            </div>
            <div>
                <div class="text-xs text-slate-500">Pelanggan</div>
                <div class="font-semibold text-slate-900">{{ $saleDetail->sale->customer->customer_name ?? '-' }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-500">Produk</div>
                <div class="font-semibold text-slate-900">{{ $saleDetail->product->product_name ?? '-' }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-500">Kategori</div>
                <div class="text-slate-700">{{ $saleDetail->product->category->category_name ?? '-' }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-500">Harga Satuan</div>
                <div class="font-semibold text-slate-900">Rp {{ number_format($saleDetail->price, 0, ',', '.') }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-500">Jumlah (Qty)</div>
                <div class="font-semibold text-slate-900">{{ $saleDetail->quantity }} unit</div>
            </div>
            <div class="col-span-2 pt-3 border-t border-slate-100">
                <div class="text-xs text-slate-500">Subtotal</div>
                <div class="text-xl font-extrabold text-blue-600">Rp {{ number_format($saleDetail->subtotal, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="flex items-center gap-2 pt-2">
            <a href="{{ route('sale-details.edit', $saleDetail) }}" class="px-4 py-2 rounded-xl bg-amber-50 text-amber-700 text-sm font-semibold hover:bg-amber-100">Edit</a>
            <a href="{{ route('sale-details.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">Kembali</a>
        </div>
    </div>
@endsection
