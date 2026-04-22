<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang | Bengkel Bis App</title>
    
    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af', 
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .hero-pattern {
            background-color: #f8fafc;
            background-image: radial-gradient(#cbd5e1 0.5px, transparent 0.5px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-white text-slate-900 selection:bg-blue-100 selection:text-blue-900 overflow-x-hidden">

    <!-- Top Navigation -->
    <nav class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-blue-600 p-2 rounded-xl shadow-lg shadow-blue-200">
                    <i data-lucide="bus" class="w-6 h-6 text-white"></i>
                </div>
                <span class="font-extrabold text-xl tracking-tight">GudangBis<span class="text-blue-600">.</span></span>
            </div>
            
            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" class="font-bold text-sm text-slate-600 hover:text-blue-600 transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-bold text-sm text-slate-600 hover:text-blue-600 transition-colors">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-slate-900 text-white px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-black transition-all shadow-lg shadow-slate-200">Daftar</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 hero-pattern overflow-hidden">
        <!-- Floating shapes -->
        <div class="absolute top-40 -right-20 w-96 h-96 bg-blue-50 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-indigo-50 rounded-full blur-3xl opacity-50"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10 text-center lg:text-left grid lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-8">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-700 rounded-full text-xs font-bold uppercase tracking-widest animate-fade-in">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                    Sistem Inventaris v2.4
                </div>
                
                <h1 class="text-5xl lg:text-7xl font-black tracking-tight text-slate-900 leading-[1.1]">
                    Manajemen <br>
                    <span class="text-blue-600">Suku Cadang</span> <br>
                    Tanpa Ribet.
                </h1>
                
                <p class="text-lg text-slate-500 max-w-lg mx-auto lg:mx-0 font-medium leading-relaxed">
                    Sistem inventaris bengkel bis termodern dengan fitur integrasi kamera HP sebagai Barcode Scanner & Real-time Stock Alert.
                </p>

                <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                    <a href="{{ route('dashboard') }}" class="w-full sm:w-auto bg-blue-600 text-white px-8 py-4 rounded-2xl font-black text-lg hover:bg-blue-700 transition-all shadow-xl shadow-blue-200 flex items-center justify-center gap-3 group">
                        Enter Dashboard
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="{{ route('stock-transactions.create') }}" class="w-full sm:w-auto bg-white text-slate-900 border-2 border-slate-100 px-8 py-4 rounded-2xl font-bold text-lg hover:border-blue-100 hover:bg-blue-50/20 transition-all flex items-center justify-center gap-3">
                        <i data-lucide="scan" class="w-5 h-5 text-blue-600"></i>
                        Scan Barang
                    </a>
                </div>
                
                <div class="flex items-center gap-6 justify-center lg:justify-start pt-4">
                    <div class="flex -space-x-3">
                        <div class="w-10 h-10 rounded-full bg-slate-200 border-2 border-white flex items-center justify-center text-xs font-bold">M1</div>
                        <div class="w-10 h-10 rounded-full bg-blue-200 border-2 border-white flex items-center justify-center text-xs font-bold text-blue-700">M2</div>
                        <div class="w-10 h-10 rounded-full bg-indigo-200 border-2 border-white flex items-center justify-center text-xs font-bold text-indigo-700">M3</div>
                    </div>
                    <p class="text-sm font-bold text-slate-400">Digunakan oleh 12+ Mekanik</p>
                </div>
            </div>

            <div class="relative hidden lg:block">
                <!-- Decorative device frame -->
                <div class="relative z-10 bg-white p-4 rounded-[2.5rem] shadow-2xl border border-slate-100 animate-float">
                    <div class="rounded-[2rem] overflow-hidden border border-slate-50">
                        <img src="https://images.unsplash.com/photo-1530046339160-ce3e5b097a2f?q=80&w=800&auto=format&fit=crop" alt="Workshop Illustration" class="w-full grayscale hover:grayscale-0 transition-all duration-700">
                    </div>
                </div>
                <!-- Mini status floating card -->
                <div class="absolute -bottom-6 -left-6 z-20 bg-white p-5 rounded-3xl shadow-xl border border-slate-50 flex items-center gap-4 animate-bounce-slow">
                    <div class="p-3 bg-red-50 text-red-600 rounded-2xl">
                        <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Stock Alert</p>
                        <p class="text-sm font-extrabold">Rem Belakang Low!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center space-y-4 mb-16">
                <h2 class="text-sm font-bold text-blue-600 uppercase tracking-[0.3em]">Core Features</h2>
                <p class="text-4xl font-extrabold tracking-tight">Efisien. Cepat. Akurat.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="p-10 rounded-[2.5rem] border border-slate-50 bg-slate-50/30 hover:bg-white hover:shadow-xl hover:border-slate-100 transition-all group">
                    <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all">
                        <i data-lucide="camera" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Kamera Scanner</h3>
                    <p class="text-slate-500 leading-relaxed font-medium">Input SKU barang dalam hitungan detik menggunakan kamera HP Anda.</p>
                </div>
                <!-- Feature 2 -->
                <div class="p-10 rounded-[2.5rem] border border-slate-50 bg-slate-50/30 hover:bg-white hover:shadow-xl hover:border-slate-100 transition-all group">
                    <div class="w-14 h-14 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-red-600 group-hover:text-white transition-all">
                        <i data-lucide="bell" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Smart Alert</h3>
                    <p class="text-slate-500 leading-relaxed font-medium">Dapatkan notifikasi visual real-time jika stok menyentuh batas kritis.</p>
                </div>
                <!-- Feature 3 -->
                <div class="p-10 rounded-[2.5rem] border border-slate-50 bg-slate-50/30 hover:bg-white hover:shadow-xl hover:border-slate-100 transition-all group">
                    <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        <i data-lucide="bar-chart-3" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Laporan Detail</h3>
                    <p class="text-slate-500 leading-relaxed font-medium">Pantau setiap mutasi barang keluar-masuk dengan histori yang lengkap.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 border-t border-slate-50">
        <div class="max-w-7xl mx-auto px-6 text-center text-slate-400 text-xs font-bold uppercase tracking-widest">
            &copy; 2026 GudangBis. Built for Speed and Accuracy.
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
    
    <style>
        @keyframes float { 
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-bounce-slow { animation: bounce 3s infinite; }
        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
        .animate-fade-in { animation: fade-in 1s ease-out; }
    </style>
</body>
</html>
