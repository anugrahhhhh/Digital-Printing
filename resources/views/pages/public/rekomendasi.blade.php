@extends('layouts.guest')

@section('content')
<div class="container mx-auto px-6 py-12">
    {{-- Header Section --}}
    <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="text-red-600 font-black text-xs uppercase tracking-[0.3em]">Smart Consultation</span>
        <h1 class="text-4xl md:text-6xl font-black text-gray-800 tracking-tighter mt-4 uppercase leading-tight">
            Rekomendasi <span class="text-red-600">Pintar</span>
        </h1>
        <p class="text-gray-500 text-lg mt-6 font-medium leading-relaxed">
            Gunakan teknologi perhitungan matematis TOPSIS untuk menemukan spesifikasi produk yang paling optimal sesuai dengan budget dan kebutuhan kualitas Anda.
        </p>
    </div>

    <div class="grid lg:grid-cols-3 gap-12 items-start">
        {{-- Selection Form --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-[3rem] border border-gray-100 shadow-2xl p-10 sticky top-32">
                <div class="flex items-center gap-4 mb-10">
                    <div class="w-12 h-12 bg-red-600 text-white rounded-2xl flex items-center justify-center font-black shadow-lg shadow-red-200">
                        1
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 uppercase tracking-tighter">Atur Preferensi</h3>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Langkah Pertama</p>
                    </div>
                </div>

                <form id="topsis-form" class="space-y-8">
                    @csrf
                    
                    {{-- Category Selection --}}
                    <div class="space-y-4">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Kategori Utama</label>
                            <select id="parent_category" onchange="loadSubCategories(this.value)" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm font-black text-gray-700 outline-none focus:ring-4 focus:ring-red-50 focus:border-red-600 transition-all cursor-pointer">
                                <option value="">-- Pilih Kategori Utama --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="sub_category_wrapper" class="space-y-2 hidden">
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Sub Kategori</label>
                            <select id="sub_category" onchange="onSubCategoryChange(this.value)" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm font-black text-gray-700 outline-none focus:ring-4 focus:ring-red-50 focus:border-red-600 transition-all cursor-pointer">
                                <option value="">-- Pilih Sub Kategori --</option>
                            </select>
                        </div>
                    </div>

                    {{-- Criteria Selection --}}
                    <div class="space-y-6 pt-6 border-t border-gray-50">
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] ml-1">Kriteria Pemilihan</label>
                        </div>
                        
                        @php
                            $icons = [
                                'Harga' => '💰',
                                'Kualitas Warna' => '🎨',
                                'Daya Tahan' => '🛡️',
                                'Tekstur Bahan' => '🧵',
                                'Ukuran Cetak' => '📐'
                            ];
                            $desc = [
                                'Harga' => 'Tentukan budget yang Anda inginkan:',
                                'Kualitas Warna' => 'Seberapa tajam warna yang diinginkan?',
                                'Daya Tahan' => 'Berapa lama produk akan digunakan?',
                                'Tekstur Bahan' => 'Kualitas fisik bahan yang diinginkan?',
                                'Ukuran Cetak' => 'Kesesuaian ukuran dengan kebutuhan?'
                            ];
                        @endphp
                        
                        @foreach ($criterias as $criteria)
                            <div class="p-8 bg-gray-50 rounded-[3rem] border-2 border-transparent hover:border-red-100 transition-all group relative overflow-hidden">
                                <div class="relative z-10">
                                    <div class="flex items-center gap-4 mb-6">
                                        <div class="w-14 h-14 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                                            {{ $icons[$criteria->name] ?? '📊' }}
                                        </div>
                                        <div>
                                            <span class="text-[10px] font-black text-red-600 uppercase tracking-widest block mb-1">Kriteria {{ $criteria->name }}</span>
                                            <h4 class="text-sm font-black text-gray-800 uppercase tracking-tight">{{ $desc[$criteria->name] ?? 'Pilih preferensi Anda' }}</h4>
                                        </div>
                                    </div>

                                    @if($criteria->name === 'Harga')
                                        {{-- Dynamic Price Dropdown --}}
                                        <div class="space-y-2">
                                            <select name="weights[{{ $criteria->id }}]" id="price_dropdown" class="w-full px-6 py-4 bg-white border border-gray-100 rounded-2xl text-xs font-black text-gray-700 outline-none focus:ring-4 focus:ring-red-50 focus:border-red-600 transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                                <option value="">-- Pilih Sub Kategori Dulu --</option>
                                            </select>
                                            <p id="price_range_hint" class="text-[8px] font-bold text-gray-400 uppercase tracking-widest ml-1"></p>
                                        </div>
                                    @else
                                        <div class="grid grid-cols-1 gap-3">
                                            @php
                                                $options = [
                                                    ['val' => 1, 'label' => 'Rendah', 'sub' => 'Prioritas Rendah'],
                                                    ['val' => 3, 'label' => 'Menengah', 'sub' => 'Standar'],
                                                    ['val' => 5, 'label' => 'Tinggi', 'sub' => 'Prioritas Utama']
                                                ];
                                            @endphp
                                            
                                            <div class="flex flex-col gap-3">
                                                @foreach ($options as $opt)
                                                    <label class="cursor-pointer group/opt">
                                                        <input type="radio" name="weights[{{ $criteria->id }}]" value="{{ $opt['val'] }}" {{ $opt['val'] == 3 ? 'checked' : '' }} class="hidden peer">
                                                        <div class="p-4 bg-white border-2 border-gray-100 rounded-2xl peer-checked:border-red-600 peer-checked:bg-red-50 transition-all flex justify-between items-center hover:bg-gray-50">
                                                            <div>
                                                                <p class="text-xs font-black text-gray-800 uppercase tracking-tight">{{ $opt['label'] }}</p>
                                                                <p class="text-[8px] font-bold text-gray-400 uppercase mt-0.5 tracking-widest">{{ $opt['sub'] }}</p>
                                                            </div>
                                                            <div class="w-6 h-6 rounded-full border-2 border-gray-100 peer-checked:border-red-600 flex items-center justify-center">
                                                                <div class="w-2.5 h-2.5 bg-red-600 rounded-full scale-0 peer-checked:scale-100 transition-transform"></div>
                                                            </div>
                                                        </div>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" onclick="calculateTopsis()" id="btn-submit" class="w-full bg-[#1a1c23] text-white py-6 rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-red-600 transition-all shadow-xl shadow-gray-200 active:scale-95 flex items-center justify-center gap-3 group disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        <span>Dapatkan Rekomendasi</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        {{-- Results Area --}}
        <div class="lg:col-span-2">
            <div id="results-placeholder" class="bg-white border-4 border-dashed border-gray-100 rounded-[4rem] p-24 text-center shadow-inner flex flex-col items-center justify-center min-h-[600px]">
                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center text-4xl mb-8 animate-bounce-slow">
                    🤖
                </div>
                <h3 class="text-2xl font-black text-gray-300 uppercase tracking-tighter">Sistem Siap Menganalisis</h3>
                <p class="text-gray-400 mt-4 font-medium max-w-sm mx-auto leading-relaxed">Pilih kategori dan tentukan preferensi harga Anda. Sistem TOPSIS akan menghitung solusi paling optimal secara matematis.</p>
            </div>

            <div id="results-container" class="hidden">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
                    <div class="flex items-center gap-5">
                        <div class="w-14 h-14 bg-green-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-green-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-3xl font-black text-gray-900 uppercase tracking-tighter">Hasil Analisis</h3>
                            <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.2em] mt-1">Peringkat Berdasarkan Kedekatan Ideal</p>
                        </div>
                    </div>
                    <button onclick="resetForm()" class="text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-red-600 transition-colors flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Reset Analisis
                    </button>
                </div>
                
                <div id="results-list" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- JS injected results --}}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentSelection = {
    type: null,
    id: null
};

async function loadSubCategories(parentId) {
    const wrapper = document.getElementById('sub_category_wrapper');
    const select = document.getElementById('sub_category');
    const priceDropdown = document.getElementById('price_dropdown');
    const submitBtn = document.getElementById('btn-submit');
    const priceHint = document.getElementById('price_range_hint');
    
    if (!parentId) {
        wrapper.classList.add('hidden');
        priceDropdown.disabled = true;
        priceDropdown.innerHTML = '<option value="">-- Pilih Kategori Utama --</option>';
        submitBtn.disabled = true;
        priceHint.innerText = '';
        return;
    }

    try {
        const response = await fetch(`/topsis/subcategories/${parentId}`);
        const data = await response.json();
        
        if (data.length > 0) {
            select.innerHTML = '<option value="">-- Pilih Sub Kategori --</option>';
            data.forEach(cat => {
                select.innerHTML += `<option value="${cat.id}">${cat.name}</option>`;
            });
            
            wrapper.classList.remove('hidden');
            priceDropdown.disabled = true;
            priceDropdown.innerHTML = '<option value="">-- Pilih Sub Kategori --</option>';
            submitBtn.disabled = true;
            priceHint.innerText = '';
        } else {
            // Jika tidak ada subkategori, gunakan kategori ini sebagai pilihan akhir
            wrapper.classList.add('hidden');
            currentSelection = { type: 'category', id: parentId };
            loadCriteriaRanges(parentId);
        }
    } catch (e) {
        console.error('Failed to load subcategories', e);
    }
}

async function onSubCategoryChange(subId) {
    const priceDropdown = document.getElementById('price_dropdown');
    const submitBtn = document.getElementById('btn-submit');

    if (!subId) {
        priceDropdown.disabled = true;
        priceDropdown.innerHTML = '<option value="">-- Pilih Sub Kategori --</option>';
        submitBtn.disabled = true;
        return;
    }

    currentSelection = { type: 'category', id: subId };
    loadCriteriaRanges(subId);
}

async function loadCriteriaRanges(categoryId) {
    const priceDropdown = document.getElementById('price_dropdown');
    const priceHint = document.getElementById('price_range_hint');
    const submitBtn = document.getElementById('btn-submit');

    try {
        const response = await fetch(`/topsis/criteria-ranges/${categoryId}`);
        const data = await response.json();
        
        if (data.success && data.price_buckets) {
            priceDropdown.innerHTML = '';
            
            const formatPrice = (val) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val);
            
            data.price_buckets.forEach(bucket => {
                let text = '';
                if (bucket.min === bucket.max) {
                    text = `${bucket.label} (${formatPrice(bucket.min)})`;
                } else {
                    text = `${bucket.label} (${formatPrice(bucket.min)} - ${formatPrice(bucket.max)})`;
                }
                priceDropdown.innerHTML += `<option value="${bucket.weight}">${text}</option>`;
            });
            
            priceDropdown.disabled = false;
            submitBtn.disabled = false;
            
            const ranges = data.ranges.harga;
            priceHint.innerText = `Range Produk: ${formatPrice(ranges.min)} - ${formatPrice(ranges.max)}`;
        } else {
            priceDropdown.innerHTML = '<option value="">Tidak ada produk tersedia</option>';
            priceDropdown.disabled = true;
            submitBtn.disabled = true;
            priceHint.innerText = '';
        }
    } catch (e) {
        console.error(e);
    }
}

function resetForm() {
    document.getElementById('topsis-form').reset();
    document.getElementById('sub_category_wrapper').classList.add('hidden');
    document.getElementById('price_dropdown').disabled = true;
    document.getElementById('price_dropdown').innerHTML = '<option value="">-- Pilih Sub Kategori Dulu --</option>';
    document.getElementById('btn-submit').disabled = true;
    document.getElementById('price_range_hint').innerText = '';
    
    document.getElementById('results-placeholder').classList.remove('hidden');
    document.getElementById('results-container').classList.add('hidden');
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function calculateTopsis() {
    const btn = document.getElementById('btn-submit');
    const btnText = btn.querySelector('span');
    const originalText = btnText.innerText;
    
    btn.disabled = true;
    btnText.innerText = 'Menganalisis...';
    
    try {
        const formData = new FormData(document.getElementById('topsis-form'));
        formData.append('type', currentSelection.type);

        const response = await fetch(`/topsis/calculate/${currentSelection.id}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const data = await response.json();
        
        if (data.success) {
            renderResults(data.results);
            document.getElementById('results-placeholder').classList.add('hidden');
            document.getElementById('results-container').classList.remove('hidden');
            document.getElementById('results-container').scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            alert(data.message || 'Terjadi kesalahan.');
        }
    } catch (e) {
        console.error(e);
        alert('Terjadi kesalahan sistem.');
    } finally {
        btn.disabled = false;
        btnText.innerText = originalText;
    }
}

function renderResults(results) {
    const list = document.getElementById('results-list');
    list.innerHTML = '';
    
    results.forEach((res, index) => {
        const isBest = index === 0;
        let detailsHtml = '';
        
        for (let [label, val] of Object.entries(res.details)) {
            detailsHtml += `
                <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">${label}</span>
                    <span class="text-xs font-black text-gray-800">${val}</span>
                </div>
            `;
        }

        list.innerHTML += `
            <div class="group bg-white rounded-[3rem] border-2 ${isBest ? 'border-red-600 ring-8 ring-red-50' : 'border-gray-100'} p-8 transition-all hover:shadow-2xl relative overflow-hidden">
                ${isBest ? `
                    <div class="absolute top-0 right-0 bg-red-600 text-white px-6 py-2 rounded-bl-3xl text-[10px] font-black uppercase tracking-widest shadow-lg">
                        Pilihan Terbaik
                    </div>
                ` : ''}
                
                <div class="flex items-start gap-6 mb-8">
                    <div class="w-24 h-24 rounded-3xl overflow-hidden border-2 border-gray-50 shadow-inner flex-shrink-0">
                        <img src="${res.image}" alt="${res.product_name}" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[8px] font-black text-red-600 uppercase tracking-[0.2em] bg-red-50 px-2 py-0.5 rounded-full">${res.category_name}</span>
                            <span class="text-[8px] font-black text-gray-400 uppercase tracking-[0.2em]">Rank #${index + 1}</span>
                        </div>
                        <h4 class="text-lg font-black text-gray-900 leading-tight mb-2">${res.product_name}</h4>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-red-600 transition-all duration-1000" style="width: ${res.preference_value}%"></div>
                            </div>
                            <span class="text-[10px] font-black text-red-600">${res.preference_value}%</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-1 mb-8">
                    ${detailsHtml}
                </div>

                <p class="text-xs text-gray-500 italic mb-8 line-clamp-2">"${res.description || 'Kombinasi spesifikasi yang seimbang untuk kebutuhan Anda.'}"</p>

                <div class="flex gap-3">
                    <a href="/products/${res.specification.product_id}" class="flex-1 bg-gray-900 text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest text-center hover:bg-red-600 transition-colors">
                        Detail Produk
                    </a>
                    <button type="button" onclick="openDesignModal('${res.specification.id}')" class="flex-1 bg-white border-2 border-gray-900 text-gray-900 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-gray-900 hover:text-white transition-all">
                        Pesan Sekarang
                    </button>
                </div>
            </div>
        `;
    });
}

function openDesignModal(specId) {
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
</script>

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
@keyframes bounce-slow {
    0%, 100% { transform: translateY(-10px); }
    50% { transform: translateY(10px); }
}
.animate-bounce-slow {
    animation: bounce-slow 3s ease-in-out infinite;
}
@keyframes modal-up {
    from { opacity: 0; transform: translateY(20px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.animate-modal-up { animation: modal-up 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
.animate-fade-in { animation: fadeIn 0.3s ease-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
@keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
.group-hover\/upload\:bounce:hover svg { animation: bounce 0.6s infinite; }
</style>
@endsection
