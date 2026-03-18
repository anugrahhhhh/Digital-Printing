@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight uppercase">Data Transaksi</h1>
            <p class="text-sm text-gray-500 font-medium uppercase tracking-widest mt-1">Pantau semua pesanan masuk secara real-time</p>
        </div>
        <div class="flex space-x-2">
            <button class="bg-white border border-gray-200 text-gray-700 px-4 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-gray-50 transition-all shadow-sm">
                Filter Status
            </button>
            <button class="bg-gray-900 text-white px-4 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-gray-200 hover:scale-105 transition-all">
                Export Data
            </button>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Order ID</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Pelanggan</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Tanggal</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Bayar</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                    <th class="px-8 py-5 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($orders as $order)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-8 py-5">
                        <span class="text-xs font-black text-gray-800 uppercase tracking-tighter">#{{ $order->order_code }}</span>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-[10px] font-black text-gray-500 border border-gray-200 uppercase">
                                {{ substr($order->user->name, 0, 1) }}
                            </div>
                            <span class="text-xs font-black text-gray-800 uppercase tracking-tight">{{ $order->user->name }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </td>
                    <td class="px-8 py-5 text-xs font-black text-red-600 uppercase">
                        Rp{{ number_format($order->total_price) }}
                    </td>
                    <td class="px-8 py-5">
                        <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest {{ $order->status === 'paid' ? 'bg-green-100 text-green-600' : ($order->status === 'pending' ? 'bg-orange-100 text-orange-600' : 'bg-red-100 text-red-600') }}">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-center">
                        <a href="{{ route('orders.show', $order->id) }}" class="inline-block p-2 bg-gray-50 text-gray-400 hover:text-gray-900 rounded-lg transition-all shadow-sm">
                            👁️
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-8 border-t border-gray-50">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
