@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gray-50 pt-20 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Progress Bar -->
        <div class="mb-12">
            <div class="flex items-center justify-center space-x-4">
                <div class="flex items-center text-blue-600">
                    <span class="w-8 h-8 flex items-center justify-center rounded-full bg-blue-100 border-2 border-blue-600 font-semibold text-sm">1</span>
                    <span class="ml-2 font-medium">Keranjang</span>
                </div>
                <div class="w-16 h-1 bg-blue-600 rounded"></div>
                <div class="flex items-center text-blue-600">
                    <span class="w-8 h-8 flex items-center justify-center rounded-full bg-blue-600 text-white font-semibold text-sm">2</span>
                    <span class="ml-2 font-semibold">Checkout</span>
                </div>
                <div class="w-16 h-1 bg-gray-200 rounded"></div>
                <div class="flex items-center text-gray-400">
                    <span class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 border-2 border-gray-200 font-semibold text-sm">3</span>
                    <span class="ml-2 font-medium">Pembayaran</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Order Summary & Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Items -->
                <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">
                    <div class="p-6 border-b border-gray-50 flex items-center justify-between bg-gradient-to-r from-blue-50 to-transparent">
                        <h2 class="text-xl font-bold text-gray-900">Ringkasan Pesanan</h2>
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full uppercase tracking-wider">
                            {{ $cartItems->count() }} Item
                        </span>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @foreach($cartItems as $item)
                        <div class="p-6 flex gap-6">
                            <div class="w-24 h-24 bg-gray-100 rounded-2xl flex-shrink-0 flex items-center justify-center overflow-hidden border border-gray-100">
                                @if($item->specification->product->image)
                                    <img src="{{ asset('storage/' . $item->specification->product->image) }}" alt="{{ $item->specification->product->name }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-print text-3xl text-gray-300"></i>
                                @endif
                            </div>
                            <div class="flex-grow">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold text-gray-900 text-lg leading-tight">{{ $item->specification->product->name }}</h3>
                                        <p class="text-sm text-gray-500 mt-1">Spesifikasi Pilihan:</p>
                                        <div class="flex flex-wrap gap-2 mt-2">
                                            <span class="px-2.5 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-lg uppercase tracking-tight">{{ $item->specification->material }}</span>
                                            <span class="px-2.5 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-lg uppercase tracking-tight">{{ $item->specification->size }}</span>
                                            
                                            @if($item->design_option === 'upload')
                                                <span class="px-2.5 py-1 bg-green-50 text-green-600 text-[10px] font-bold rounded-lg uppercase tracking-tight flex items-center gap-1">
                                                    📁 Desain Sendiri
                                                    @if($item->design_file)
                                                        <span class="text-[8px] opacity-70">(Terupload)</span>
                                                    @endif
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 bg-red-50 text-red-600 text-[10px] font-bold rounded-lg uppercase tracking-tight">🎨 Jasa Desain: {{ $item->design_difficulty }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-lg font-black text-blue-600">Rp {{ number_format(($item->specification->harga * $item->quantity) + $item->design_cost, 0, ',', '.') }}</p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            @if($item->design_cost > 0)
                                                ({{ $item->quantity }} x Rp {{ number_format($item->specification->harga, 0, ',', '.') }}) + Rp {{ number_format($item->design_cost, 0, ',', '.') }}
                                            @else
                                                {{ $item->quantity }} x Rp {{ number_format($item->specification->harga, 0, ',', '.') }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Shipping Information (Mockup for now) -->
                <div class="bg-white rounded-3xl shadow-sm p-8 border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Informasi Pengiriman</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Penerima</label>
                            <input type="text" value="{{ auth()->user()->name }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none bg-gray-50" readonly>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                            <input type="email" value="{{ auth()->user()->email }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none bg-gray-50" readonly>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Catatan Pesanan (Opsional)</label>
                            <textarea placeholder="Contoh: Tolong packing kayu atau gunakan bubble wrap tebal" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none h-32"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Final Summary & Action -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100 sticky top-24">
                    <h2 class="text-xl font-bold text-gray-900 mb-8 pb-4 border-b border-gray-50">Detail Pembayaran</h2>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal ({{ $cartItems->count() }} Item)</span>
                            <span class="font-bold">Rp {{ number_format($cartItems->sum(function($i){ return ($i->specification->harga * $i->quantity) + $i->design_cost; }), 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Biaya Layanan</span>
                            <span class="text-green-600 font-bold italic">Gratis</span>
                        </div>
                        <div class="pt-6 border-t border-gray-50 flex justify-between items-end">
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Total Tagihan</p>
                                <p class="text-3xl font-black text-blue-600 mt-1">Rp {{ number_format($cartItems->sum(function($i){ return ($i->specification->harga * $i->quantity) + $i->design_cost; }), 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-5 rounded-2xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-3">
                            <i class="fas fa-lock"></i>
                            <span>Konfirmasi & Bayar</span>
                        </button>
                    </form>

                    <p class="mt-6 text-center text-xs text-gray-400 leading-relaxed">
                        Dengan menekan tombol di atas, Anda menyetujui <a href="#" class="text-blue-500 hover:underline">Syarat & Ketentuan</a> serta <a href="#" class="text-blue-500 hover:underline">Kebijakan Privasi</a> kami.
                    </p>

                    <!-- Interactive Payment Selection -->
                    <div class="mt-8 pt-8 border-t border-gray-50">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest text-center mb-6">Pilih Metode Pembayaran</p>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer group">
                                <input type="radio" name="payment_method" value="bank_transfer" checked class="hidden peer">
                                <div class="p-4 bg-gray-50 border-2 border-transparent rounded-2xl peer-checked:border-blue-600 peer-checked:bg-blue-50 transition-all flex flex-col items-center gap-2 hover:bg-gray-100">
                                    <i class="fas fa-university text-gray-400 group-hover:text-blue-600 transition-colors"></i>
                                    <span class="text-[8px] font-black uppercase tracking-widest text-gray-500">Transfer</span>
                                </div>
                            </label>
                            <label class="cursor-pointer group">
                                <input type="radio" name="payment_method" value="gopay" class="hidden peer">
                                <div class="p-4 bg-gray-50 border-2 border-transparent rounded-2xl peer-checked:border-blue-600 peer-checked:bg-blue-50 transition-all flex flex-col items-center gap-2 hover:bg-gray-100">
                                    <i class="fas fa-wallet text-gray-400 group-hover:text-blue-600 transition-colors"></i>
                                    <span class="text-[8px] font-black uppercase tracking-widest text-gray-500">E-Wallet</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
