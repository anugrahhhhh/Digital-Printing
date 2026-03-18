@extends('layouts.guest')

@section('content')

{{-- ================= HERO SECTION (Primagraphia Style) ================= --}}
<section class="relative bg-gray-900 rounded-3xl overflow-hidden mb-12 shadow-2xl mx-auto max-w-7xl group">
    <div class="absolute inset-0 bg-gradient-to-r from-red-600/90 to-black/60 z-10"></div>
    <div class="relative z-20 px-10 py-24 md:py-32 flex flex-col md:flex-row items-center justify-between gap-12">
        <div class="text-left max-w-2xl animate-fade-in-up">
            <span class="inline-block px-4 py-1 bg-white/20 backdrop-blur-md text-white text-[10px] font-bold tracking-[0.2em] rounded-full mb-6 uppercase">Terlengkap & Tercepat</span>
            <h1 class="text-5xl md:text-7xl font-black text-white leading-tight mb-6 tracking-tighter">
                CETAK SEMUA <br> <span class="text-yellow-400">DI ANUGRAH</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-200 mb-10 font-light leading-relaxed max-w-xl">
                Digital print kualitas terbaik dengan rekomendasi spesifikasi pintar berbasis sistem TOPSIS. Praktis, berkualitas, dan profesional.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('products.index') }}" 
                   class="bg-white text-red-600 px-10 py-4 rounded-full font-black text-sm uppercase tracking-widest shadow-xl hover:bg-yellow-400 hover:text-black transition-all transform hover:-translate-y-1 active:scale-95">
                    Mulai Pesan Sekarang
                </a>
                <a href="https://wa.me/6285321300300" 
                   class="bg-green-500 text-white px-8 py-4 rounded-full font-black text-sm uppercase tracking-widest shadow-xl hover:bg-green-600 transition-all flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.113l.454.27c1.582.94 3.441 1.44 5.348 1.441 5.432 0 9.851-4.419 9.854-9.851.002-2.633-1.026-5.109-2.897-6.98-1.87-1.872-4.348-2.901-6.979-2.901-5.434 0-9.854 4.42-9.857 9.853-.001 2.03.626 4.01 1.811 5.706l.3.431-1.003 3.666 3.755-.985zm11.332-6.83c-.32-.16-1.89-.93-2.185-1.04-.294-.11-.51-.16-.724.16-.214.32-.83 1.04-1.016 1.25-.187.21-.374.24-.694.08-.32-.16-1.353-.497-2.575-1.587-.95-.85-1.592-1.898-1.782-2.217-.19-.32-.02-.49.14-.65.144-.144.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.054-.4-.027-.56-.08-.16-.724-1.74-1.007-2.42-.276-.665-.553-.574-.758-.585-.196-.01-.42-.01-.644-.01s-.587.085-.894.426c-.307.34-1.173 1.148-1.173 2.8s1.2 3.24 1.36 3.46c.16.22 2.36 3.605 5.717 5.056.8.345 1.423.55 1.91.706.804.255 1.535.218 2.112.132.643-.095 1.89-.77 2.156-1.513.267-.743.267-1.383.187-1.513-.08-.13-.294-.21-.614-.37z"/>
                    </svg>
                    WhatsApp
                </a>
            </div>
        </div>
        <div class="hidden md:block w-1/3 relative group-hover:scale-105 transition-transform duration-700">
            <img src="{{ asset('images/logo-cv.png') }}" class="w-full h-auto drop-shadow-[0_20px_50px_rgba(255,255,255,0.3)] opacity-80 rotate-12" alt="Hero Illustration">
        </div>
    </div>
</section>

{{-- ================= KATEGORI PRODUK (Primagraphia Style) ================= --}}
<section class="mb-20">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tighter">Kategori <span class="text-red-600">Terpopuler</span></h2>
        <a href="{{ route('products.index') }}" class="text-xs font-bold text-red-600 uppercase tracking-widest hover:underline">Lihat Semua →</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
        @foreach ($categories as $category)
            <div class="group relative bg-white border border-gray-100 p-8 rounded-3xl text-center shadow-sm hover:shadow-xl hover:border-red-100 transition-all duration-300 transform hover:-translate-y-2 cursor-pointer">
                <div class="w-20 h-20 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-red-600 transition-colors duration-300 overflow-hidden">
                    <img src="{{ $category->image_url }}" class="w-full h-full object-cover group-hover:scale-125 transition-transform duration-300" alt="{{ $category->name }}">
                </div>
                <h3 class="font-black text-sm text-gray-800 uppercase tracking-tight mb-2 group-hover:text-red-600">{{ $category->name }}</h3>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $category->total_products_count }} Produk</p>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 w-8 h-1 bg-red-600 scale-x-0 group-hover:scale-x-100 transition-transform rounded-full"></div>
            </div>
        @endforeach
    </div>
</section>

{{-- ================= PRODUK BARU & BEST SELLER ================= --}}
<section class="py-12 bg-gray-50 -mx-6 px-6 mb-20 rounded-[3rem] border border-gray-100">
    <div class="container mx-auto">
        <div class="text-center mb-16">
            <span class="text-red-600 font-black text-xs uppercase tracking-[0.3em]">Terlaris Pekan Ini</span>
            <h2 class="text-4xl font-black text-gray-800 tracking-tighter mt-2">Paling Sering <span class="text-red-600 underline decoration-yellow-400 underline-offset-8">Dipesan</span></h2>
        </div>

        @if ($featuredProducts->count())
            <div class="grid md:grid-cols-3 gap-10">
                @foreach ($featuredProducts as $product)
                    <div class="bg-white rounded-[2rem] overflow-hidden border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 group flex flex-col h-full">
                        
                        {{-- IMAGE --}}
                        <div class="relative overflow-hidden aspect-[4/3] bg-gray-100">
                            <img src="{{ $product->image_url }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute top-4 left-4 flex gap-2">
                                <span class="bg-red-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-tighter shadow-lg">Best Seller</span>
                            </div>
                        </div>

                        {{-- PRODUCT INFO --}}
                        <div class="p-8 flex flex-col flex-1">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">{{ $product->category->name }}</p>
                            <h3 class="font-black text-xl text-gray-800 mb-4 leading-tight group-hover:text-red-600 transition-colors">
                                {{ $product->name }}
                            </h3>

                            <p class="text-sm text-gray-500 mb-8 line-clamp-2 leading-relaxed">
                                {{ $product->description ?? 'Solusi cetak berkualitas tinggi dengan pengerjaan profesional dan cepat.' }}
                            </p>

                            <div class="mt-auto pt-6 border-t border-gray-50 flex items-center justify-between">
                                <div class="text-left leading-none">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Mulai Dari</p>
                                    <p class="text-xl font-black text-red-600 tracking-tighter">Rp {{ number_format($product->specifications->min('harga') ?? 0) }}</p>
                                </div>
                                <a href="{{ route('products.show', $product->id) }}"
                                   class="bg-gray-100 text-gray-800 px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all transform active:scale-95 shadow-sm">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white p-20 rounded-3xl border border-dashed border-gray-300 text-center">
                <p class="text-gray-400 font-bold italic">Produk unggulan sedang disiapkan...</p>
            </div>
        @endif
    </div>
</section>

{{-- ================= VALUE PROPOSITION (Primagraphia Style) ================= --}}
<section class="grid md:grid-cols-4 gap-8 mb-20">
    <div class="flex items-center gap-6 p-8 bg-white border border-gray-100 rounded-3xl shadow-sm hover:shadow-lg transition-all">
        <div class="text-4xl text-red-600">🏷️</div>
        <div>
            <h4 class="font-black text-sm text-gray-800 uppercase tracking-tight">Competitive Price</h4>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Harga Terjangkau</p>
        </div>
    </div>
    <div class="flex items-center gap-6 p-8 bg-white border border-gray-100 rounded-3xl shadow-sm hover:shadow-lg transition-all">
        <div class="text-4xl text-red-600">🛡️</div>
        <div>
            <h4 class="font-black text-sm text-gray-800 uppercase tracking-tight">Guarantee</h4>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Hasil Berkualitas</p>
        </div>
    </div>
    <div class="flex items-center gap-6 p-8 bg-white border border-gray-100 rounded-3xl shadow-sm hover:shadow-lg transition-all">
        <div class="text-4xl text-red-600">⚡</div>
        <div>
            <h4 class="font-black text-sm text-gray-800 uppercase tracking-tight">Fast Delivery</h4>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Pengiriman Cepat</p>
        </div>
    </div>
    <div class="flex items-center gap-6 p-8 bg-white border border-gray-100 rounded-3xl shadow-sm hover:shadow-lg transition-all">
        <div class="text-4xl text-red-600">🔒</div>
        <div>
            <h4 class="font-black text-sm text-gray-800 uppercase tracking-tight">Secure Payment</h4>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Keamanan Transaksi</p>
        </div>
    </div>
</section>

{{-- ================= CTA ================= --}}
<section class="bg-gradient-to-br from-gray-900 to-red-950 rounded-[3rem] p-16 md:p-24 text-center text-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-red-600 rounded-full blur-[150px] opacity-20 -mr-48 -mt-48"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-yellow-600 rounded-full blur-[100px] opacity-10 -ml-36 -mb-36"></div>
    
    <div class="relative z-10 max-w-3xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-black mb-6 tracking-tighter uppercase leading-tight">
            Ingin Hasil Cetak <span class="text-red-500">Maksimal</span>?
        </h2>
        <p class="text-lg text-gray-400 font-light mb-12">
            Gunakan fitur <span class="text-white font-bold">Rekomendasi Pintar (TOPSIS)</span> kami untuk mendapatkan spesifikasi bahan dan harga paling optimal sesuai kebutuhan Anda.
        </p>

        <div class="flex flex-wrap justify-center gap-6">
            @guest
                <a href="{{ route('register') }}"
                   class="bg-red-600 text-white px-12 py-5 rounded-full font-black text-xs uppercase tracking-widest hover:bg-red-700 transition-all shadow-[0_20px_40px_rgba(220,38,38,0.3)] transform hover:-translate-y-1">
                    Daftar Akun Gratis
                </a>
            @else
                <a href="{{ url('/rekomendasi') }}"
                   class="bg-white text-gray-900 px-12 py-5 rounded-full font-black text-xs uppercase tracking-widest hover:bg-yellow-400 transition-all shadow-2xl transform hover:-translate-y-1">
                    Coba Rekomendasi Pintar
                </a>
            @endguest
        </div>
    </div>
</section>

@endsection

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    
    @keyframes fade-in-up {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up { animation: fade-in-up 0.8s ease-out forwards; }
</style>
