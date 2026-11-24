@extends('layouts.app')

@section('title', 'Pendaftaran Akun Pengunjung - The Nice Park Rumpin')

@section('content')
<div class="min-h-[calc(100vh-16rem)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        {{-- Header Card --}}
        <div class="text-center mb-8">
            <span class="inline-flex w-12 h-12 rounded-2xl bg-emerald-600 text-white font-extrabold text-xl items-center justify-center shadow-md shadow-emerald-200 mb-3">
                NP
            </span>
            <h2 class="text-2xl font-extrabold text-stone-900 tracking-tight">
                Buat Akun Pengunjung
            </h2>
            <p class="mt-2 text-sm text-stone-600">
                Daftar untuk memesan tiket wisata dan mengajukan paket kunjungan sekolah.
            </p>
        </div>

        {{-- Form Register Card --}}
        <div class="bg-white p-8 rounded-3xl shadow-xs border border-stone-200">
            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf

                {{-- Input Nama Lengkap --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Nama Lengkap
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           placeholder="Contoh: Budi Santoso"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-sm">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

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
                           placeholder="nama@email.com"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-sm">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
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
                           placeholder="Minimal 8 karakter"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-sm">
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input Password Confirmation --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Ulangi Kata Sandi
                    </label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           placeholder="Ketik ulang kata sandi"
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-sm">
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3 px-4 rounded-xl text-white font-semibold bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 shadow-sm shadow-emerald-200 transition text-sm">
                        Daftar Sebagai Pengunjung
                    </button>
                </div>
            </form>
        </div>

        {{-- Footer Link Login --}}
        <p class="text-center text-sm text-stone-600 mt-6">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
                Masuk di sini
            </a>
        </p>
    </div>
</div>
@endsection
