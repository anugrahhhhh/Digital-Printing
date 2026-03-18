{{-- Top Bar --}}
<div class="bg-gray-100 border-b border-gray-200 py-1 hidden md:block">
    <div class="container mx-auto px-6 flex justify-between items-center text-[11px] text-gray-500 uppercase tracking-wider font-semibold">
        <div class="flex items-center space-x-4">
            <span class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                CS: +62 853-2130-0300
            </span>
            <span class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Jam Kerja: 08:00 - 17:00
            </span>
        </div>
        <div class="flex items-center space-x-4">
            <a href="#" class="hover:text-red-600 transition">FAQ</a>
            <a href="#" class="hover:text-red-600 transition">Order Tracking</a>
            <span class="border-l border-gray-300 h-3"></span>
            <span class="flex items-center text-gray-700">
                <span class="mr-1">🇮🇩</span> IND / RP
            </span>
        </div>
    </div>
</div>

{{-- Main Header --}}
<header class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between gap-8">
            
            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center shrink-0 space-x-3">
                <img src="{{ asset('images/logo-cv.png') }}" class="h-12 w-auto" alt="CV Anugrah Murni Sejati">
                <div class="hidden lg:block leading-tight">
                    <span class="text-xl font-black text-gray-800 tracking-tighter">ANUGRAH</span>
                    <p class="text-[10px] text-red-600 font-bold tracking-widest uppercase">Digital Printing</p>
                </div>
            </a>

            {{-- Search Bar --}}
            <div class="hidden md:flex flex-1 max-w-xl">
                <form action="{{ route('products.index') }}" method="GET" class="w-full relative group">
                    <input type="text" name="search" placeholder="Cari produk digital printing..." 
                           class="w-full pl-12 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-full text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100 focus:border-red-600 transition-all duration-300">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-red-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </form>
            </div>

            {{-- Actions --}}
            <div class="flex items-center space-x-6">
                {{-- Keranjang --}}
                <div class="relative group">
                    <a href="{{ Auth::check() ? route('cart.index') : route('login') }}" class="flex flex-col items-center text-gray-700 hover:text-red-600 transition-colors relative">
                        <div class="relative">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span class="absolute -top-1 -right-2 bg-red-600 text-white text-[10px] font-bold h-4 w-4 flex items-center justify-center rounded-full ring-2 ring-white">
                                @auth
                                    @php
                                        $cartCount = \App\Models\CartDetail::whereHas('cart', function($q) {
                                            $q->where('user_id', auth()->id());
                                        })->sum('quantity');
                                    @endphp
                                    {{ $cartCount }}
                                @else
                                    0
                                @endauth
                            </span>
                        </div>
                        <span class="text-[10px] font-bold mt-1 uppercase tracking-tight hidden sm:block">Keranjang</span>
                    </a>
                    
                    @auth
                    {{-- Cart Preview for Logged In User --}}
                    @php
                        $cartDetails = \App\Models\CartDetail::whereHas('cart', function($q) {
                            $q->where('user_id', auth()->id());
                        })->with('specification.product')->latest()->take(3)->get();
                    @endphp
                    <div class="absolute right-0 mt-2 w-80 bg-white border border-gray-100 shadow-2xl rounded-2xl py-6 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-[100] transform translate-y-2 group-hover:translate-y-0 overflow-hidden">
                        <div class="px-6 pb-4 border-b border-gray-50 flex justify-between items-center">
                            <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-400">Ringkasan Keranjang</h4>
                            <span class="text-[10px] font-black text-red-600 bg-red-50 px-2 py-0.5 rounded-full">{{ $cartCount }} Item</span>
                        </div>
                        <div class="max-h-64 overflow-y-auto custom-scrollbar">
                            @forelse($cartDetails as $detail)
                                <div class="px-6 py-4 flex gap-4 hover:bg-gray-50 transition-colors">
                                    <div class="w-12 h-12 bg-gray-100 rounded-xl flex-shrink-0 flex items-center justify-center text-lg">
                                        📦
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-black text-gray-800 truncate uppercase">{{ $detail->specification->product->name }}</p>
                                        <p class="text-[9px] font-bold text-gray-400 uppercase mt-0.5 truncate">{{ $detail->specification->material }} • {{ $detail->quantity }}x</p>
                                        <p class="text-[10px] font-black text-red-600 mt-1">Rp{{ number_format($detail->specification->harga * $detail->quantity) }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="px-6 py-10 text-center">
                                    <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest">Keranjang Kosong</p>
                                </div>
                            @endforelse
                        </div>
                        @if($cartCount > 0)
                            <div class="px-6 pt-4 border-t border-gray-50">
                                <a href="{{ route('cart.index') }}" class="block w-full py-3 bg-red-600 text-white text-center rounded-xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-red-700 transition-colors shadow-lg shadow-red-100">
                                    Lihat Semua & Checkout
                                </a>
                            </div>
                        @endif
                    </div>
                    @else
                    <div class="absolute right-0 mt-2 w-72 bg-[#1a1c23] border border-white/5 shadow-2xl rounded-[2rem] py-8 px-8 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-[100] transform translate-y-2 group-hover:translate-y-0 text-white">
                        <div class="text-center mb-6">
                            <div class="bg-red-600/10 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-red-600/20 shadow-lg shadow-red-900/20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <h5 class="text-lg font-black uppercase tracking-tighter">Keranjang Belanja</h5>
                            <p class="text-[10px] text-gray-400 mt-2 font-medium leading-relaxed uppercase tracking-wider">Silakan masuk atau daftar untuk mulai memesan cetakan Anda.</p>
                        </div>
                        <div class="grid grid-cols-1 gap-3">
                            <a href="{{ route('login') }}" class="w-full py-4 bg-red-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-red-700 transition-all text-center shadow-lg shadow-red-900/20 active:scale-95">
                                Masuk ke Akun
                            </a>
                            <div class="relative py-2">
                                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-white/10"></div></div>
                                <div class="relative flex justify-center text-[8px] uppercase tracking-widest font-black"><span class="bg-[#1a1c23] px-2 text-gray-500">Atau</span></div>
                            </div>
                            <a href="{{ route('register') }}" class="w-full py-4 border border-white/10 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-white/5 transition-all text-center active:scale-95">
                                Daftar Baru
                            </a>
                        </div>
                    </div>
                    @endauth
                </div>

                {{-- Account --}}
                <div class="h-10 border-l border-gray-200"></div>

                @auth
                    <div class="relative group">
                        <button class="flex items-center space-x-2 text-gray-700 hover:text-red-600 transition-colors">
                            <div class="w-9 h-9 bg-red-100 rounded-full flex items-center justify-center text-red-600 font-bold border-2 border-white shadow-sm ring-1 ring-gray-100 uppercase">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div class="hidden lg:block text-left leading-none">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Akun Saya</p>
                                <p class="text-sm font-bold text-gray-800 max-w-[100px] truncate">{{ explode(' ', auth()->user()->name)[0] }}</p>
                            </div>
                        </button>
                        
                        <div class="absolute right-0 mt-2 w-56 bg-white border border-gray-100 shadow-2xl rounded-2xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-[100] transform translate-y-2 group-hover:translate-y-0 overflow-hidden">
                            <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 mb-1">
                                <p class="text-[10px] font-bold text-gray-400 uppercase">Peran: {{ auth()->user()->role }}</p>
                            </div>
                            @php
                                $dashRoute = 'user.dashboard';
                                if(auth()->user()->role === 'admin') $dashRoute = 'admin.dashboard';
                                elseif(auth()->user()->role === 'owner') $dashRoute = 'owner.dashboard';
                            @endphp
                            <a href="{{ route($dashRoute) }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                Dashboard
                            </a>
                            <a href="{{ route('orders.index') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                Pesanan Saya
                            </a>
                            <a href="{{ url('/profil') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profil Kami
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="hidden sm:flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-700 hover:text-red-600 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="px-5 py-2 bg-red-600 text-white rounded-full text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all transform hover:scale-105 active:scale-95">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>

        {{-- Nav Links --}}
        <nav class="flex items-center space-x-8 font-bold text-xs uppercase tracking-widest mt-6 border-t border-gray-50 pt-4 overflow-x-auto no-scrollbar whitespace-nowrap">
            <a href="{{ url('/') }}" class="text-gray-800 hover:text-red-600 border-b-2 border-transparent hover:border-red-600 pb-1 transition-all">Beranda</a>
            <a href="{{ route('products.index') }}" class="text-gray-800 hover:text-red-600 border-b-2 border-transparent hover:border-red-600 pb-1 transition-all">Semua Produk</a>
            <a href="{{ url('/rekomendasi') }}" class="text-gray-800 hover:text-red-600 border-b-2 border-transparent hover:border-red-600 pb-1 transition-all">Rekomendasi Pintar</a>
            <a href="{{ url('/profil') }}" class="text-gray-800 hover:text-red-600 border-b-2 border-transparent hover:border-red-600 pb-1 transition-all">Profil</a>
            <a href="#" class="text-gray-800 hover:text-red-600 border-b-2 border-transparent hover:border-red-600 pb-1 transition-all">Kontak</a>
        </nav>
    </div>
</header>
