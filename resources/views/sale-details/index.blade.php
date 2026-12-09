@extends('layouts.app')

@section('title', 'Kelola Detail Penjualan')
@section('page-title', 'Kelola Detail Penjualan')
@section('page-subtitle', 'Rincian item per transaksi dengan sinkronisasi stok & total otomatis')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form method="GET" action="{{ route('sale-details.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari no. invoice atau produk..."
                       class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900 transition cursor-pointer">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('sale-details.index') }}" class="px-3 py-2 rounded-xl border border-slate-300 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </form>

            <a href="{{ route('sale-details.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Detail Item
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold w-14">No</th>
                        <th class="px-5 py-3.5 font-semibold">No. Invoice</th>
                        <th class="px-5 py-3.5 font-semibold">Produk</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Harga Satuan</th>
                        <th class="px-5 py-3.5 font-semibold text-center">Qty</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Subtotal</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($saleDetails as $index => $detail)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5 text-slate-500">{{ $saleDetails->firstItem() + $index }}</td>
                            <td class="px-5 py-3.5 font-semibold text-blue-600">
                                <a href="{{ route('sales.show', $detail->sale_id) }}" class="hover:underline">{{ $detail->sale->invoice_number ?? '-' }}</a>
                            </td>
                            <td class="px-5 py-3.5 font-medium text-slate-900">{{ $detail->product->product_name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-right text-slate-700">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-center font-semibold">{{ $detail->quantity }}</td>
                            <td class="px-5 py-3.5 text-right font-bold text-slate-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('sale-details.show', $detail) }}" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Lihat</a>
                                    <a href="{{ route('sale-details.edit', $detail) }}" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 transition">Edit</a>
                                    <form method="POST" action="{{ route('sale-details.destroy', $detail) }}" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                onclick="openDeleteModal(this.form, 'Hapus item &quot;{{ addslashes($detail->product->product_name ?? 'item ini') }}&quot; dari transaksi? Stok dan total transaksi akan disesuaikan otomatis.')"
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
                                <div class="text-slate-400 text-sm mb-3">Belum ada detail transaksi.</div>
                                <a href="{{ route('sale-details.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                                    + Tambah Detail Item
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($saleDetails->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $saleDetails->links() }}
            </div>
        @endif
    </div>
@endsection
