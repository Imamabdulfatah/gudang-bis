@extends('layouts.app')

@section('title', 'Dashboard Inventaris')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col md:row items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-gray-900">Dashboard Utama</h1>
            <p class="text-gray-500 font-medium tracking-tight">Pantau ketersediaan suku cadang armada bis Anda.</p>
        </div>
        <div class="flex items-center gap-3 w-full md:w-auto">
            <a href="{{ asset('/') }}stock-transactions/create" class="flex-1 md:flex-none flex items-center justify-center gap-2 bg-primary text-white px-6 py-3.5 rounded-2xl font-black text-sm hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 group">
                <i data-lucide="plus-circle" class="w-5 h-5 group-hover:rotate-90 transition-transform"></i>
                Barang Keluar
            </a>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-all">
                <i data-lucide="package" class="w-6 h-6"></i>
            </div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none mb-2">Total Parts</p>
            <p class="text-2xl font-black leading-none">{{ $totalParts ?? 0 }}</p>
        </div>

        <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all group text-amber-600">
            <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-all">
                <i data-lucide="alert-circle" class="w-6 h-6"></i>
            </div>
            <p class="text-[10px] font-bold text-amber-400 uppercase tracking-widest leading-none mb-2">Stok Rendah</p>
            <p class="text-2xl font-black leading-none">{{ count($criticalParts ?? []) }}</p>
        </div>

        <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-all">
                <i data-lucide="truck" class="w-6 h-6"></i>
            </div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none mb-2">Total Bus</p>
            <p class="text-2xl font-black leading-none">{{ $totalBuses ?? 0 }}</p>
        </div>

        <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-slate-100 text-slate-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-all">
                <i data-lucide="activity" class="w-6 h-6"></i>
            </div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none mb-2">Transaksi Hari Ini</p>
            <p class="text-2xl font-black leading-none">{{ $todayTransactions ?? 0 }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-12 gap-8 items-start">
        <!-- Stock Alert Section (Mobile First focus) -->
        <div class="lg:col-span-12 space-y-4">
            <div class="flex items-center justify-between px-2">
                <h2 class="text-xl font-black tracking-tight flex items-center gap-3">
                    <i data-lucide="bell" class="w-6 h-6 text-red-500 fill-red-100"></i>
                    Peringatan Stok <span class="bg-red-100 text-red-600 text-[10px] uppercase font-black px-2 py-1 rounded-lg">{{ count($criticalParts ?? []) }}</span>
                </h2>
                <a href="#" class="text-xs font-bold text-blue-600 uppercase tracking-wider hover:underline">Lihat Semua</a>
            </div>
            
            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
                @forelse($criticalParts ?? [] as $part)
                    @php
                        $isCritical = $part->stock <= ($part->min_stock / 2);
                    @endphp
                    <div class="bg-white p-5 rounded-3xl border {{ $isCritical ? 'border-red-100 bg-red-50/20' : 'border-amber-100 bg-amber-50/20' }} shadow-sm flex flex-col justify-between hover:shadow-md transition-all relative overflow-hidden">
                        <div class="absolute -top-4 -right-4 w-20 h-20 {{ $isCritical ? 'bg-red-50' : 'bg-amber-50' }} rounded-full blur-2xl opacity-40"></div>
                        
                        <div class="relative">
                            <div class="flex items-start justify-between mb-3">
                                <span class="text-[10px] font-black uppercase bg-gray-100 text-gray-400 px-2.5 py-1.5 rounded-xl tracking-tight leading-none">{{ $part->sku }}</span>
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest {{ $isCritical ? 'bg-red-600 text-white animate-pulse' : 'bg-amber-600 text-white' }}">
                                    {{ $isCritical ? 'Kritis' : 'Rendah' }}
                                </span>
                            </div>
                            <h3 class="font-bold text-sm leading-tight text-gray-800 line-clamp-1 mb-1">{{ $part->name }}</h3>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none">{{ $part->category }}</p>
                        </div>
                        
                        <div class="mt-6 flex flex-col gap-3">
                            <div class="flex items-center justify-between font-bold">
                                <div class="flex flex-col">
                                    <span class="text-[9px] text-gray-400 uppercase tracking-widest">Sisa Stok</span>
                                    <span class="text-xl {{ $isCritical ? 'text-red-700' : 'text-amber-700' }}">{{ $part->stock }} <span class="text-xs font-medium">{{ $part->unit }}</span></span>
                                </div>
                                <div class="text-right flex flex-col">
                                    <span class="text-[9px] text-gray-400 uppercase tracking-widest">Minimal</span>
                                    <span class="text-sm text-gray-600 uppercase">{{ $part->min_stock }}</span>
                                </div>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden border border-gray-50">
                                @php $percent = min(100, ($part->stock / ($part->min_stock ?: 1)) * 100); @endphp
                                <div class="h-full rounded-full transition-all duration-1000 {{ $isCritical ? 'bg-red-600' : 'bg-amber-500' }}" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="sm:col-span-2 md:col-span-3 bg-white p-12 rounded-[2.5rem] border border-dashed border-gray-200 text-center flex flex-col items-center justify-center">
                        <div class="w-16 h-16 bg-blue-50 text-blue-300 rounded-full flex items-center justify-center mb-4">
                            <i data-lucide="check-circle-2" class="w-10 h-10"></i>
                        </div>
                        <h3 class="font-black text-gray-800 tracking-tight">Kondisi Stok Aman!</h3>
                        <p class="text-gray-400 text-sm font-medium">Belum ada suku cadang yang di bawah batas minimum.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="lg:col-span-8 space-y-4">
            <h2 class="text-xl font-black tracking-tight px-2 flex items-center gap-3">
                <i data-lucide="history" class="w-6 h-6 text-blue-600"></i>
                Aktifitas Gudang
            </h2>
            <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">
                                <th class="px-6 py-5">Barang</th>
                                <th class="px-6 py-5">Unit Bus</th>
                                <th class="px-6 py-5">Jumlah</th>
                                <th class="px-6 py-5">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($recentTransactions ?? [] as $trx)
                                <tr class="hover:bg-gray-50/50 transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all">
                                                <i data-lucide="settings" class="w-5 h-5"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-sm tracking-tight leading-tight">{{ $trx->part->name }}</p>
                                                <p class="text-[10px] font-bold text-gray-300 uppercase tracking-widest mt-0.5">{{ $trx->part->sku }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <i data-lucide="bus" class="w-4 h-4 text-gray-300"></i>
                                            <span class="font-black text-sm tracking-tight text-gray-700">{{ $trx->bus->bus_number ?? 'Spare' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-black text-sm text-red-600 bg-red-50 px-3 py-1.5 rounded-xl">-{{ $trx->quantity }} <span class="text-[9px] font-medium uppercase opacity-60">{{ $trx->part->unit }}</span></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-xs font-bold text-gray-400">{{ $trx->created_at->diffForHumans() }}</p>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <p class="text-gray-400 text-sm font-medium">Belum ada mutasi hari ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- System Summary Sidebar Desktop -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-slate-900 p-8 rounded-[2.5rem] text-white shadow-2xl relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-600 rounded-full blur-[60px] opacity-40"></div>
                
                <h3 class="text-lg font-black tracking-tight mb-6 relative z-10">Laporan Cepat</h3>
                
                <div class="space-y-6 relative z-10">
                    <div class="flex items-center justify-between p-4 bg-white/5 rounded-2xl border border-white/10">
                        <div class="flex items-center gap-3">
                            <i data-lucide="trending-up" class="w-5 h-5 text-emerald-400"></i>
                            <span class="text-sm font-bold text-gray-400">Kesehatan Stok</span>
                        </div>
                        <span class="text-xl font-black">94%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
