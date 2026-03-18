@extends('layouts.guest')

@section('content')
    {{-- Hero Section --}}
    <div class="relative bg-[#1a1c23] py-40 md:py-60 overflow-hidden -mt-12 mb-32">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?auto=format&fit=crop&q=80&w=2000" class="w-full h-full object-cover opacity-30 grayscale" alt="Background">
            <div class="absolute inset-0 bg-gradient-to-b from-[#1a1c23]/0 via-[#1a1c23]/80 to-[#1a1c23]"></div>
        </div>
        
        <div class="container mx-auto px-6 relative z-20">
            <div class="max-w-5xl">
                <div class="flex items-center gap-4 mb-10 animate-fade-in">
                    <span class="w-12 h-1 bg-red-600 rounded-full"></span>
                    <span class="text-red-500 font-black text-xs uppercase tracking-[0.5em]">Established 2010</span>
                </div>
                <h1 class="text-6xl md:text-9xl font-black text-white mb-10 tracking-tighter uppercase leading-[0.85] animate-fade-in-up">
                    CETAK <br> <span class="text-red-600">MASA DEPAN</span> <br> BERSAMA KAMI
                </h1>
                <p class="text-xl md:text-3xl text-gray-400 font-light max-w-3xl leading-relaxed animate-fade-in-up animation-delay-300">
                    CV. Anugrah Murni Sejati hadir sebagai solusi percetakan terpadu yang mengedepankan inovasi teknologi dan kepuasan pelanggan di setiap detail cetakan.
                </p>
                <div class="mt-16 flex flex-wrap gap-6 animate-fade-in-up animation-delay-500">
                    <a href="{{ route('products.index') }}" class="px-12 py-6 bg-red-600 text-white rounded-full font-black text-xs uppercase tracking-widest hover:bg-white hover:text-gray-900 transition-all shadow-2xl shadow-red-900/20">Lihat Produk Kami</a>
                    <a href="https://wa.me/6285321300300" class="px-12 py-6 border border-white/20 text-white rounded-full font-black text-xs uppercase tracking-widest hover:bg-white/10 transition-all">Konsultasi Gratis</a>
                </div>
            </div>
        </div>
        
        {{-- Side Text Decoration --}}
        <div class="absolute top-1/2 right-[-5%] -translate-y-1/2 vertical-text hidden xl:block select-none pointer-events-none opacity-5">
            <span class="text-[15rem] font-black text-white uppercase tracking-tighter">ANUGRAH</span>
        </div>
    </div>

    <div class="container mx-auto px-6">
        {{-- Section 1: Sejarah & Filosofi --}}
        <div class="grid lg:grid-cols-2 gap-32 items-center mb-48">
            <div class="relative">
                <div class="bg-gray-100 rounded-[4rem] p-4 relative overflow-hidden shadow-inner">
                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&q=80&w=1200" class="rounded-[3.5rem] w-full shadow-2xl grayscale hover:grayscale-0 transition-all duration-1000" alt="Workshop">
                    <div class="absolute inset-0 bg-red-600/10 mix-blend-overlay"></div>
                </div>
                {{-- Stats Floating --}}
                <div class="absolute -bottom-16 -right-16 bg-white p-12 rounded-[3rem] shadow-2xl border border-gray-50 hidden md:block">
                    <div class="text-center">
                        <p class="text-6xl font-black text-gray-900 tracking-tighter">14+</p>
                        <p class="text-[10px] font-black text-red-600 uppercase tracking-[0.3em] mt-2">Tahun Melayani</p>
                    </div>
                </div>
            </div>

            <div class="space-y-10">
                <div class="space-y-4">
                    <h2 class="text-[10px] font-black text-red-600 uppercase tracking-[0.5em]">Tentang Kami</h2>
                    <h3 class="text-5xl md:text-6xl font-black text-gray-900 tracking-tighter leading-tight uppercase">
                        Lebih Dari Sekadar <span class="text-red-600 italic underline decoration-8 decoration-red-100 underline-offset-8">Percetakan</span>
                    </h3>
                </div>
                <div class="space-y-6 text-gray-500 text-lg leading-relaxed">
                    <p class="font-bold text-gray-800">
                        CV. Anugrah Murni Sejati didirikan dengan visi untuk meredefinisi standar kualitas industri digital printing di Indonesia.
                    </p>
                    <p>
                        Berawal dari sebuah workshop kecil di Bandung, kami terus berkembang melalui investasi pada mesin-mesin cetak terbaru (Indoor & Outdoor) serta pengembangan sumber daya manusia yang kompeten di bidangnya.
                    </p>
                    <p>
                        Kami percaya bahwa setiap media promosi yang kami cetak adalah wajah dari bisnis klien kami. Oleh karena itu, akurasi warna, ketajaman detail, dan daya tahan material menjadi prioritas utama yang tidak dapat ditawar.
                    </p>
                </div>
            </div>
        </div>

        {{-- Section 2: Visi Misi --}}
        <div class="mb-48">
            <div class="bg-[#1a1c23] rounded-[4rem] p-12 md:p-24 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-[40rem] h-[40rem] bg-red-600 rounded-full blur-[150px] opacity-10 -mr-64 -mt-64"></div>
                
                <div class="relative z-10 grid lg:grid-cols-2 gap-24 items-start">
                    <div>
                        <h2 class="text-5xl font-black text-white tracking-tighter uppercase mb-12">Filosofi <br> <span class="text-red-600">Perusahaan</span></h2>
                        <div class="p-10 bg-white/5 border border-white/10 rounded-[3rem] backdrop-blur-sm">
                            <div class="w-16 h-16 bg-red-600 rounded-2xl flex items-center justify-center mb-8 shadow-xl shadow-red-900/40">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <h4 class="text-2xl font-black text-white uppercase tracking-tight mb-4">Visi Utama</h4>
                            <p class="text-gray-400 text-lg leading-relaxed">
                                Menjadi pemimpin pasar industri digital printing yang inovatif dan terpercaya, serta memberikan kontribusi nyata bagi pertumbuhan ekonomi kreatif dan UMKM di Indonesia melalui solusi visual yang berkualitas dunia.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <h3 class="text-[10px] font-black text-red-500 uppercase tracking-[0.5em] mb-4">Misi Strategis</h3>
                        @php
                            $misis = [
                                ['title' => 'Teknologi Mutakhir', 'desc' => 'Terus memperbarui infrastruktur produksi dengan mesin cetak generasi terbaru untuk hasil presisi.'],
                                ['title' => 'Kepuasan Total', 'desc' => 'Membangun ekosistem layanan pelanggan yang responsif, solutif, dan mengedepankan efisiensi waktu.'],
                                ['title' => 'Inovasi Produk', 'desc' => 'Mengembangkan varian produk cetak yang kreatif dan fungsional sesuai tren pasar global.'],
                                ['title' => 'SDM Profesional', 'desc' => 'Meningkatkan kompetensi tim produksi dan desainer secara berkala untuk menjaga standar mutu.'],
                            ];
                        @endphp

                        @foreach ($misis as $index => $misi)
                            <div class="flex gap-8 group">
                                <span class="text-4xl font-black text-white/10 group-hover:text-red-600 transition-colors duration-500">0{{ $index + 1 }}</span>
                                <div class="pt-2">
                                    <h4 class="text-xl font-black text-white uppercase tracking-tight mb-2 group-hover:text-red-600 transition-colors">{{ $misi['title'] }}</h4>
                                    <p class="text-gray-500 leading-relaxed">{{ $misi['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 3: Layanan Kami --}}
        <div class="mb-48">
            <div class="text-center mb-24">
                <h2 class="text-[10px] font-black text-red-600 uppercase tracking-[0.5em] mb-4">Core Services</h2>
                <h3 class="text-5xl md:text-6xl font-black text-gray-900 tracking-tighter uppercase leading-none">Apa Yang Kami <span class="text-red-600 italic">Ciptakan?</span></h3>
                <div class="w-24 h-2 bg-gray-900 mx-auto mt-10 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-12">
                @php
                    $features = [
                        [
                            'title' => 'Indoor & Outdoor',
                            'desc' => 'Spesialisasi cetak media promosi skala besar dengan daya tahan cuaca ekstrem dan ketajaman warna yang memukau.',
                            'icon' => '🏗️',
                            'list' => ['Banner Flexi', 'Stiker Vinyl', 'One Way Vision']
                        ],
                        [
                            'title' => 'Commercial Printing',
                            'desc' => 'Solusi cetak dokumen bisnis dan media promosi kecil yang membutuhkan detail tinggi dan kertas berkualitas.',
                            'icon' => '📁',
                            'list' => ['Kartu Nama', 'Brosur & Katalog', 'Sertifikat']
                        ],
                        [
                            'title' => 'Merchandising',
                            'desc' => 'Branding kustom pada berbagai merchandise premium untuk memperkuat identitas brand atau kado spesial.',
                            'icon' => '🎁',
                            'list' => ['Tumbler Kustom', 'Cetak Mug', 'ID Card & Tali']
                        ]
                    ];
                @endphp

                @foreach ($features as $f)
                    <div class="bg-white p-12 rounded-[3.5rem] border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-700 group flex flex-col h-full relative overflow-hidden">
                        <div class="absolute -top-10 -right-10 w-40 h-40 bg-gray-50 rounded-full group-hover:scale-150 transition-transform duration-1000"></div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="w-20 h-20 bg-gray-900 rounded-3xl flex items-center justify-center text-4xl mb-10 group-hover:bg-red-600 group-hover:rotate-12 transition-all duration-500">
                                {{ $f['icon'] }}
                            </div>
                            <h4 class="text-2xl font-black text-gray-900 mb-4 uppercase tracking-tight">{{ $f['title'] }}</h4>
                            <p class="text-gray-500 leading-relaxed mb-8">{{ $f['desc'] }}</p>
                            
                            <ul class="space-y-3 mt-auto pt-8 border-t border-gray-50">
                                @foreach ($f['list'] as $item)
                                    <li class="flex items-center gap-3 text-xs font-black text-gray-400 uppercase tracking-widest group-hover:text-gray-800 transition-colors">
                                        <span class="w-1.5 h-1.5 bg-red-600 rounded-full"></span>
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Section 4: Workshop & Lokasi --}}
        <div class="mb-48">
            <div class="bg-gray-100 rounded-[4rem] overflow-hidden grid lg:grid-cols-2 shadow-inner">
                <div class="p-12 md:p-24 space-y-12">
                    <div class="space-y-4">
                        <h2 class="text-[10px] font-black text-red-600 uppercase tracking-[0.5em]">Kunjungi Workshop</h2>
                        <h3 class="text-5xl font-black text-gray-900 tracking-tighter uppercase leading-tight">Lokasi <br> <span class="text-red-600">Strategis</span></h3>
                    </div>
                    
                    <div class="space-y-8">
                        <div class="flex gap-6">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shrink-0 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-black text-gray-900 uppercase tracking-tight mb-2">Alamat Utama</h4>
                                <p class="text-gray-500 leading-relaxed">
                                    Jl. Percetakan Raya No. 123, Kel. Sukamaju, <br>
                                    Kec. Coblong, Kota Bandung, Jawa Barat 40135
                                </p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shrink-0 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-black text-gray-900 uppercase tracking-tight mb-2">Jam Operasional</h4>
                                <p class="text-gray-500 leading-relaxed">
                                    Senin - Sabtu: 08:00 - 21:00 <br>
                                    Minggu & Hari Libur: 10:00 - 17:00
                                </p>
                            </div>
                        </div>
                    </div>

                    <a href="https://maps.google.com" target="_blank" class="inline-flex items-center gap-4 text-red-600 font-black text-xs uppercase tracking-[0.2em] group hover:gap-6 transition-all">
                        Buka di Google Maps
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
                
                {{-- Embed Map --}}
                <div class="min-h-[500px] relative grayscale hover:grayscale-0 transition-all duration-1000">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56347862248!2d107.57311640582121!3d-6.903444341682608!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6398252477f%3A0x146a944a4d95c47f!2sBandung%2C%20Bandung%20City%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1706800000000!5m2!1sen!2sid" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                    <div class="absolute inset-0 pointer-events-none shadow-inner"></div>
                </div>
            </div>
        </div>

        {{-- Section 5: CTA Banner --}}
        <div class="mb-32">
            <div class="bg-red-600 rounded-[4rem] p-16 md:p-32 text-center text-white relative overflow-hidden shadow-2xl shadow-red-200">
                <div class="absolute top-0 right-0 w-[40rem] h-[40rem] bg-white rounded-full opacity-5 -mr-64 -mt-64"></div>
                <div class="relative z-10 max-w-4xl mx-auto">
                    <h2 class="text-4xl md:text-7xl font-black tracking-tighter uppercase mb-10 leading-none">Siap Mencetak <br> <span class="text-gray-900">Karya Anda?</span></h2>
                    <p class="text-xl md:text-2xl text-red-50 font-light mb-16 max-w-2xl mx-auto">Konsultasikan kebutuhan cetak Anda dengan tim profesional kami sekarang juga.</p>
                    <div class="flex flex-wrap justify-center gap-6">
                        <a href="https://wa.me/6285321300300" class="px-12 py-6 bg-gray-900 text-white rounded-full font-black text-xs uppercase tracking-widest hover:bg-white hover:text-gray-900 transition-all shadow-xl">WhatsApp Chat</a>
                        <a href="{{ route('products.index') }}" class="px-12 py-6 bg-white text-gray-900 rounded-full font-black text-xs uppercase tracking-widest hover:bg-red-700 hover:text-white transition-all shadow-xl">Lihat Katalog</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .vertical-text {
        writing-mode: vertical-rl;
    }
    .animate-fade-in {
        animation: fadeIn 1s ease-out forwards;
    }
    .animate-fade-in-up {
        animation: fadeInUp 1s ease-out forwards;
        opacity: 0;
    }
    .animation-delay-300 { animation-delay: 0.3s; }
    .animation-delay-500 { animation-delay: 0.5s; }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush
