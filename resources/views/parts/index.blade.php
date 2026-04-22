@extends('layouts.app')

@section('title', 'Daftar Suku Cadang')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-gray-900">Daftar Suku Cadang</h1>
            <p class="text-gray-500 font-medium tracking-tight">Kelola stok dan informasi suku cadang armada.</p>
        </div>
        <div class="flex items-center gap-3 w-full md:w-auto">
            <a href="{{ route('parts.create') }}" class="flex-1 md:flex-none flex items-center justify-center gap-2 bg-primary text-white px-6 py-3.5 rounded-2xl font-black text-sm hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 group">
                <i data-lucide="plus-circle" class="w-5 h-5 group-hover:rotate-90 transition-transform"></i>
                Tambah Suku Cadang
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        <p class="font-bold text-sm">{{ session('success') }}</p>
    </div>
    @endif

    <!-- Search & Filter (Placeholder for now) -->
    <div class="bg-white p-4 rounded-[2rem] border border-gray-100 shadow-sm flex items-center gap-4">
        <div class="flex-1 relative">
            <i data-lucide="search" class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="text" placeholder="Cari SKU atau nama barang..." class="w-full pl-12 pr-4 py-3 bg-gray-50 border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all text-sm font-medium">
        </div>
    </div>

    <!-- Parts Table -->
    <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">
                        <th class="px-6 py-5">Suku Cadang</th>
                        <th class="px-6 py-5">Kategori</th>
                        <th class="px-6 py-5">Stok</th>
                        <th class="px-6 py-5">Status</th>
                        <th class="px-6 py-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($parts as $part)
                        @php
                            $isCritical = $part->stock <= $part->min_stock;
                            $isVeryCritical = $part->stock <= ($part->min_stock / 2);
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all">
                                        <i data-lucide="package" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <p class="font-black text-sm tracking-tight leading-tight text-gray-800">{{ $part->name }}</p>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">{{ $part->sku }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-bold text-gray-600 bg-gray-100 px-3 py-1.5 rounded-xl">{{ $part->category }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-black {{ $isCritical ? 'text-red-600' : 'text-gray-800' }}">{{ $part->stock }} {{ $part->unit }}</span>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Min: {{ $part->min_stock }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($isVeryCritical)
                                    <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-red-600 text-white animate-pulse">Kritis</span>
                                @elseif($isCritical)
                                    <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-amber-500 text-white">Rendah</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-emerald-500 text-white">Aman</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('parts.edit', $part) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('parts.destroy', $part) }}" method="POST" onsubmit="return confirm('Hapus suku cadang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mb-4">
                                        <i data-lucide="inbox" class="w-8 h-8"></i>
                                    </div>
                                    <h3 class="font-black text-gray-800 tracking-tight">Belum ada data</h3>
                                    <p class="text-gray-400 text-sm font-medium">Silakan tambah suku cadang pertama Anda.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
