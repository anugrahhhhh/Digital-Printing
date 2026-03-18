@extends('layouts.guest')

@section('content')
<div class="container mx-auto px-6 py-12">
    <nav class="flex mb-8 text-sm font-bold uppercase tracking-widest text-gray-400">
        <a href="{{ url('/') }}" class="hover:text-red-600 transition">Beranda</a>
        <span class="mx-3">/</span>
        <a href="{{ route('products.index') }}" class="hover:text-red-600 transition">Produk</a>
        <span class="mx-3">/</span>
        <span class="text-gray-800">{{ $product->name }}</span>
    </nav>

    <div class="grid lg:grid-cols-2 gap-16 mb-20">
        {{-- Product Visual --}}
        <div class="space-y-6">
            <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm overflow-hidden group">
                <img src="{{ $product->image_url }}" class="w-full h-auto object-cover rounded-3xl group-hover:scale-105 transition-transform duration-700" alt="{{ $product->name }}">
            </div>
            <div class="grid grid-cols-4 gap-4">
                @for ($i = 0; $i < 4; $i++)
                    <div class="aspect-square bg-gray-100 rounded-2xl border border-gray-200 opacity-50"></div>
                @endfor
            </div>
        </div>

        {{-- Product Info Column --}}
        <div>
            <div class="mb-10">
                <span class="text-red-600 font-black text-xs uppercase tracking-[0.3em]">{{ $product->category->name }}</span>
                <h1 class="text-4xl md:text-6xl font-black text-gray-800 tracking-tighter mt-4 uppercase leading-tight">
                    {{ $product->name }}
                </h1>
                <div class="flex items-center gap-4 mt-6">
                    <div class="flex text-yellow-400">
                        @for($i=0; $i<5; $i++)
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">(150+ Reviews)</span>
                </div>
                
                <p class="text-gray-500 text-lg mt-8 font-medium leading-relaxed">
                    {{ $product->description ?? 'Solusi cetak profesional dengan kualitas premium. Pilih spesifikasi terbaik Anda menggunakan asisten pintar kami.' }}
                </p>
            </div>

            {{-- TOPSIS Feature Card --}}
            <div class="bg-gradient-to-br from-[#1a1c23] to-[#0f1014] rounded-[2.5rem] p-10 text-white shadow-2xl relative overflow-hidden mb-10 border border-white/5">
                <div class="absolute top-0 right-0 w-64 h-64 bg-red-600 rounded-full blur-[100px] opacity-10 -mr-32 -mt-32"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-red-600 rounded-2xl flex items-center justify-center shadow-lg shadow-red-900/50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9l-.707.707M12 18v1m4.243-4.243l-.707.707M12 7a5 5 0 110 10 5 5 0 010-10z" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-black tracking-tighter uppercase">Rekomendasi Pintar (TOPSIS)</h2>
                    </div>

                    <p class="text-sm text-gray-400 mb-10 leading-relaxed font-medium">
                        Bingung memilih spesifikasi? Atur prioritas kebutuhan Anda, dan biarkan sistem kami menghitungkan pilihan terbaik secara matematis.
                    </p>

                    <button type="button" onclick="openTopsisModal()" class="w-full bg-red-600 hover:bg-red-700 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-red-900/20 transform active:scale-95 flex items-center justify-center gap-3 group">
                        <span>Hitung Rekomendasi</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- DESIGN OPTION MODAL --}}
    <div id="design-modal" class="fixed inset-0 z-[110] hidden overflow-y-auto">
        <div class="fixed inset-0 bg-[#0f1014]/90 backdrop-blur-md transition-opacity" onclick="closeDesignModal()"></div>
        <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
            <div class="relative w-full max-w-xl bg-white rounded-[3rem] shadow-[0_32px_64px_-15px_rgba(0,0,0,0.3)] overflow-hidden transform transition-all animate-modal-up">
                
                {{-- Decorative Background Element --}}
                <div class="absolute top-0 right-0 w-40 h-40 bg-red-50 rounded-full blur-[60px] -mr-20 -mt-20 opacity-50"></div>

                <div class="relative p-8 sm:p-12">
                    {{-- Modal Header --}}
                    <div class="flex justify-between items-start mb-10">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="w-8 h-1 bg-red-600 rounded-full"></span>
                                <span class="text-red-600 font-black text-[10px] uppercase tracking-[0.4em]">Final Step</span>
                            </div>
                            <h3 class="text-3xl sm:text-4xl font-black text-gray-900 uppercase tracking-tighter leading-tight">Opsi <span class="text-red-600">Desain</span></h3>
                            <p class="text-gray-400 text-xs font-medium mt-2">Pilih bagaimana Anda ingin menyiapkan desain cetak Anda.</p>
                        </div>
                        <button onclick="closeDesignModal()" class="w-10 h-10 flex items-center justify-center rounded-2xl bg-gray-50 text-gray-400 hover:bg-red-50 hover:text-red-600 transition-all group">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transform group-hover:rotate-90 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('cart.store') }}" method="POST" id="design-form" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="specification_id" id="modal-spec-id">
                        <input type="hidden" name="quantity" value="1">
                        
                        <div class="space-y-4 mb-10">
                            {{-- Option 1: Upload Card --}}
                            <div class="relative group">
                                <input type="radio" name="design_option" id="opt-upload" value="upload" checked class="peer sr-only" onchange="toggleDesignOptions('upload')">
                                <label for="opt-upload" class="flex flex-col p-6 rounded-[2rem] border-2 border-gray-100 cursor-pointer transition-all duration-300 peer-checked:border-red-600 peer-checked:bg-red-50/30 hover:bg-gray-50 relative overflow-hidden">
                                    <div class="flex items-center relative z-10">
                                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center mr-6 shadow-sm border border-gray-100 group-hover:scale-110 transition-transform duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-gray-400 peer-checked:text-red-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <span class="block text-[10px] font-black text-red-600 uppercase tracking-widest mb-1">Cepat & Gratis</span>
                                            <span class="block text-base font-black text-gray-900 uppercase tracking-tight">Upload Desain Sendiri</span>
                                        </div>
                                        <div class="w-6 h-6 rounded-full border-2 border-gray-200 flex items-center justify-center peer-checked:bg-red-600 peer-checked:border-red-600 transition-all">
                                            <div class="w-2 h-2 bg-white rounded-full"></div>
                                        </div>
                                    </div>

                                    {{-- Sub-Options: Upload Field --}}
                                    <div id="upload-field" class="mt-6 pt-6 border-t border-gray-100 animate-fade-in relative z-10">
                                        <div class="relative group/upload">
                                            <input type="file" name="design_file" id="design_file" class="hidden" onchange="updateFileName(this)">
                                            <div onclick="document.getElementById('design_file').click()" class="w-full flex flex-col items-center justify-center p-8 bg-white border-2 border-dashed border-gray-200 rounded-3xl transition-all hover:border-red-400 hover:bg-red-50/50 cursor-pointer">
                                                <div class="w-12 h-12 bg-red-50 rounded-full flex items-center justify-center mb-4 text-red-600 group-hover/upload:bounce transition-all">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                    </svg>
                                                </div>
                                                <span id="file-name" class="text-[10px] font-black text-gray-400 uppercase tracking-widest text-center leading-relaxed">
                                                    Drag & drop file di sini atau <br>
                                                    <span class="text-red-600">klik untuk browsing</span>
                                                </span>
                                                <p class="text-[8px] text-gray-300 font-bold uppercase mt-2">PDF, JPG, PNG (Max. 50MB)</p>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>

                            {{-- Option 2: Design Service Card --}}
                            <div class="relative group">
                                <input type="radio" name="design_option" id="opt-service" value="tim_kami" class="peer sr-only" onchange="toggleDesignOptions('tim_kami')">
                                <label for="opt-service" class="flex flex-col p-6 rounded-[2rem] border-2 border-gray-100 cursor-pointer transition-all duration-300 peer-checked:border-red-600 peer-checked:bg-red-50/30 hover:bg-gray-50 relative overflow-hidden">
                                    <div class="flex items-center relative z-10">
                                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center mr-6 shadow-sm border border-gray-100 group-hover:scale-110 transition-transform duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-gray-400 peer-checked:text-red-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <span class="block text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1">Hasil Profesional</span>
                                            <span class="block text-base font-black text-gray-900 uppercase tracking-tight">Minta Didesainkan</span>
                                        </div>
                                        <div class="w-6 h-6 rounded-full border-2 border-gray-200 flex items-center justify-center peer-checked:bg-red-600 peer-checked:border-red-600 transition-all">
                                            <div class="w-2 h-2 bg-white rounded-full"></div>
                                        </div>
                                    </div>

                                    {{-- Sub-Options: Difficulty Options --}}
                                    <div id="difficulty-options" class="hidden mt-6 pt-6 border-t border-gray-100 animate-fade-in relative z-10">
                                        <div class="grid grid-cols-1 gap-3">
                                            @foreach(['Simpel' => ['Rp10.000', 'Revisi Ringan / Pengetikan'], 'Sedang' => ['Rp25.000', 'Desain Baru (Standar)'], 'Kompleks' => ['Rp50.000', 'Custom Illustration / Logo']] as $diff => $info)
                                            <label class="flex items-center justify-between p-4 bg-white border border-gray-100 rounded-2xl cursor-pointer hover:border-red-200 hover:shadow-sm transition-all group/item">
                                                <div class="flex items-center gap-4">
                                                    <input type="radio" name="design_difficulty" value="{{ $diff }}" class="w-4 h-4 text-red-600 border-gray-300 focus:ring-red-500" {{ $diff == 'Simpel' ? 'checked' : '' }}>
                                                    <div>
                                                        <p class="text-[10px] font-black text-gray-900 uppercase tracking-tight">{{ $diff }}</p>
                                                        <p class="text-[8px] text-gray-400 font-bold uppercase">{{ $info[1] }}</p>
                                                    </div>
                                                </div>
                                                <span class="text-xs font-black text-red-600 bg-red-50 px-3 py-1 rounded-lg">{{ $info[0] }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-6 rounded-[2rem] font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-red-200 transform active:scale-95 flex items-center justify-center gap-4 group">
                            <span>Tambahkan ke Keranjang</span>
                            <div class="w-8 h-8 bg-red-500 rounded-xl flex items-center justify-center group-hover:bg-red-400 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes modal-up {
            from { opacity: 0; transform: translateY(20px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-modal-up { animation: modal-up 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
        .group-hover\/upload\:bounce:hover svg { animation: bounce 0.6s infinite; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 20px; }
    </style>

    {{-- TOPSIS MODAL --}}
    <div id="topsis-modal" class="fixed inset-0 z-[100] hidden overflow-y-auto">
        <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" onclick="closeTopsisModal()"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-2xl bg-[#1a1c23] rounded-[3rem] shadow-2xl border border-white/10 overflow-hidden transform transition-all">
                {{-- Modal Header --}}
                <div class="px-10 pt-10 pb-6 border-b border-white/5 relative">
                    <button onclick="closeTopsisModal()" class="absolute top-8 right-8 text-gray-400 hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <h3 class="text-2xl font-black text-white uppercase tracking-tighter">Konfigurasi Prioritas</h3>
                    <p class="text-sm text-gray-400 mt-2">Geser slider untuk menentukan seberapa penting kriteria tersebut bagi Anda.</p>
                </div>

                {{-- Modal Body --}}
                <div class="p-10">
                    <form id="topsis-form" class="space-y-8">
                        @csrf
                        @php
                            $icons = [
                                'Harga' => '💰',
                                'Kualitas Warna' => '🎨',
                                'Daya Tahan' => '🛡️',
                                'Tekstur Bahan' => '🧵',
                                'Ukuran Cetak' => '📐'
                            ];
                            $desc = [
                                'Harga' => 'Prioritas biaya.',
                                'Kualitas Warna' => 'Ketajaman warna.',
                                'Daya Tahan' => 'Tahan cuaca.',
                                'Tekstur Bahan' => 'Kualitas fisik.',
                                'Ukuran Cetak' => 'Fleksibilitas size.'
                            ];
                        @endphp
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach ($criterias as $criteria)
                                <div class="bg-white/5 p-5 rounded-2xl border border-white/5 hover:border-red-500/30 transition-all">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="flex items-center gap-3">
                                            <span class="text-xl">{{ $icons[$criteria->name] ?? '📊' }}</span>
                                            <div class="flex flex-col">
                                                <label class="text-[10px] font-black uppercase tracking-widest text-white leading-none">{{ $criteria->name }}</label>
                                                <span class="text-[8px] text-gray-500 font-bold uppercase mt-1">{{ $desc[$criteria->name] ?? 'Kriteria TOPSIS' }}</span>
                                            </div>
                                        </div>
                                        <span class="text-xs font-black text-red-500 bg-red-500/10 px-2 py-1 rounded-lg" id="val-{{ $criteria->id }}">3</span>
                                    </div>
                                    <input type="range" name="weights[{{ $criteria->id }}]" 
                                           min="1" max="5" step="1" value="3"
                                           class="w-full h-1.5 bg-gray-700 rounded-lg appearance-none cursor-pointer accent-red-600"
                                           oninput="document.getElementById('val-{{ $criteria->id }}').innerText = this.value">
                                </div>
                            @endforeach
                        </div>

                        <button type="button" onclick="calculateTopsis()" id="btn-calculate" class="w-full bg-white text-gray-900 py-6 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl hover:bg-red-600 hover:text-white transform active:scale-95 flex items-center justify-center gap-3">
                            <span id="btn-text">Proses Analisis Matematis</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Results Section --}}
    <section class="mb-20 scroll-mt-32" id="spec-section">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16">
            <div>
                <span class="text-red-600 font-black text-xs uppercase tracking-[0.3em]">Opsi Spesifikasi</span>
                <h2 class="text-4xl font-black text-gray-800 tracking-tighter mt-2 uppercase">Daftar <span class="text-red-600">Pilihan</span></h2>
            </div>
            <div id="results-meta" class="hidden">
                <span class="px-4 py-2 bg-green-100 text-green-700 text-[10px] font-black rounded-full uppercase tracking-widest">
                    ✨ Hasil Rekomendasi Pintar Diaktifkan
                </span>
            </div>
        </div>

        <div id="spec-list" class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach ($product->specifications as $spec)
                <div class="spec-card relative bg-white rounded-[2.5rem] border border-gray-100 shadow-sm p-10 transition-all duration-500 hover:shadow-2xl group flex flex-col h-full overflow-hidden" data-id="{{ $spec->id }}">
                    <div class="flex justify-between items-start mb-10">
                        <div>
                            <h3 class="font-black text-2xl text-gray-800 group-hover:text-red-600 transition-colors uppercase tracking-tight">{{ $spec->material }}</h3>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">{{ $spec->size }} • {{ $spec->finishing }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[8px] font-black text-gray-400 uppercase tracking-widest mb-1">Harga Cetak</p>
                            <p class="text-3xl font-black text-red-600 tracking-tighter leading-none">Rp{{ number_format($spec->harga) }}</p>
                        </div>
                    </div>

                    <div class="space-y-4 mb-10 flex-1">
                        <div class="flex items-center justify-between text-[9px] font-black uppercase tracking-widest">
                            <span class="text-gray-400">🎨 Kualitas Warna</span>
                            <div class="flex gap-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <div class="w-3.5 h-1 rounded-full {{ $i <= $spec->kualitas_warna ? 'bg-yellow-400' : 'bg-gray-100' }}"></div>
                                @endfor
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-[9px] font-black uppercase tracking-widest">
                            <span class="text-gray-400">🛡️ Daya Tahan</span>
                            <div class="flex gap-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <div class="w-3.5 h-1 rounded-full {{ $i <= $spec->daya_tahan ? 'bg-red-500' : 'bg-gray-100' }}"></div>
                                @endfor
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-[9px] font-black uppercase tracking-widest">
                            <span class="text-gray-400">🧵 Tekstur Bahan</span>
                            <div class="flex gap-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <div class="w-3.5 h-1 rounded-full {{ $i <= $spec->tekstur_bahan ? 'bg-blue-600' : 'bg-gray-100' }}"></div>
                                @endfor
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-[9px] font-black uppercase tracking-widest">
                            <span class="text-gray-400">📐 Ukuran Cetak</span>
                            <div class="flex gap-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <div class="w-3.5 h-1 rounded-full {{ $i <= $spec->ukuran_cetak ? 'bg-green-600' : 'bg-gray-100' }}"></div>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <form action="#" method="POST" class="mt-auto spec-form">
                        @csrf
                        <input type="hidden" name="specification_id" value="{{ $spec->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="button" onclick="openDesignModal('{{ $spec->id }}', '{{ $spec->material }}', '{{ $spec->harga }}')" class="w-full py-5 rounded-[1.5rem] font-black text-xs uppercase tracking-widest bg-gray-50 text-gray-800 hover:bg-red-600 hover:text-white hover:shadow-xl hover:shadow-red-200 transition-all transform active:scale-95 flex items-center justify-center gap-2">
                            <span>Pilih Spesifikasi</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>
</div>

<script>
function openTopsisModal() {
    const modal = document.getElementById('topsis-modal');
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeTopsisModal() {
    const modal = document.getElementById('topsis-modal');
    modal.classList.add('hidden');
    document.body.style.overflow = '';
}

function openDesignModal(specId, material, price) {
    document.getElementById('modal-spec-id').value = specId;
    const modal = document.getElementById('design-modal');
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeDesignModal() {
    const modal = document.getElementById('design-modal');
    modal.classList.add('hidden');
    document.body.style.overflow = '';
}

function toggleDesignOptions(option) {
    const uploadField = document.getElementById('upload-field');
    const difficultyOptions = document.getElementById('difficulty-options');
    
    if (option === 'upload') {
        uploadField.classList.remove('hidden');
        difficultyOptions.classList.add('hidden');
    } else {
        uploadField.classList.add('hidden');
        difficultyOptions.classList.remove('hidden');
    }
}

function updateFileName(input) {
    const fileNameSpan = document.getElementById('file-name');
    if (input.files && input.files[0]) {
        fileNameSpan.innerText = input.files[0].name;
        fileNameSpan.classList.remove('text-gray-500');
        fileNameSpan.classList.add('text-red-600');
    } else {
        fileNameSpan.innerText = 'Klik untuk pilih file (PDF, JPG, PNG)';
        fileNameSpan.classList.add('text-gray-500');
        fileNameSpan.classList.remove('text-red-600');
    }
}

async function calculateTopsis() {
    const form = document.getElementById('topsis-form');
    const btn = document.getElementById('btn-calculate');
    const btnText = document.getElementById('btn-text');
    const specList = document.getElementById('spec-list');
    const resultsMeta = document.getElementById('results-meta');
    
    // UI Loading state
    btn.disabled = true;
    btn.classList.add('opacity-50', 'cursor-not-allowed');
    btnText.innerText = 'Menghitung...';

    const formData = new FormData(form);
    
    // Collect weights manually into an object for JSON transmission
    const weights = {};
    form.querySelectorAll('input[name^="weights"]').forEach(input => {
        const idMatch = input.name.match(/\[(\d+)\]/);
        if (idMatch) {
            weights[idMatch[1]] = input.value;
        }
    });

    if (Object.keys(weights).length === 0) {
        alert('Data kriteria tidak tersedia.');
        return;
    }

    try {
        const response = await fetch("{{ route('topsis.calculate', $product->id) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                weights: weights
            })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Server returned ' + response.status);
        }

        if (data.success) {
            closeTopsisModal();
            resultsMeta.classList.remove('hidden');
            
            // Re-order and update cards
            const currentCards = Array.from(document.querySelectorAll('.spec-card'));
            specList.innerHTML = ''; // Clear for re-animation

            data.results.forEach((res, index) => {
                const specId = res.specification_id;
                const pref = (res.preference_value * 100).toFixed(1);
                const isBest = index === 0;

                // Find existing card or recreate (better to clone for speed)
                const originalCard = currentCards.find(c => c.dataset.id == specId);
                if (originalCard) {
                    const newCard = originalCard.cloneNode(true);
                    
                    // Remove old best badge if exists
                    const oldBadge = newCard.querySelector('.best-badge');
                    if (oldBadge) oldBadge.remove();
                    
                    // Reset classes
                    newCard.className = 'spec-card relative bg-white rounded-[2.5rem] border p-10 transition-all duration-700 hover:shadow-2xl group flex flex-col h-full overflow-hidden opacity-0 transform translate-y-8';
                    
                    if (isBest) {
                        newCard.classList.add('border-red-600', 'shadow-2xl', 'shadow-red-100', 'ring-8', 'ring-red-50');
                        
                        const badge = document.createElement('div');
                        badge.className = 'best-badge absolute -top-4 left-1/2 -translate-x-1/2 bg-red-600 text-white text-[10px] font-black px-8 py-2.5 rounded-full uppercase tracking-[0.2em] shadow-xl z-20';
                        badge.innerHTML = '⭐ Rekomendasi Terbaik';
                        newCard.prepend(badge);

                        // Change button style for best
                        const btnSubmit = newCard.querySelector('button[type="submit"]');
                        btnSubmit.className = 'w-full py-5 rounded-[1.5rem] font-black text-xs uppercase tracking-widest bg-red-600 text-white hover:bg-red-700 shadow-xl shadow-red-200 transition-all transform active:scale-95 flex items-center justify-center gap-2';
                    } else {
                        newCard.classList.add('border-gray-100', 'shadow-sm');
                    }

                    // Add score display
                    let scoreDiv = newCard.querySelector('.score-display');
                    if (!scoreDiv) {
                        scoreDiv = document.createElement('div');
                        scoreDiv.className = 'score-display mb-8 bg-gray-50 rounded-2xl p-5 border border-gray-100';
                        const bars = newCard.querySelector('.space-y-6');
                        bars.after(scoreDiv);
                    }
                    
                    scoreDiv.innerHTML = `
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Skor Kecocokan</span>
                            <span class="text-xs font-black text-red-600">\${pref}%</span>
                        </div>
                        <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full bg-red-600 transition-all duration-1000 ease-out" style="width: 0%"></div>
                        </div>
                    `;

                    specList.appendChild(newCard);
                    
                    // Trigger animation
                    setTimeout(() => {
                        newCard.classList.remove('opacity-0', 'translate-y-8');
                        newCard.querySelector('.h-full.bg-red-600').style.width = `\${pref}%`;
                    }, index * 100);
                }
            });

            // Scroll to results
            document.getElementById('spec-section').scrollIntoView({ behavior: 'smooth' });
        }
    } catch (error) {
        console.error(error);
        alert('Gagal: ' + error.message);
    } finally {
        btn.disabled = false;
        btn.classList.remove('opacity-50', 'cursor-not-allowed');
        btnText.innerText = 'Hitung Rekomendasi';
    }
}
</script>
@endsection
