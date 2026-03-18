@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    {{-- Header Section --}}
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight uppercase">Dashboard Utama</h1>
            <p class="text-sm text-gray-500 font-medium uppercase tracking-widest mt-1">Ringkasan operasional harian Anda</p>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-2xl group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <span class="text-[10px] font-black text-blue-600 bg-blue-50 px-2 py-1 rounded-full uppercase tracking-widest">Users</span>
            </div>
            <p class="text-3xl font-black text-gray-800">{{ number_format($stats['total_users']) }}</p>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1">Total Pelanggan</p>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-red-50 text-red-600 rounded-2xl group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V4" />
                    </svg>
                </div>
                <span class="text-[10px] font-black text-red-600 bg-red-50 px-2 py-1 rounded-full uppercase tracking-widest">Products</span>
            </div>
            <p class="text-3xl font-black text-gray-800">{{ number_format($stats['total_products']) }}</p>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1">Total Produk</p>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-orange-50 text-orange-600 rounded-2xl group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <span class="text-[10px] font-black text-orange-600 bg-orange-50 px-2 py-1 rounded-full uppercase tracking-widest">Categories</span>
            </div>
            <p class="text-3xl font-black text-gray-800">{{ number_format($stats['total_categories']) }}</p>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1">Total Kategori</p>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-green-50 text-green-600 rounded-2xl group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <span class="text-[10px] font-black text-green-600 bg-green-50 px-2 py-1 rounded-full uppercase tracking-widest">Orders</span>
            </div>
            <p class="text-3xl font-black text-gray-800">{{ number_format($stats['total_transactions']) }}</p>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1">Total Transaksi</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8">
        {{-- Recent Transactions --}}
        <div class="space-y-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em]">Transaksi Terbaru</h3>
                <a href="#" class="text-[10px] font-black text-red-600 uppercase tracking-widest hover:underline">Lihat Semua Data</a>
            </div>
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 text-left">
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Order ID</th>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Pelanggan</th>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Total</th>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($stats['recent_transactions'] as $tx)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-xs font-black text-gray-800 uppercase tracking-tighter">#{{ $tx->order_code }}</td>
                            <td class="px-6 py-4">
                                <p class="text-xs font-black text-gray-800 uppercase">{{ $tx->user->name }}</p>
                                <p class="text-[9px] text-gray-400 uppercase">{{ $tx->created_at->format('d M Y') }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs font-black text-red-600">Rp{{ number_format($tx->total_price) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest {{ $tx->status === 'paid' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' }}">
                                    {{ $tx->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
