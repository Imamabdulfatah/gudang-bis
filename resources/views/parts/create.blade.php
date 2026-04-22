@extends('layouts.app')

@section('title', 'Tambah Suku Cadang')

@section('content')
<div class="max-w-2xl mx-auto space-y-8">
    <!-- Page Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('parts.index') }}" class="p-3 bg-white border border-gray-100 rounded-2xl text-gray-400 hover:text-primary hover:shadow-md transition-all">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="text-2xl font-black tracking-tight text-gray-900">Tambah Suku Cadang</h1>
            <p class="text-gray-500 font-medium tracking-tight text-sm">Masukkan detail informasi suku cadang baru.</p>
        </div>
    </div>

    <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm">
        <form action="{{ route('parts.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Nomor SKU</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" placeholder="Contoh: BRK-001" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-primary/10 transition-all font-bold text-sm @error('sku') border-red-500 @enderror" required>
                    @error('sku') <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Kategori</label>
                    <select name="category" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-primary/10 transition-all font-bold text-sm" required>
                        <option value="Mesin">Mesin</option>
                        <option value="Rem">Rem</option>
                        <option value="Kelistrikan">Kelistrikan</option>
                        <option value="Body">Body</option>
                        <option value="Interior">Interior</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Nama Barang</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama suku cadang lengkap" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-primary/10 transition-all font-bold text-sm @error('name') border-red-500 @enderror" required>
                @error('name') <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Stok Awal</label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-primary/10 transition-all font-bold text-sm" required>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Min. Stok</label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', 5) }}" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-primary/10 transition-all font-bold text-sm" required>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Satuan</label>
                    <input type="text" name="unit" value="{{ old('unit', 'Pcs') }}" placeholder="Pcs/Liter/Set" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-primary/10 transition-all font-bold text-sm" required>
                </div>
            </div>

            <button type="submit" class="w-full bg-primary text-white py-5 rounded-2xl font-black text-sm hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 flex items-center justify-center gap-3 mt-4">
                <i data-lucide="save" class="w-5 h-5"></i>
                Simpan Suku Cadang
            </button>
        </form>
    </div>
</div>
@endsection
