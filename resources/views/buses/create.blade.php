@extends('layouts.app')

@section('title', 'Tambah Unit Bus')

@section('content')
<div class="max-w-2xl mx-auto space-y-8">
    <!-- Page Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('buses.index') }}" class="p-3 bg-white border border-gray-100 rounded-2xl text-gray-400 hover:text-primary hover:shadow-md transition-all">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="text-2xl font-black tracking-tight text-gray-900">Tambah Unit Bus</h1>
            <p class="text-gray-500 font-medium tracking-tight text-sm">Daftarkan armada bus baru ke dalam sistem.</p>
        </div>
    </div>

    <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm">
        <form action="{{ route('buses.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Nomor Bus / Nama Unit</label>
                <input type="text" name="bus_number" value="{{ old('bus_number') }}" placeholder="Contoh: Bus 01 / Jetbus 5" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-primary/10 transition-all font-bold text-sm @error('bus_number') border-red-500 @enderror" required>
                @error('bus_number') <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Nomor Plat</label>
                    <input type="text" name="plate_number" value="{{ old('plate_number') }}" placeholder="Contoh: B 1234 XYZ" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-primary/10 transition-all font-bold text-sm" required>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Tipe Bus</label>
                    <select name="type" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-primary/10 transition-all font-bold text-sm" required>
                        <option value="SHD (Super High Decker)">SHD (Super High Decker)</option>
                        <option value="HDD (High Double Decker)">HDD (High Double Decker)</option>
                        <option value="DD (Double Decker)">DD (Double Decker)</option>
                        <option value="Medium Bus">Medium Bus</option>
                        <option value="Micro Bus">Micro Bus</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Status Operasional</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="relative flex items-center gap-3 p-4 bg-gray-50 rounded-2xl cursor-pointer hover:bg-emerald-50 transition-all group border-2 border-transparent has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
                        <input type="radio" name="status" value="active" class="hidden" checked>
                        <div class="w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center group-hover:border-emerald-500 transition-all ring-offset-2 ring-emerald-500 checked:bg-emerald-500">
                            <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 opacity-0 group-has-[:checked]:opacity-100 transition-opacity"></div>
                        </div>
                        <span class="font-bold text-sm text-gray-600 group-has-[:checked]:text-emerald-700">Aktif / Jalan</span>
                    </label>

                    <label class="relative flex items-center gap-3 p-4 bg-gray-50 rounded-2xl cursor-pointer hover:bg-red-50 transition-all group border-2 border-transparent has-[:checked]:border-red-500 has-[:checked]:bg-red-50">
                        <input type="radio" name="status" value="inactive" class="hidden">
                        <div class="w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center group-hover:border-red-500 transition-all ring-offset-2 ring-red-500">
                            <div class="w-2.5 h-2.5 rounded-full bg-red-500 opacity-0 group-has-[:checked]:opacity-100 transition-opacity"></div>
                        </div>
                        <span class="font-bold text-sm text-gray-600 group-has-[:checked]:text-red-700">Non-Aktif / Perbaikan</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="w-full bg-primary text-white py-5 rounded-2xl font-black text-sm hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 flex items-center justify-center gap-3 mt-4">
                <i data-lucide="save" class="w-5 h-5"></i>
                Simpan Unit Bus
            </button>
        </form>
    </div>
</div>
@endsection
