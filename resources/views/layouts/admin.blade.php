<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - CV Anugrah Murni Sejati</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f9fa] flex h-screen overflow-hidden">

    {{-- Sidebar --}}
    <aside class="w-72 bg-[#1a1c23] h-full flex flex-col shrink-0 shadow-2xl z-50">
        <div class="p-8">
            <div class="flex items-center space-x-3 mb-10">
                <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-900/20">
                    <span class="text-white font-black text-xl">A</span>
                </div>
                <div>
                    <h1 class="text-white font-black text-lg leading-none tracking-tighter uppercase">Anugrah</h1>
                    <p class="text-[9px] text-red-500 font-bold tracking-[0.2em] uppercase mt-1">Admin Panel</p>
                </div>
            </div>

            <nav class="space-y-2">
                <p class="text-[10px] font-black text-gray-500 uppercase tracking-[0.3em] mb-4 ml-2">Menu Utama</p>
                
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3.5 bg-red-600 text-white rounded-2xl transition-all shadow-lg shadow-red-900/20 group">
                    <span class="mr-3 text-lg group-hover:scale-110 transition-transform">📊</span>
                    <span class="text-xs font-bold uppercase tracking-widest">Dashboard</span>
                </a>

                <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-3.5 text-gray-400 hover:text-white hover:bg-white/5 rounded-2xl transition-all group">
                    <span class="mr-3 text-lg group-hover:scale-110 transition-transform">📦</span>
                    <span class="text-xs font-bold uppercase tracking-widest">Produk</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3.5 text-gray-400 hover:text-white hover:bg-white/5 rounded-2xl transition-all group">
                    <span class="mr-3 text-lg group-hover:scale-110 transition-transform">📂</span>
                    <span class="text-xs font-bold uppercase tracking-widest">Kategori</span>
                </a>

                <a href="{{ route('rekomendasi') }}" class="flex items-center px-4 py-3.5 text-gray-400 hover:text-white hover:bg-white/5 rounded-2xl transition-all group">
                    <span class="mr-3 text-lg group-hover:scale-110 transition-transform">⚖️</span>
                    <span class="text-xs font-bold uppercase tracking-widest">TOPSIS</span>
                </a>

                <a href="{{ route('orders.index') }}" class="flex items-center px-4 py-3.5 text-gray-400 hover:text-white hover:bg-white/5 rounded-2xl transition-all group">
                    <span class="mr-3 text-lg group-hover:scale-110 transition-transform">💳</span>
                    <span class="text-xs font-bold uppercase tracking-widest">Transaksi</span>
                </a>
            </nav>
        </div>

        <div class="mt-auto p-8 border-t border-white/5 bg-black/20">
            <div class="flex items-center space-x-3 mb-6">
                <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center text-white font-bold border border-white/10">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">Administrator</p>
                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                </div>
            </div>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-3 bg-red-600/10 text-red-500 hover:bg-red-600 hover:text-white rounded-xl transition-all text-[10px] font-black uppercase tracking-widest">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout System
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 flex flex-col overflow-hidden">
        {{-- Top Header --}}
        <header class="bg-white border-b border-gray-100 px-10 py-6 flex justify-between items-center shrink-0">
            <div class="flex items-center space-x-4">
                <a href="{{ url('/') }}" class="text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-red-600 transition-colors flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Lihat Website Utama
                </a>
            </div>
            <div class="flex items-center space-x-6">
                <div class="text-right">
                    <p class="text-[9px] text-gray-400 font-bold uppercase tracking-[0.2em] mb-1">Status Server</p>
                    <div class="flex items-center text-[10px] font-black text-green-600 uppercase">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                        Terhubung Online
                    </div>
                </div>
            </div>
        </header>

        {{-- Scrollable Content Area --}}
        <div class="flex-1 overflow-y-auto p-10 bg-[#f8f9fa] custom-scrollbar space-y-8">
            @yield('header')
            @yield('content')
        </div>
    </main>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #d1d5db; }
    </style>
</body>
</html>
