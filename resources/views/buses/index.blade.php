@extends('layouts.app')

@section('title', 'Armada Bus')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-gray-900">Armada Bus</h1>
            <p class="text-gray-500 font-medium tracking-tight">Kelola daftar unit bus yang tersedia dalam sistem.</p>
        </div>
        <div class="flex items-center gap-3 w-full md:w-auto">
            <a href="{{ route('buses.create') }}" class="flex-1 md:flex-none flex items-center justify-center gap-2 bg-primary text-white px-6 py-3.5 rounded-2xl font-black text-sm hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 group">
                <i data-lucide="plus-circle" class="w-5 h-5 group-hover:rotate-90 transition-transform"></i>
                Tambah Unit Bus
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        <p class="font-bold text-sm">{{ session('success') }}</p>
    </div>
    @endif

    <!-- Buses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($buses as $bus)
            <div class="bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all group">
                <div class="flex items-start justify-between mb-6">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all shadow-sm">
                        <i data-lucide="bus" class="w-8 h-8"></i>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <span class="px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest {{ $bus->status === 'active' ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600' }}">
                            {{ $bus->status === 'active' ? 'Aktif' : 'Non-Aktif' }}
                        </span>
                        <div class="flex items-center gap-1">
                            <a href="{{ route('buses.edit', $bus) }}" class="p-2 text-gray-300 hover:text-blue-600 transition-colors">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('buses.destroy', $bus) }}" method="POST" onsubmit="return confirm('Hapus unit bus ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-300 hover:text-red-600 transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="space-y-1">
                    <h3 class="text-xl font-black tracking-tight text-gray-800">{{ $bus->bus_number }}</h3>
                    <p class="text-sm font-bold text-gray-400 uppercase tracking-[0.15em]">{{ $bus->plate_number }}</p>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-50 flex items-center justify-between">
                    <div class="flex items-center gap-2 text-gray-500">
                        <i data-lucide="layers" class="w-4 h-4 opacity-40"></i>
                        <span class="text-xs font-bold">{{ $bus->type }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-400">
                        <i data-lucide="clock" class="w-4 h-4 opacity-40"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Update {{ $bus->updated_at->diffForHumans(null, true) }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-20 rounded-[3rem] border border-dashed border-gray-200 text-center">
                <div class="flex flex-col items-center justify-center">
                    <div class="w-20 h-20 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mb-6">
                        <i data-lucide="truck" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-800 tracking-tight">Armada Masih Kosong</h3>
                    <p class="text-gray-400 font-medium mt-2 max-w-sm mx-auto">Anda belum menambahkan unit bus ke dalam sistem manajemen gudang.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
