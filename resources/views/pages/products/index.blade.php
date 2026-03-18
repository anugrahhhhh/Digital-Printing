@extends('layouts.guest')

@section('content')
<div class="container mx-auto px-6 py-12">
    
    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
        <div>
            <span class="text-red-600 font-black text-xs uppercase tracking-[0.3em]">Katalog Terlengkap</span>
            <h1 class="text-4xl md:text-5xl font-black text-gray-800 tracking-tighter mt-2 uppercase">Produk <span class="text-red-600">Unggulan</span></h1>
        </div>
        <p class="text-gray-500 text-sm max-w-md font-medium leading-relaxed">
            Temukan berbagai solusi cetak digital berkualitas tinggi. Mulai dari banner, stiker, hingga media promosi kustom lainnya.
        </p>
    </div>

    {{-- Smart Recommendation Entry (TOPSIS) --}}
    <div class="bg-gradient-to-r from-gray-900 via-red-950 to-gray-900 rounded-[2.5rem] p-10 md:p-14 mb-16 shadow-2xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-96 h-96 bg-red-600 rounded-full blur-[120px] opacity-10 -mr-48 -mt-48 group-hover:opacity-20 transition-opacity duration-700"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-yellow-600 rounded-full blur-[100px] opacity-5 -ml-32 -mb-32"></div>
        
        <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12">
            <div class="max-w-2xl">
                <div class="flex items-center gap-3 mb-6">
                    <span class="px-3 py-1 bg-white/10 backdrop-blur-md border border-white/20 text-white text-[10px] font-black uppercase tracking-widest rounded-full">New Feature</span>
                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                </div>
                <h2 class="text-3xl md:text-4xl font-black text-white mb-6 tracking-tighter uppercase leading-tight">
                    Bingung Memilih <br> Spesifikasi <span class="text-red-500">Terbaik</span>?
                </h2>
                <p class="text-gray-400 text-lg font-light leading-relaxed mb-8">
                    Gunakan fitur **Rekomendasi Cerdas** kami. Sistem akan menghitung spesifikasi paling optimal berdasarkan budget dan kebutuhan kualitas Anda secara matematis.
                </p>
                <a href="{{ route('rekomendasi') }}" class="inline-flex items-center gap-4 bg-white text-gray-900 px-10 py-4 rounded-full font-black text-xs uppercase tracking-widest hover:bg-yellow-400 transition-all transform hover:-translate-y-1 shadow-xl">
                    Coba Rekomendasi Pintar
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
            <div class="hidden lg:block w-72 h-72 relative">
                <div class="absolute inset-0 bg-red-600 rounded-[3rem] rotate-12 opacity-20 animate-pulse"></div>
                <div class="absolute inset-0 bg-white/10 backdrop-blur-xl rounded-[3rem] flex items-center justify-center border border-white/20 shadow-2xl">
                    <div class="text-center">
                        <div class="text-5xl mb-4">🤖</div>
                        <p class="text-white font-black text-[10px] uppercase tracking-widest">AI Recommendation</p>
                        <p class="text-red-500 font-bold text-[8px] uppercase tracking-[0.3em] mt-1">Based on TOPSIS</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Category Selection UI --}}
    <div class="mb-16">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="text-xl font-black text-gray-900 uppercase tracking-tighter">Kategori Utama</h3>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Daftar kategori level teratas</p>
            </div>
            <div class="flex gap-2">
                <button class="w-10 h-10 rounded-full border border-gray-100 flex items-center justify-center text-gray-400 hover:bg-red-600 hover:text-white transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button class="w-10 h-10 rounded-full border border-gray-100 flex items-center justify-center text-gray-400 hover:bg-red-600 hover:text-white transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-6">
            @php
                $categoryIcons = [
                    'Banner' => '🚩',
                    'Brosur' => '📄',
                    'Kalender' => '📅',
                    'Kartu Nama' => '💳',
                    'Poster' => '🖼️',
                    'Stiker' => '🏷️',
                    'Undangan' => '✉️'
                ];
            @endphp
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->id]) }}#products-list" 
                   class="group flex flex-col items-center p-6 bg-white border {{ request('category') == $category->id ? 'border-red-600 bg-red-50' : 'border-gray-100 shadow-sm' }} rounded-[2rem] hover:shadow-xl hover:border-red-200 transition-all text-center">
                    <div class="w-16 h-16 {{ request('category') == $category->id ? 'bg-red-600 text-white' : 'bg-gray-50 text-gray-400' }} rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-red-600 group-hover:text-white transition-all duration-500 shadow-sm overflow-hidden">
                        <img src="{{ $category->image_url }}" class="w-full h-full object-cover" alt="{{ $category->name }}">
                    </div>
                    <span class="text-[10px] font-black {{ request('category') == $category->id ? 'text-red-600' : 'text-gray-800' }} uppercase tracking-widest group-hover:text-red-600 transition-colors leading-tight">
                        {{ $category->name }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-4 mb-12">
        <form action="{{ route('products.index') }}" method="GET" class="flex flex-wrap items-center gap-4 w-full">
            <div class="relative flex-1 min-w-[300px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk digital printing..." 
                       class="w-full pl-12 pr-6 py-4 bg-white border border-gray-100 rounded-2xl text-sm focus:ring-2 focus:ring-red-100 focus:border-red-600 transition-all shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            
            <select name="category" class="px-6 py-4 bg-white border border-gray-100 rounded-2xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-red-100 focus:border-red-600 transition-all shadow-sm outline-none appearance-none cursor-pointer pr-12">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-gray-900 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-red-600 transition-all shadow-lg active:scale-95">
                Filter
            </button>
        </form>
    </div>

    {{-- Product Grid --}}
    <div id="products-list" class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 scroll-mt-24">
        @forelse ($products as $product)
            <div class="group bg-white rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden flex flex-col h-full relative">
                {{-- Badge --}}
                <div class="absolute top-4 left-4 z-10">
                    <span class="bg-white/90 backdrop-blur-sm text-gray-900 text-[8px] font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-sm">
                        {{ $product->category->name }}
                    </span>
                </div>

                {{-- Image --}}
                <div class="relative aspect-[4/3] overflow-hidden bg-gray-50">
                    <img src="{{ $product->image_url }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="{{ $product->name }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>

                {{-- Content --}}
                <div class="p-8 flex flex-col flex-1">
                    <h3 class="font-black text-xl text-gray-800 mb-3 group-hover:text-red-600 transition-colors uppercase tracking-tighter leading-tight">
                        {{ $product->name }}
                    </h3>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-2 font-medium leading-relaxed">
                        {{ $product->description ?? 'Solusi cetak digital berkualitas tinggi dengan pengerjaan profesional dan cepat.' }}
                    </p>

                    <div class="mt-auto pt-6 border-t border-gray-50 flex items-center justify-between">
                        <div>
                            <p class="text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-1">Mulai Dari</p>
                            <p class="text-lg font-black text-red-600 tracking-tighter">
                                Rp{{ number_format($product->specifications->min('harga') ?? 0) }}
                            </p>
                        </div>
                        <a href="{{ route('products.show', $product->id) }}" class="w-12 h-12 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 hover:bg-red-600 hover:text-white transition-all transform active:scale-95 group/btn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover/btn:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <div class="text-6xl mb-6">🔍</div>
                <h3 class="text-xl font-black text-gray-800 uppercase tracking-tighter">Produk Tidak Ditemukan</h3>
                <p class="text-gray-500 mt-2 font-medium">Coba gunakan kata kunci pencarian yang lain.</p>
            </div>
        @endforelse
    </div>

    {{-- Bottom Support --}}
    <div class="mt-24 text-center">
        <p class="text-gray-400 font-bold text-xs uppercase tracking-[0.3em] mb-4">Masih Butuh Bantuan?</p>
        <a href="https://wa.me/6285321300300" class="inline-flex items-center gap-3 text-gray-800 hover:text-red-600 font-black text-lg tracking-tighter transition-colors uppercase">
            Hubungi Customer Service Kami
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
        </a>
    </div>
</div>
@push('scripts')
<script>
    // Smooth scroll for anchors
    window.addEventListener('load', () => {
        if (window.location.hash) {
            const element = document.querySelector(window.location.hash);
            if (element) {
                element.scrollIntoView({ behavior: 'smooth' });
            }
        }
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>
@endpush
@endsection
