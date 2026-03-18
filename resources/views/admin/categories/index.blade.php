@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight uppercase">Manajemen Kategori</h1>
            <p class="text-sm text-gray-500 font-medium uppercase tracking-widest mt-1">Kelola struktur kategori produk Anda</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="bg-red-600 text-white px-6 py-3 rounded-xl text-[11px] font-black uppercase tracking-widest shadow-lg shadow-red-200 hover:bg-red-700 transition-all active:scale-95">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-500 text-white p-4 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-green-100">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Gambar</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Nama Kategori</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Parent</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Slug</th>
                    <th class="px-8 py-5 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($categories as $category)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-8 py-5">
                        <div class="w-14 h-14 bg-gray-100 rounded-xl overflow-hidden shadow-inner border border-gray-50">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <span class="text-xs font-black text-gray-800 uppercase tracking-tight">{{ $category->name }}</span>
                    </td>
                    <td class="px-8 py-5">
                        @if($category->parent)
                            <span class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-[9px] font-black uppercase tracking-widest">
                                {{ $category->parent->name }}
                            </span>
                        @else
                            <span class="px-3 py-1 bg-gray-100 text-gray-400 rounded-full text-[9px] font-black uppercase tracking-widest">
                                Root / Utama
                            </span>
                        @endif
                    </td>
                    <td class="px-8 py-5">
                        <code class="text-[10px] bg-gray-50 px-2 py-1 rounded text-gray-500 font-mono">{{ $category->slug }}</code>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="p-2.5 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                ✏️
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all shadow-sm">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-8 border-t border-gray-50">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
