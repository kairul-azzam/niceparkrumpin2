@extends('layouts.app')

@section('title', 'Masuk ke Akun - The Nice Park Rumpin')

@section('content')
<div class="min-h-[calc(100vh-16rem)] flex items-center justify-center py-14 px-4 sm:px-6 lg:px-8 bg-[radial-gradient(circle_at_top,rgba(199,203,184,0.38),transparent_55%)]">
    <div class="max-w-md w-full">
        {{-- Header Card --}}
        <div class="text-center mb-8">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo The Nice Park Rumpin"
                 class="mx-auto h-16 w-16 object-contain mb-3">
            <h2 class="font-serif text-3xl font-semibold text-[#0F1F17] tracking-tight">
                Selamat Datang Kembali
            </h2>
            <p class="mt-2 text-sm text-[#3D4337]/85">
                Masuk untuk memesan tiket, melihat e-ticket, dan riwayat pesanan Anda.
            </p>
        </div>

        {{-- Form Login Card --}}
        <div class="park-card p-8">
            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                {{-- Input Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-[#0F1F17] mb-1.5">
                        Alamat Email
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           placeholder="nama@email.com"
                           class="park-input {{ $errors->has('email') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input Password --}}
                <div>
                    <label for="password" class="block text-sm font-semibold text-[#0F1F17] mb-1.5">
                        Kata Sandi
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="••••••••"
                           class="park-input {{ $errors->has('password') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox"
                               name="remember"
                               class="rounded border-[#C7CBB8] text-[#1E3A2E] focus:ring-[#1E3A2E]">
                        <span class="text-[#3D4337] text-xs sm:text-sm">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                {{-- Submit Button --}}
                <button type="submit"
                        class="w-full py-3 px-4 rounded-full text-[#FAFAF6] font-bold bg-[#1E3A2E] hover:bg-[#3E5A3F] active:bg-[#0F1F17] transition text-sm cursor-pointer">
                    Masuk ke Akun
                </button>
            </form>

            {{-- Demo Hint untuk Ujian Sertifikasi --}}
            <div class="mt-6 pt-6 border-t border-[#C7CBB8]/60 text-xs text-[#3D4337]">
                <span class="font-semibold text-[#0F1F17]">Akun demo pengujian:</span>
                <div class="mt-2 grid grid-cols-2 gap-2.5 text-[11px] bg-[#F3F4EE] p-3 rounded-2xl border border-[#C7CBB8]/70">
                    <div>
                        <span class="font-bold text-[#1E3A2E]">Admin:</span><br>
                        admin@niceparkrumpin.com<br>
                        pass: <code class="text-[#0F1F17] font-mono">password</code>
                    </div>
                    <div>
                        <span class="font-bold text-[#1E3A2E]">Customer:</span><br>
                        budi@example.com<br>
                        pass: <code class="text-[#0F1F17] font-mono">password</code>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer Link Register --}}
        <p class="text-center text-sm text-[#3D4337] mt-6">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-bold text-[#1E3A2E] hover:text-[#3E5A3F] hover:underline">
                Daftar sekarang (gratis)
            </a>
        </p>
    </div>
</div>
@endsection
