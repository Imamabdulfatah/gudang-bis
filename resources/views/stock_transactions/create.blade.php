@extends('layouts.app')

@section('title', 'Input Barang Keluar')

@push('styles')
<!-- Tom Select CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<style>
    .ts-control { border-radius: 1rem !important; padding: 0.75rem 1rem !important; border-color: #f1f5f9 !important; font-size: 0.875rem !important; font-weight: 500 !important; }
    .ts-dropdown { border-radius: 1rem !important; border-color: #f1f5f9 !important; box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1) !important; padding: 0.5rem !important; }
    .ts-dropdown .active { background-color: #eff6ff !important; color: #1e40af !important; border-radius: 0.75rem !important; }
</style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto space-y-8">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ asset('/') }}dashboard" class="p-3 bg-white border border-gray-100 rounded-2xl text-gray-400 hover:text-primary transition-all shadow-sm">
            <i data-lucide="chevron-left" class="w-6 h-6"></i>
        </a>
        <div>
            <h1 class="text-2xl font-black tracking-tight">Input Barang Keluar</h1>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-0.5 leading-none">Mutasi Stok Gudang</p>
        </div>
    </div>

    <!-- Scanner Section -->
    <div class="bg-slate-900 rounded-[2.5rem] p-6 shadow-2xl relative overflow-hidden group">
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-600 rounded-full blur-[60px] opacity-20"></div>
        
        <div class="flex items-center justify-between mb-6 relative z-10 px-2">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-white/10 rounded-2xl border border-white/10">
                    <i data-lucide="scan" class="w-5 h-5 text-blue-400"></i>
                </div>
                <div>
                    <h2 class="text-white font-bold tracking-tight">Scan Barcode / SKU</h2>
                    <p class="text-white/40 text-[10px] font-bold uppercase tracking-widest">Gunakan Kamera Perangkat</p>
                </div>
            </div>
            <button id="start-scan" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-xl font-black text-xs uppercase tracking-widest transition-all shadow-lg shadow-blue-900/50 flex items-center gap-2">
                <i data-lucide="camera" class="w-4 h-4"></i>
                Buka Kamera
            </button>
        </div>

        <div id="reader" class="rounded-3xl overflow-hidden bg-black/40 border border-white/5 aspect-video flex items-center justify-center relative">
            <div class="text-center space-y-2 text-white/20 group-hover:text-white/40 transition-colors">
                <i data-lucide="maximize" class="w-12 h-12 mx-auto stroke-[1]"></i>
                <p class="text-xs font-bold uppercase tracking-widest">Kamera Belum Aktif</p>
            </div>
            <div id="scanner-status" class="absolute bottom-4 left-4 hidden items-center gap-2 bg-blue-600 text-white px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-tight">
                <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                Scanning...
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <form id="transaction-form" action="{{ asset('stock-transactions') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm space-y-8">
            <!-- Part Select -->
            <div class="space-y-3">
                <label class="flex items-center gap-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest px-2">
                    <i data-lucide="package" class="w-4 h-4 text-blue-600"></i>
                    Pilih Suku Cadang <span class="text-red-500 font-black">*</span>
                </label>
                <select id="part_id" name="part_id" class="w-full" required>
                    <option value="">Cari Nama atau SKU...</option>
                    @foreach($parts ?? [] as $part)
                        <option value="{{ $part->id }}" data-sku="{{ $part->sku }}">
                            [{{ $part->sku }}] {{ $part->name }} (Sisa: {{ $part->stock }} {{ $part->unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Bus Select -->
            <div class="space-y-3">
                <label class="flex items-center gap-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest px-2 group">
                    <i data-lucide="bus" class="w-4 h-4 text-blue-600"></i>
                    Unit Bus <span class="text-gray-300 font-medium ml-auto">(Opsional)</span>
                </label>
                <select id="bus_id" name="bus_id" class="w-full">
                    <option value="">Pilih Nomor Bus...</option>
                    @foreach($buses ?? [] as $bus)
                        <option value="{{ $bus->id }}">{{ $bus->bus_number }} ({{ $bus->plate_number }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <!-- Quantity -->
                <div class="space-y-3">
                    <label class="flex items-center gap-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest px-2">
                        <i data-lucide="hash" class="w-4 h-4 text-blue-600"></i>
                        Jumlah <span class="text-red-500 font-black">*</span>
                    </label>
                    <input type="number" name="quantity" min="1" value="1" required class="w-full bg-gray-50/50 border border-gray-100 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-100 focus:bg-white transition-all font-black text-lg outline-none">
                </div>

                <!-- Mechanic -->
                <div class="space-y-3">
                    <label class="flex items-center gap-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest px-2">
                        <i data-lucide="user" class="w-4 h-4 text-blue-600"></i>
                        Mekanik <span class="text-red-500 font-black">*</span>
                    </label>
                    <input type="text" name="mechanic_name" required placeholder="Nama Mekanik" class="w-full bg-gray-50/50 border border-gray-100 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-blue-100 focus:bg-white transition-all font-bold text-sm outline-none">
                </div>
            </div>

            <!-- Notes -->
            <div class="space-y-3">
                <label class="flex items-center gap-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest px-2">
                    <i data-lucide="file-text" class="w-4 h-4 text-blue-600"></i>
                    Catatan <span class="text-gray-300 font-medium ml-auto">(Opsional)</span>
                </label>
                <textarea name="notes" rows="2" placeholder="Detail keterangan mutasi..." class="w-full bg-gray-50/50 border border-gray-100 rounded-2xl px-5 py-3 focus:ring-2 focus:ring-blue-100 focus:bg-white transition-all font-medium text-sm outline-none resize-none"></textarea>
            </div>
        </div>

        <!-- Submit -->
        <button type="submit" id="btn-submit" class="w-full bg-blue-600 text-white p-6 rounded-[2rem] font-black text-xl hover:bg-blue-700 transition-all shadow-2xl shadow-blue-200 border-b-4 border-blue-800 active:border-b-0 active:translate-y-1 flex items-center justify-center gap-4 group">
            <i data-lucide="send" class="w-6 h-6 group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
            SIMPAN TRANSAKSI
        </button>
    </form>
</div>
@endsection

@push('scripts')
<!-- Libraries (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    // 1. Initialize Tom Select
    const partSelect = new TomSelect('#part_id', {
        create: false,
        sortField: { field: "text", direction: "asc" }
    });
    
    new TomSelect('#bus_id', {
        create: false,
        sortField: { field: "text", direction: "asc" }
    });

    // 2. Barcode Scanner Logic
    const htm5QrCode = new Html5Qrcode("reader");
    const scanBtn = document.getElementById('start-scan');
    const statusLabel = document.getElementById('scanner-status');
    let isScanning = false;

    const onScanSuccess = (decodedText) => {
        console.log(`Scan Result: ${decodedText}`);
        
        // Find part by SKU in Tom Select options
        const options = partSelect.options;
        let foundId = null;
        
        Object.keys(options).forEach(key => {
            if (options[key].sku === decodedText) {
                foundId = key;
            }
        });

        if (foundId) {
            partSelect.setValue(foundId);
            // Vibrasi sukses (jika didukung)
            if (window.navigator.vibrate) window.navigator.vibrate(100);
            
            // Auto close scanner after success
            stopScanner();
        } else {
            alert(`SKU "${decodedText}" tidak ditemukan di database.`);
        }
    };

    const stopScanner = () => {
        htm5QrCode.stop().then(() => {
            isScanning = false;
            scanBtn.innerHTML = '<i data-lucide="camera" class="w-4 h-4"></i> Buka Kamera';
            statusLabel.classList.add('hidden');
            lucide.createIcons();
        });
    };

    scanBtn.addEventListener('click', () => {
        if (isScanning) {
            stopScanner();
        } else {
            const config = { fps: 10, qrbox: { width: 250, height: 250 } };
            htm5QrCode.start({ facingMode: "environment" }, config, onScanSuccess)
                .then(() => {
                    isScanning = true;
                    scanBtn.innerHTML = 'Hentikan Scan';
                    statusLabel.classList.remove('hidden');
                })
                .catch(err => {
                    console.error(err);
                    alert("Gagal meakses kamera. Pastikan memberikan izin.");
                });
        }
    });

    // 3. Form AJAX Logic (Mobile First focus - instant feedback)
    document.getElementById('transaction-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-submit');
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());

        btn.disabled = true;
        btn.innerHTML = 'MEMPROSES...';

        fetch(this.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(res => {
            if (res.success) {
                alert('Transaksi berhasil disimpan!');
                window.location.href = "{{ asset('/') }}dashboard";
            } else {
                alert('Error: ' + res.message);
                btn.disabled = false;
                btn.innerHTML = 'SIMPAN TRANSAKSI';
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan sistem.');
            btn.disabled = false;
            btn.innerHTML = 'SIMPAN TRANSAKSI';
        });
    });
</script>
@endpush
