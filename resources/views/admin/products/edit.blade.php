@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <div class="flex items-center space-x-4">
        <a href="{{ route('admin.products.index') }}" class="p-3 bg-white border border-gray-100 rounded-xl text-gray-400 hover:text-red-600 transition-all shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight uppercase">Edit Produk</h1>
            <p class="text-sm text-gray-500 font-medium uppercase tracking-widest mt-1">Perbarui informasi produk: {{ $product->name }}</p>
        </div>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        @method('PUT')
        <div class="p-10 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nama Produk</label>
                    <input type="text" name="name" value="{{ $product->name }}" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-xs font-bold focus:ring-2 focus:ring-red-100 focus:border-red-600 outline-none transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Kategori</label>
                    <select name="category_id" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-xs font-bold focus:ring-2 focus:ring-red-100 focus:border-red-600 outline-none transition-all appearance-none cursor-pointer">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Deskripsi Produk</label>
                <textarea name="description" rows="4" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-xs font-bold focus:ring-2 focus:ring-red-100 focus:border-red-600 outline-none transition-all">{{ $product->description }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1 block mb-2">Foto Saat Ini</label>
                    <div class="w-full aspect-square bg-gray-100 rounded-2xl overflow-hidden border border-gray-100">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-3xl opacity-20">📦</div>
                        @endif
                    </div>
                </div>
                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Ganti Foto Baru</label>
                    <div class="relative group h-[calc(100%-1.5rem)]">
                        <input type="file" name="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="h-full px-6 flex flex-col items-center justify-center bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl text-center group-hover:border-red-600 transition-all">
                            <span class="text-2xl mb-2">🔄</span>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Klik untuk ganti gambar</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-8 bg-gray-50 border-t border-gray-100 flex justify-end items-center space-x-4">
            <a href="{{ route('admin.products.index') }}" class="text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-gray-800 transition-colors">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-10 py-4 rounded-xl text-[11px] font-black uppercase tracking-widest shadow-lg shadow-blue-100 hover:bg-blue-700 transition-all active:scale-95">
                Update Produk
            </button>
        </div>
    </form>
</div>
@endsection
