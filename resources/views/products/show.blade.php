@extends('layouts.app')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')
@section('page-subtitle', $product->product_name)

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div class="space-y-2">
                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">{{ $product->category->category_name ?? '-' }}</span>
                    <h2 class="text-2xl font-bold text-slate-900">{{ $product->product_name }}</h2>
                    <div class="text-sm text-slate-500">Merek: <span class="font-semibold text-slate-700">{{ $product->brand }}</span></div>
                    <p class="text-sm text-slate-600 pt-2">{{ $product->description ?: 'Tidak ada deskripsi.' }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="px-4 py-2 rounded-xl bg-amber-50 text-amber-700 text-sm font-semibold hover:bg-amber-100">Edit</a>
                    <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">Kembali</a>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-6 pt-6 border-t border-slate-100">
                <div>
                    <div class="text-xs text-slate-500">Harga Satuan</div>
                    <div class="text-lg font-extrabold text-slate-900">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Stok Tersedia</div>
                    <div class="text-lg font-extrabold {{ $product->stock <= 5 ? 'text-amber-600' : 'text-emerald-600' }}">{{ $product->stock }} unit</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Total Terjual</div>
                    <div class="text-lg font-extrabold text-blue-600">{{ $product->saleDetails->sum('quantity') }} unit</div>
                </div>
            </div>
        </div>
    </div>
@endsection
