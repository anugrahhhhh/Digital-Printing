@extends('layouts.guest')

@section('content')
<div class="container mx-auto px-6 py-12">
    {{-- Welcome Header --}}
    <div class="bg-gradient-to-br from-gray-900 via-red-950 to-gray-900 rounded-[3rem] p-10 md:p-14 mb-12 shadow-2xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-96 h-96 bg-red-600 rounded-full blur-[120px] opacity-10 -mr-48 -mt-48"></div>
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div>
                    <span class="px-4 py-1.5 bg-red-600 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg shadow-red-900/50">User Dashboard</span>
                    <h1 class="text-4xl md:text-5xl font-black text-white tracking-tighter mt-6 uppercase">Selamat Datang, <br><span class="text-red-500">{{ explode(' ', auth()->user()->name)[0] }}!</span></h1>
                    <p class="text-gray-400 text-sm font-medium mt-4 max-w-md leading-relaxed uppercase tracking-wider">Kelola pesanan digital printing Anda dalam satu pusat kendali yang terintegrasi.</p>
                </div>
                <div class="flex gap-4">
                    <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-6 rounded-[2rem] text-center min-w-[120px]">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Order</p>
                        <p class="text-3xl font-black text-white">{{ $totalOrders }}</p>
                    </div>
                    <div class="bg-red-600 p-6 rounded-[2rem] text-center min-w-[120px] shadow-xl shadow-red-900/20">
                        <p class="text-[10px] font-black text-red-100 uppercase tracking-widest mb-1">Berhasil</p>
                        <p class="text-3xl font-black text-white">{{ $paidOrders }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        {{-- Quick Actions --}}
        <div class="lg:col-span-2 space-y-8">
            <div class="grid md:grid-cols-2 gap-6">
                {{-- Card Pesanan --}}
                <a href="{{ route('orders.index') }}" class="group bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl hover:border-red-100 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-red-50 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-150 duration-700"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center text-2xl mb-6 group-hover:bg-red-600 group-hover:text-white transition-all duration-500 shadow-sm">
                            📦
                        </div>
                        <h3 class="text-xl font-black text-gray-900 uppercase tracking-tighter mb-2">Daftar Pesanan</h3>
                        <p class="text-gray-500 text-xs font-medium leading-relaxed uppercase tracking-wider">Pantau status produksi dan riwayat transaksi Anda.</p>
                        <div class="mt-6 flex items-center gap-2 text-red-600 font-black text-[10px] uppercase tracking-widest">
                            Lihat Semua 
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </div>
                    </div>
                </a>

                {{-- Card Rekomendasi --}}
                <a href="{{ route('rekomendasi') }}" class="group bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-2xl hover:border-blue-100 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-150 duration-700"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center text-2xl mb-6 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500 shadow-sm">
                            🤖
                        </div>
                        <h3 class="text-xl font-black text-gray-900 uppercase tracking-tighter mb-2">Rekomendasi Pintar</h3>
                        <p class="text-gray-500 text-xs font-medium leading-relaxed uppercase tracking-wider">Gunakan sistem TOPSIS untuk memilih spek cetak terbaik.</p>
                        <div class="mt-6 flex items-center gap-2 text-blue-600 font-black text-[10px] uppercase tracking-widest">
                            Mulai Konsultasi 
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Recent Orders Table --}}
            <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-gray-50 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-black text-gray-900 uppercase tracking-tighter">Aktivitas Terakhir</h3>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">5 transaksi terbaru Anda</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-8 py-4 text-left text-[9px] font-black text-gray-400 uppercase tracking-widest">ID Pesanan</th>
                                <th class="px-8 py-4 text-left text-[9px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="px-8 py-4 text-right text-[9px] font-black text-gray-400 uppercase tracking-widest">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($latestOrders as $order)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-8 py-5">
                                    <p class="text-xs font-black text-gray-800 uppercase">#{{ $order->order_code }}</p>
                                    <p class="text-[8px] font-bold text-gray-400 mt-1 uppercase">{{ $order->created_at->diffForHumans() }}</p>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="px-3 py-1 {{ $order->status == 'paid' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }} rounded-full text-[8px] font-black uppercase tracking-widest">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right font-black text-gray-900 text-xs">
                                    Rp{{ number_format($order->total_price) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-8 py-10 text-center text-gray-400 text-[10px] font-bold uppercase tracking-widest">Belum ada aktivitas</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Sidebar Info --}}
        <div class="space-y-8">
            <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm">
                <h3 class="text-lg font-black text-gray-900 uppercase tracking-tighter mb-6">Informasi Akun</h3>
                <div class="space-y-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center text-red-600 font-black text-lg uppercase shadow-sm">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-xs font-black text-gray-800 uppercase tracking-tight">{{ auth()->user()->name }}</p>
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">{{ auth()->user()->role }}</p>
                        </div>
                    </div>
                    <div class="pt-6 border-t border-gray-50 space-y-4">
                        <div>
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Alamat Email</p>
                            <p class="text-xs font-black text-gray-700 truncate uppercase tracking-tighter">{{ auth()->user()->email }}</p>
                        </div>
                        <div>
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Terdaftar Sejak</p>
                            <p class="text-xs font-black text-gray-700 uppercase tracking-tighter">{{ auth()->user()->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ url('/profil') }}" class="block w-full py-4 bg-gray-50 text-gray-600 text-center rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all mt-4 border border-gray-100">
                        Profil Perusahaan
                    </a>
                </div>
            </div>

            {{-- Support Card --}}
            <div class="bg-red-600 p-8 rounded-[2.5rem] text-white shadow-xl shadow-red-200 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-5 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10">
                    <h3 class="text-lg font-black uppercase tracking-tighter mb-4">Butuh Bantuan Produksi?</h3>
                    <p class="text-red-100 text-[10px] font-medium leading-relaxed uppercase tracking-wider mb-6">Tim customer service kami siap membantu Anda setiap hari kerja.</p>
                    <a href="https://wa.me/6285321300300" class="block w-full py-4 bg-white text-red-600 text-center rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-yellow-400 hover:text-gray-900 transition-all">
                        Hubungi WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
