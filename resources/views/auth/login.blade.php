@extends('layouts.guest')

@section('content')
<div class="min-h-[80vh] flex flex-col items-center justify-center -mt-12">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-[3rem] shadow-2xl border border-gray-100 overflow-hidden transform hover:scale-[1.01] transition-all duration-500">
            <div class="bg-gradient-to-br from-red-600 to-red-700 py-10 px-8 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-16 -mt-16"></div>
                <div class="relative z-10">
                    <img src="{{ asset('images/logo-cv.png') }}" class="h-16 mx-auto mb-4 drop-shadow-lg" alt="Logo">
                    <h2 class="text-2xl font-black text-white tracking-tighter uppercase">Selamat Datang</h2>
                    <p class="text-[10px] font-bold text-red-100 uppercase tracking-[0.2em] mt-1">Silakan masuk ke akun Anda</p>
                </div>
            </div>

            <div class="p-10">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Email Address</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-red-50 focus:border-red-600 transition-all outline-none"
                               placeholder="nama@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2 ml-1">
                            <label for="password" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[10px] font-bold text-red-600 uppercase tracking-widest hover:underline">Lupa?</a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required 
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-red-50 focus:border-red-600 transition-all outline-none"
                               placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center ml-1">
                        <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500 cursor-pointer">
                        <label for="remember_me" class="ml-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest cursor-pointer">Ingat Saya</label>
                    </div>

                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-red-100 transform active:scale-95">
                        Masuk Sekarang
                    </button>
                </form>

                <div class="mt-10 text-center border-t border-gray-50 pt-8">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-red-600 hover:underline ml-1">Daftar Disini</a>
                    </p>
                </div>
            </div>
        </div>
        
        <p class="text-center mt-8 text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em]">
            &copy; {{ date('Y') }} CV. ANUGRAH MURNI SEJATI
        </p>
    </div>
</div>
@endsection

