<footer class="bg-gray-900 text-white pt-16 pb-8">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            {{-- Company Info --}}
            <div class="space-y-6">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo-cv.png') }}" class="h-12 bg-white p-1 rounded-lg" alt="Logo">
                    <div class="leading-tight">
                        <span class="text-xl font-black tracking-tighter">ANUGRAH</span>
                        <p class="text-[10px] text-red-500 font-bold tracking-widest uppercase">Digital Printing</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Solusi cetak digital terlengkap dan tercepat di Bandung. Kami berkomitmen memberikan kualitas terbaik dengan teknologi terkini.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition-colors">
                        <span class="text-xs">FB</span>
                    </a>
                    <a href="#" class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition-colors">
                        <span class="text-xs">IG</span>
                    </a>
                    <a href="#" class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition-colors">
                        <span class="text-xs">WA</span>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div>
                <h4 class="text-lg font-bold mb-6 border-l-4 border-red-600 pl-4 uppercase tracking-wider">Navigasi</h4>
                <ul class="space-y-4 text-sm text-gray-400">
                    <li><a href="{{ url('/') }}" class="hover:text-red-500 transition-colors flex items-center gap-2"><span>›</span> Beranda</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-red-500 transition-colors flex items-center gap-2"><span>›</span> Produk</a></li>
                    <li><a href="{{ url('/rekomendasi') }}" class="hover:text-red-500 transition-colors flex items-center gap-2"><span>›</span> Rekomendasi Pintar</a></li>
                    <li><a href="{{ url('/profil') }}" class="hover:text-red-500 transition-colors flex items-center gap-2"><span>›</span> Profil Perusahaan</a></li>
                    <li><a href="#" class="hover:text-red-500 transition-colors flex items-center gap-2"><span>›</span> Cara Pesan</a></li>
                </ul>
            </div>

            {{-- Support --}}
            <div>
                <h4 class="text-lg font-bold mb-6 border-l-4 border-red-600 pl-4 uppercase tracking-wider">Bantuan</h4>
                <ul class="space-y-4 text-sm text-gray-400">
                    <li><a href="#" class="hover:text-red-500 transition-colors flex items-center gap-2"><span>›</span> FAQ</a></li>
                    <li><a href="#" class="hover:text-red-500 transition-colors flex items-center gap-2"><span>›</span> Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-red-500 transition-colors flex items-center gap-2"><span>›</span> Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-red-500 transition-colors flex items-center gap-2"><span>›</span> Komplain Layanan</a></li>
                </ul>
            </div>

            {{-- Contact Info --}}
            <div>
                <h4 class="text-lg font-bold mb-6 border-l-4 border-red-600 pl-4 uppercase tracking-wider">Kontak Kami</h4>
                <ul class="space-y-4 text-sm text-gray-400">
                    <li class="flex items-start gap-4">
                        <span class="text-red-500 mt-1">📍</span>
                        <span>Jl. Ibrahim Adjie No.123, Bandung, Jawa Barat</span>
                    </li>
                    <li class="flex items-center gap-4">
                        <span class="text-red-500">📞</span>
                        <span>+62 853-2130-0300</span>
                    </li>
                    <li class="flex items-center gap-4">
                        <span class="text-red-500">✉️</span>
                        <span>info@anugrah-printing.com</span>
                    </li>
                    <li class="flex items-center gap-4">
                        <span class="text-red-500">⏰</span>
                        <span>Senin - Sabtu: 08:00 - 17:00</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom Footer --}}
        <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-xs text-gray-500 font-medium">
                © {{ date('Y') }} <strong>CV Anugrah Murni Sejati</strong>. All Rights Reserved.
            </p>
            <div class="flex items-center gap-6">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/2560px-Visa_Inc._logo.svg.png" class="h-3 opacity-30 grayscale hover:grayscale-0 transition-all cursor-help" alt="Visa">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/1280px-Mastercard-logo.svg.png" class="h-5 opacity-30 grayscale hover:grayscale-0 transition-all cursor-help" alt="Mastercard">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b5/PayPal.svg/1200px-PayPal.svg.png" class="h-4 opacity-30 grayscale hover:grayscale-0 transition-all cursor-help" alt="Paypal">
            </div>
        </div>
    </div>
</footer>
