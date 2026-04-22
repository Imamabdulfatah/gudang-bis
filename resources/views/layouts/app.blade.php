<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bengkel Bis App')</title>
    
    <!-- Tailwind CSS (CDN) - Wrapped in asset() for cPanel subdirectories if needed -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af', // blue-800
                        secondary: '#475569', // slate-600
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        .sidebar-active { background-color: #f1f5f9; color: #1e40af; border-right: 4px solid #1e40af; }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-900 overflow-x-hidden">

    <!-- Mobile Topbar -->
    <div class="lg:hidden bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between sticky top-0 z-50">
        <div class="flex items-center gap-2 text-primary">
            <div class="bg-primary p-1.5 rounded-lg shadow-sm">
                <i data-lucide="bus" class="w-5 h-5 text-white"></i>
            </div>
            <span class="font-bold text-lg tracking-tight">GudangBis</span>
        </div>
        <button id="toggle-sidebar" class="p-2 rounded-xl hover:bg-gray-100 transition-colors">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
    </div>

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-[60] w-64 bg-white border-r border-gray-200 transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300 ease-in-out shadow-xl lg:shadow-none">
            <div class="h-full flex flex-col">
                <!-- Sidebar Header -->
                <div class="hidden lg:flex items-center gap-3 p-6 mb-2">
                    <div class="bg-primary p-2 rounded-xl shadow-lg shadow-blue-200">
                        <i data-lucide="bus" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h1 class="font-bold text-xl leading-none tracking-tight">GudangBis</h1>
                        <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1.5 inline-block">Management System</span>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 mt-4 space-y-1 overflow-y-auto">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-3 mb-2">Main Menu</p>
                    
                    <a href="{{ asset('/') }}dashboard" class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all group {{ request()->is('*/dashboard') || request()->is('dashboard') ? 'sidebar-active shadow-sm' : 'text-gray-500 hover:bg-gray-100' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        <span class="font-semibold text-sm">Dashboard</span>
                    </a>

                    <a href="{{ asset('/') }}stock-transactions/create" class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all group {{ request()->is('*/stock-transactions/create') || request()->is('stock-transactions/create') ? 'sidebar-active shadow-sm' : 'text-gray-500 hover:bg-gray-100' }}">
                        <i data-lucide="arrow-up-right" class="w-5 h-5 text-red-500"></i>
                        <span class="font-semibold text-sm">Input Barang Keluar</span>
                    </a>

                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-3 mb-2 mt-6">Inventory Data</p>
                    
                    <a href="{{ route('parts.index') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all group {{ request()->is('parts*') ? 'sidebar-active shadow-sm' : 'text-gray-500 hover:bg-gray-100' }}">
                        <i data-lucide="package" class="w-5 h-5"></i>
                        <span class="font-semibold text-sm">Daftar Suku Cadang</span>
                    </a>

                    <a href="{{ route('buses.index') }}" class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all group {{ request()->is('buses*') ? 'sidebar-active shadow-sm' : 'text-gray-500 hover:bg-gray-100' }}">
                        <i data-lucide="truck" class="w-5 h-5"></i>
                        <span class="font-semibold text-sm">Armada Bus</span>
                    </a>
                </nav>

                <!-- User Profile -->
                <div class="p-4 border-t border-gray-100">
                    <div class="flex items-center gap-3 px-3 py-3 bg-gray-50 rounded-2xl">
                        <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-xs">
                            A
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold truncate">Admin Gudang</p>
                            <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest">Workshop Lead</p>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 min-w-0 overflow-auto relative">
            <!-- Sidebar Backdrop for Mobile -->
            <div id="sidebar-backdrop" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-[55] hidden lg:hidden"></div>
            
            <div class="p-4 md:p-8 max-w-7xl mx-auto animate-fade-in">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script>
        lucide.createIcons();

        const toggleBtn = document.getElementById('toggle-sidebar');
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        if(toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
        if(backdrop) backdrop.addEventListener('click', toggleSidebar);
    </script>
    
    @stack('scripts')
</body>
</html>
