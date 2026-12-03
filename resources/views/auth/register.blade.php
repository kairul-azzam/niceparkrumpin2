@extends('layouts.app')

@section('title', 'Pendaftaran Akun Pengunjung - The Nice Park Rumpin')

@section('content')
<div class="min-h-[calc(100vh-16rem)] flex items-center justify-center py-14 px-4 sm:px-6 lg:px-8 bg-[radial-gradient(circle_at_top,rgba(199,203,184,0.38),transparent_55%)]">
    <div class="max-w-md w-full">
        {{-- Header Card --}}
        <div class="text-center mb-8">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo The Nice Park Rumpin"
                 class="mx-auto h-16 w-16 object-contain mb-3">
            <h2 class="font-serif text-3xl font-semibold text-[#0F1F17] tracking-tight">
                Buat Akun Pengunjung
            </h2>
            <p class="mt-2 text-sm text-[#3D4337]/85">
                Daftar untuk memesan tiket wisata dan mengajukan paket kunjungan sekolah.
            </p>
        </div>

        {{-- Form Register Card --}}
        <div class="park-card p-8">
            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf

                {{-- Input Nama Lengkap --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-[#0F1F17] mb-1.5">
                        Nama Lengkap
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           placeholder="Contoh: Budi Santoso"
                           class="park-input {{ $errors->has('name') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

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
                           placeholder="nama@email.com"
                           class="park-input {{ $errors->has('email') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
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
                           placeholder="Minimal 8 karakter"
                           class="park-input {{ $errors->has('password') ? '!border-rose-400 !bg-rose-50/30' : '' }}">
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input Password Confirmation --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-[#0F1F17] mb-1.5">
                        Ulangi Kata Sandi
                    </label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           placeholder="Ketik ulang kata sandi"
                           class="park-input">
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3 px-4 rounded-full text-[#FAFAF6] font-bold bg-[#1E3A2E] hover:bg-[#3E5A3F] active:bg-[#0F1F17] transition text-sm cursor-pointer">
                        Daftar Sebagai Pengunjung
                    </button>
                </div>
            </form>
        </div>

        {{-- Footer Link Login --}}
        <p class="text-center text-sm text-[#3D4337] mt-6">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-bold text-[#1E3A2E] hover:text-[#3E5A3F] hover:underline">
                Masuk di sini
            </a>
        </p>
    </div>
</div>
@endsection
