@extends('layouts.app')

@section('title', 'Masuk ke Akun - The Nice Park Rumpin')

@section('content')
<div class="min-h-[calc(100vh-16rem)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        {{-- Header Card --}}
        <div class="text-center mb-8">
            <span class="inline-flex w-12 h-12 rounded-2xl bg-emerald-600 text-white font-extrabold text-xl items-center justify-center shadow-md shadow-emerald-200 mb-3">
                NP
            </span>
            <h2 class="text-2xl font-extrabold text-stone-900 tracking-tight">
                Selamat Datang Kembali
            </h2>
            <p class="mt-2 text-sm text-stone-600">
                Masuk untuk memesan tiket, melihat e-ticket, dan riwayat pesanan Anda.
            </p>
        </div>

        {{-- Form Login Card --}}
        <div class="bg-white p-8 rounded-3xl shadow-xs border border-stone-200">
            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                {{-- Input Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Alamat Email
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           placeholder="nama@email.com"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-sm">
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input Password --}}
                <div>
                    <label for="password" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Kata Sandi
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="••••••••"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-sm">
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox"
                               name="remember"
                               class="rounded border-stone-300 text-emerald-600 focus:ring-emerald-500">
                        <span class="text-stone-600 text-xs sm:text-sm">Ingat saya di perangkat ini</span>
                    </label>
                </div>

                {{-- Submit Button --}}
                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl text-white font-semibold bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 shadow-sm shadow-emerald-200 transition text-sm">
                    Masuk ke Akun
                </button>
            </form>

            {{-- Demo Hint untuk Ujian Sertifikasi --}}
            <div class="mt-6 pt-6 border-t border-stone-100 text-xs text-stone-500">
                <span class="font-semibold text-stone-700">Akun demo pengujian:</span>
                <div class="mt-1.5 grid grid-cols-2 gap-2 text-[11px] bg-stone-50 p-2.5 rounded-xl border border-stone-200">
                    <div>
                        <span class="font-bold text-emerald-800">Admin:</span><br>
                        admin@niceparkrumpin.com<br>
                        pass: <code class="text-stone-700 font-mono">password</code>
                    </div>
                    <div>
                        <span class="font-bold text-emerald-800">Customer:</span><br>
                        budi@example.com<br>
                        pass: <code class="text-stone-700 font-mono">password</code>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer Link Register --}}
        <p class="text-center text-sm text-stone-600 mt-6">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
                Daftar sekarang (gratis)
            </a>
        </p>
    </div>
</div>
@endsection
