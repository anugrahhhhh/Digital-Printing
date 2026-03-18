@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight uppercase">Manajemen Produk</h1>
            <p class="text-sm text-gray-500 font-medium uppercase tracking-widest mt-1">Kelola daftar produk digital printing Anda</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-red-600 text-white px-6 py-3 rounded-xl text-[11px] font-black uppercase tracking-widest shadow-lg shadow-red-200 hover:bg-red-700 transition-all active:scale-95">
            + Tambah Produk Baru
        </a>
    </div>

    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex justify-between items-center bg-gray-50/30">
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <input type="text" placeholder="Cari produk..." class="pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-xs focus:ring-2 focus:ring-red-100 focus:border-red-600 outline-none transition-all w-64">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔍</span>
                </div>
                <select class="pl-4 pr-10 py-2.5 bg-white border border-gray-200 rounded-xl text-xs outline-none focus:ring-2 focus:ring-red-100 focus:border-red-600 transition-all appearance-none cursor-pointer">
                    <option value="">Semua Kategori</option>
                </select>
            </div>
        </div>

        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Produk</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Kategori</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Harga Dasar</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($products as $product)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-8 py-5">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gray-100 rounded-xl overflow-hidden shadow-inner border border-gray-50 flex-shrink-0">
                                <img src="{{ $product->image_url }}" class="w-full h-full object-cover">
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-black text-gray-800 uppercase tracking-tight truncate">{{ $product->name }}</p>
                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">ID: #PROD-{{ $product->id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-[9px] font-black uppercase tracking-widest">
                            {{ $product->category->name ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-xs font-black text-gray-800 uppercase">
                        @if($product->specifications->count() > 0)
                            Mulai Rp{{ number_format($product->specifications->min('harga')) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="p-2.5 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Edit">
                                ✏️
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all shadow-sm" title="Hapus">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                
                @if($products->isEmpty())
                <tr>
                    <td colspan="4" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <span class="text-4xl mb-4 opacity-20">📦</span>
                            <p class="text-[10px] font-black text-gray-300 uppercase tracking-[0.3em]">Belum Ada Data Produk</p>
                        </div>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
        
        <div class="p-8 bg-gray-50/30 border-t border-gray-50 flex justify-between items-center">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Menampilkan {{ $products->count() }} Produk</p>
            {{-- Pagination could go here --}}
        </div>
    </div>
</div>
@endsection
