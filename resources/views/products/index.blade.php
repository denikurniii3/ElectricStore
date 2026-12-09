@extends('layouts.app')

@section('title', 'Kelola Produk')
@section('page-title', 'Kelola Produk')
@section('page-subtitle', 'Katalog, harga, dan pemantauan stok barang elektronik')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama produk atau merek..."
                       class="w-full sm:w-56 px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <select name="category_id" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected($categoryId === $cat->id)>{{ $cat->category_name }}</option>
                    @endforeach
                </select>
                <select name="stock_status" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Semua Stok</option>
                    <option value="available" @selected(($stockStatus ?? '') === 'available')>Stok Aman (&gt; 5)</option>
                    <option value="low" @selected(($stockStatus ?? '') === 'low')>Stok Menipis (1-5)</option>
                    <option value="out" @selected(($stockStatus ?? '') === 'out')>Stok Habis (0)</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900 transition cursor-pointer">Filter</button>
                @if ($search !== '' || $categoryId > 0 || ($stockStatus ?? '') !== '')
                    <a href="{{ route('products.index') }}" class="px-3 py-2 rounded-xl border border-slate-300 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </form>

            <a href="{{ route('products.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition shadow-sm shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Produk
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold w-14">No</th>
                        <th class="px-5 py-3.5 font-semibold">Produk</th>
                        <th class="px-5 py-3.5 font-semibold">Kategori</th>
                        <th class="px-5 py-3.5 font-semibold">Merek</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Harga</th>
                        <th class="px-5 py-3.5 font-semibold text-center">Stok</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $index => $product)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5 text-slate-500">{{ $products->firstItem() + $index }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $product->product_name }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                    {{ $product->category->category_name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $product->brand }}</td>
                            <td class="px-5 py-3.5 text-right font-semibold text-slate-900">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-center">
                                @if ($product->stock <= 0)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">Habis (0)</span>
                                @elseif ($product->stock <= 5)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">{{ $product->stock }} unit</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">{{ $product->stock }} unit</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('products.show', $product) }}" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Lihat</a>
                                    <a href="{{ route('products.edit', $product) }}" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 transition">Edit</a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                onclick="openDeleteModal(this.form, 'Hapus produk &quot;{{ addslashes($product->product_name) }}&quot;?')"
                                                class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <div class="text-slate-400 text-sm mb-3">Belum ada produk yang sesuai filter.</div>
                                <a href="{{ route('products.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                                    + Tambah Produk
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
