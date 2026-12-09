@extends('layouts.app')

@section('title', 'Detail Kategori')
@section('page-title', 'Detail Kategori')
@section('page-subtitle', $category->category_name)

@section('content')
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $category->category_name }}</h2>
                    <p class="text-sm text-slate-600 mt-1">{{ $category->description ?: 'Tidak ada deskripsi.' }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('categories.edit', $category) }}" class="px-4 py-2 rounded-xl bg-amber-50 text-amber-700 text-sm font-semibold hover:bg-amber-100">Edit</a>
                    <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">Kembali</a>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 font-bold text-slate-900">Produk dalam Kategori Ini ({{ $category->products->count() }})</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Nama Produk</th>
                            <th class="px-5 py-3 font-semibold">Merek</th>
                            <th class="px-5 py-3 font-semibold text-right">Harga</th>
                            <th class="px-5 py-3 font-semibold text-center">Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($category->products as $product)
                            <tr>
                                <td class="px-5 py-3 font-semibold text-blue-600">
                                    <a href="{{ route('products.show', $product) }}" class="hover:underline">{{ $product->product_name }}</a>
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ $product->brand }}</td>
                                <td class="px-5 py-3 text-right font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-center">{{ $product->stock }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada produk dalam kategori ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
