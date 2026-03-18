@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
        <div>
            <span class="text-red-600 font-black text-xs uppercase tracking-[0.3em]">Checkout Process</span>
            <h1 class="text-4xl md:text-6xl font-black text-gray-800 tracking-tighter mt-2 uppercase">Keranjang <span class="text-red-600">Belanja</span></h1>
        </div>
        <div class="flex items-center gap-4 text-xs font-bold uppercase tracking-widest text-gray-400">
            <span class="text-red-600">01. Cart</span>
            <span class="w-8 h-px bg-gray-200"></span>
            <span>02. Checkout</span>
            <span class="w-8 h-px bg-gray-200"></span>
            <span>03. Payment</span>
        </div>
    </div>

    @if($cart && $cart->details->count() > 0)
        <div class="grid lg:grid-cols-3 gap-12 items-start">
            {{-- List Item --}}
            <div class="lg:col-span-2 space-y-6">
                @foreach($cart->details as $detail)
                    @php $spec = $detail->specification; @endphp
                    <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 group relative overflow-hidden">
                        <div class="flex flex-col sm:flex-row items-center gap-8">
                            {{-- Product Image --}}
                            <div class="w-32 h-32 bg-gray-50 rounded-3xl flex items-center justify-center shrink-0 border border-gray-100 overflow-hidden">
                                @if($spec->product->image)
                                    <img src="{{ asset('storage/' . $spec->product->image) }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-4xl">🖨️</span>
                                @endif
                            </div>

                            {{-- Product Info --}}
                            <div class="flex-1 text-center sm:text-left">
                                <span class="text-[10px] font-black text-red-600 uppercase tracking-widest mb-1 block">{{ $spec->product->category->name }}</span>
                                <h3 class="text-xl font-black text-gray-800 uppercase tracking-tight group-hover:text-red-600 transition-colors">{{ $spec->product->name }}</h3>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">
                                    {{ $spec->material }} • {{ $spec->size }} • {{ $spec->finishing }}
                                </p>

                                <div class="mt-4 flex flex-wrap gap-2">
                                    @if($detail->design_option === 'upload')
                                        <span class="px-3 py-1 bg-green-50 text-green-600 text-[8px] font-black rounded-full uppercase tracking-widest flex items-center gap-2">
                                            📁 Desain Sendiri
                                            @if($detail->design_file)
                                                <a href="{{ asset('storage/' . $detail->design_file) }}" target="_blank" class="underline hover:text-green-800"> Lihat File</a>
                                            @endif
                                        </span>
                                    @else
                                        <span class="px-3 py-1 bg-red-50 text-red-600 text-[8px] font-black rounded-full uppercase tracking-widest">
                                            🎨 Tim Kami: {{ $detail->design_difficulty }} (+Rp{{ number_format($detail->design_cost) }})
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="mt-6 flex flex-wrap items-center justify-center sm:justify-start gap-6">
                                    <div class="flex items-center bg-gray-50 rounded-xl p-1 border border-gray-100">
                                        <form action="{{ route('cart.update', $detail->id) }}" method="POST" class="flex items-center">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" name="quantity" value="{{ $detail->quantity - 1 }}" 
                                                    class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-red-600 transition-colors {{ $detail->quantity <= 1 ? 'pointer-events-none opacity-20' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4" />
                                                </svg>
                                            </button>
                                            <span class="w-12 text-center text-sm font-black text-gray-800">{{ $detail->quantity }}</span>
                                            <button type="submit" name="quantity" value="{{ $detail->quantity + 1 }}" 
                                                    class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-red-600 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="text-left">
                                        <p class="text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Subtotal</p>
                                        <p class="text-lg font-black text-red-600 tracking-tighter">Rp{{ number_format(($spec->harga * $detail->quantity) + $detail->design_cost) }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <form action="{{ route('cart.destroy', $detail->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-12 h-12 rounded-2xl bg-gray-50 text-gray-400 hover:bg-red-50 hover:text-red-600 transition-all flex items-center justify-center border border-gray-100 group-hover:border-red-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Summary --}}
            <div class="lg:col-span-1">
                <div class="bg-gray-900 rounded-[3rem] p-10 text-white shadow-2xl shadow-gray-200 sticky top-32">
                    <h3 class="text-xl font-black uppercase tracking-tighter mb-8 border-b border-white/10 pb-6">Ringkasan Belanja</h3>
                    
                    <div class="space-y-4 mb-10">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400 font-bold uppercase tracking-widest text-[10px]">Total Item</span>
                            <span class="font-black">{{ $cart->details->sum('quantity') }} Unit</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400 font-bold uppercase tracking-widest text-[10px]">Total Harga</span>
                            <span class="font-black">Rp{{ number_format($cart->details->sum(fn($d) => ($d->specification->harga * $d->quantity) + $d->design_cost)) }}</span>
                        </div>
                        <div class="pt-4 border-t border-white/10 flex justify-between items-center">
                            <span class="text-yellow-400 font-black uppercase tracking-widest text-xs">Total Bayar</span>
                            <span class="text-3xl font-black tracking-tighter text-white">Rp{{ number_format($cart->details->sum(fn($d) => ($d->specification->harga * $d->quantity) + $d->design_cost)) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" class="w-full bg-red-600 hover:bg-red-700 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-red-900/40 transform active:scale-95 flex items-center justify-center gap-3">
                        Lanjut ke Checkout
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                    
                    <p class="text-[9px] text-gray-500 font-bold text-center mt-6 uppercase tracking-[0.2em] leading-relaxed">
                        Pajak & Biaya Pengiriman akan <br> dihitung pada halaman checkout
                    </p>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-[4rem] p-24 text-center border border-gray-100 shadow-sm">
            <div class="w-32 h-32 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-10">
                <span class="text-6xl">🛒</span>
            </div>
            <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tighter mb-4">Keranjang Kosong</h2>
            <p class="text-gray-400 font-medium mb-12 max-w-sm mx-auto">Sepertinya Anda belum menambahkan produk apapun ke keranjang belanja Anda.</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-4 bg-red-600 text-white px-12 py-5 rounded-full font-black text-xs uppercase tracking-[0.2em] hover:bg-red-700 transition-all shadow-xl shadow-red-100 transform active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Mulai Belanja
            </a>
        </div>
    @endif
</div>
@endsection
