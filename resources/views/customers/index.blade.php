@extends('layouts.app')

@section('title', 'Kelola Pelanggan')
@section('page-title', 'Kelola Pelanggan')
@section('page-subtitle', 'Data pelanggan dan riwayat transaksi ElectroStore')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form method="GET" action="{{ route('customers.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, telepon, atau alamat..."
                       class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-900 transition cursor-pointer">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('customers.index') }}" class="px-3 py-2 rounded-xl border border-slate-300 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </form>

            <a href="{{ route('customers.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Pelanggan
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold w-14">No</th>
                        <th class="px-5 py-3.5 font-semibold">Nama Pelanggan</th>
                        <th class="px-5 py-3.5 font-semibold">No. Telepon</th>
                        <th class="px-5 py-3.5 font-semibold">Alamat</th>
                        <th class="px-5 py-3.5 font-semibold text-center">Transaksi</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($customers as $index => $customer)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5 text-slate-500">{{ $customers->firstItem() + $index }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $customer->customer_name }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $customer->phone }}</td>
                            <td class="px-5 py-3.5 text-slate-600 max-w-xs truncate">{{ $customer->address ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">{{ $customer->sales_count }}x</span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('customers.show', $customer) }}" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Lihat</a>
                                    <a href="{{ route('customers.edit', $customer) }}" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 transition">Edit</a>
                                    <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                onclick="openDeleteModal(this.form, 'Hapus pelanggan &quot;{{ addslashes($customer->customer_name) }}&quot;?')"
                                                class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="text-slate-400 text-sm mb-3">Belum ada data pelanggan.</div>
                                <a href="{{ route('customers.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                                    + Tambah Pelanggan
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
@endsection
