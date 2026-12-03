@extends('layouts.app')

@section('title', 'The Nice Park Rumpin - Seluncuran Pelangi & Taman Bermain')

@section('content')
{{-- HERO --}}
<section class="hero-slide">
    <div class="hero-sun" aria-hidden="true"></div>
    <div class="park-shell hero-grid">
        <div data-parallax-speed="-0.4">
            <h1 class="hero-title">THE NICE PARK <br> RUMPIN</h1>
            <p class="hero-lead">Beli tiket online, lalu tunjukkan kode QR di pintu masuk. Cocok untuk keluarga maupun rombongan sekolah.</p>
            <div class="mt-8 flex flex-col gap-4 sm:flex-row">
                <a href="{{ route('tickets.index') }}" class="park-button park-button-primary park-button-primary-bordered">Pesan tiket</a>
                <a href="{{ route('school-packages.index') }}" class="park-button park-button-light">Lihat paket sekolah</a>
            </div>
            <div class="hero-sign">
                <b>Jam buka</b>
                <span>Senin - Jumat &nbsp;08.00 - 17.00 WIB</span>
                <span>Sabtu - Minggu &nbsp;07.30 - 18.00 WIB</span>
            </div>
        </div>

        <div class="hero-photo" data-parallax-speed="-0.4">
            <div class="hero-photo__frame">
                <i class="hero-photo__ribbon" aria-hidden="true"></i>
                <div class="hero-photo__img">
                    <img src="{{ asset('images/the-nice-park-hero.png') }}" alt="Seluncuran pelangi di The Nice Park Rumpin">
                </div>
            </div>
        </div>
    </div>
    <svg class="hero-hill" viewBox="0 0 1440 84" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 84V46C170 8 330 8 520 40S900 84 1100 52 1340 12 1440 30V84Z" fill="#2E7D32"/>
    </svg>
</section>

{{-- TIKET DI ATAS RUMPUT --}}
<section class="on-grass pb-24 pt-10">
    <div class="park-shell">
        <div class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <h2 class="max-w-xl font-serif text-4xl font-extrabold leading-[1.05] sm:text-5xl">Tiket dan paket yang sedang dijual</h2>
            <a href="{{ route('tickets.index') }}" class="park-button park-button-primary self-start !min-h-11 sm:self-auto">Semua tiket</a>
        </div>

        <div class="grid grid-cols-1 gap-8 xl:grid-cols-2">
            @forelse ($featuredTickets as $item)
                <a href="{{ route('tickets.show', $item) }}" class="stub">
                    <div class="stub__media">
                        @if ($item->image && file_exists(public_path('images/tickets/' . $item->image)))
                            <img src="{{ asset('images/tickets/' . $item->image) }}" alt="{{ $item->name }}" style="object-position: {{ $item->image_position ?? '50% 50%' }};">
                        @endif
                        @if ($item->hasDiscount())
                            <span class="stub__sticker">Hemat {{ $item->discount_percentage }}%</span>
                        @endif
                    </div>
                    <div class="stub__body">
                        <div>
                            <span class="stub__kind stub__kind--umum">Tiket umum</span>
                            <h3 class="stub__name">{{ $item->name }}</h3>
                            <p class="mt-2 line-clamp-2 text-sm leading-6 text-[#2C4A31]">{{ $item->description }}</p>
                        </div>
                        <div class="flex items-end justify-between gap-3">
                            <div>
                                @if ($item->hasDiscount())
                                    <span class="block text-xs text-[#5F8F5A] line-through">Rp {{ number_format($item->original_price, 0, ',', '.') }}</span>
                                @endif
                                <span class="stub__price">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                <span class="text-xs font-semibold text-[#5F8F5A]">/ orang</span>
                            </div>
                            <span class="stub__go">Pilih tiket</span>
                        </div>
                    </div>
                </a>
            @empty
                <p class="rounded-2xl bg-white/15 p-8 text-center font-semibold xl:col-span-2">Belum ada tiket umum yang dijual.</p>
            @endforelse

            @foreach ($featuredPackages as $pkg)
                <a href="{{ route('school-packages.show', $pkg) }}" class="stub">
                    <div class="stub__media">
                        @if ($pkg->image && file_exists(public_path('images/packages/' . $pkg->image)))
                            <img src="{{ asset('images/packages/' . $pkg->image) }}" alt="{{ $pkg->name }}" style="object-position: {{ $pkg->image_position ?? '50% 50%' }};">
                        @endif
                        @if ($pkg->hasDiscount())
                            <span class="stub__sticker">Hemat {{ $pkg->discount_percentage }}%</span>
                        @endif
                    </div>
                    <div class="stub__body">
                        <div>
                            <span class="stub__kind stub__kind--sekolah">Paket sekolah</span>
                            <h3 class="stub__name">{{ $pkg->name }}</h3>
                            <p class="mt-2 text-sm leading-6 text-[#2C4A31]">Minimal {{ $pkg->minimum_participants }} peserta</p>
                        </div>
                        <div class="flex items-end justify-between gap-3">
                            <div>
                                @if ($pkg->hasDiscount())
                                    <span class="block text-xs text-[#5F8F5A] line-through">Rp {{ number_format($pkg->original_price_per_person, 0, ',', '.') }}</span>
                                @endif
                                <span class="stub__price">Rp {{ number_format($pkg->price_per_person, 0, ',', '.') }}</span>
                                <span class="text-xs font-semibold text-[#5F8F5A]">/ siswa</span>
                            </div>
                            <span class="stub__go">Lihat paket</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- FASILITAS + CARA PESAN --}}
<section class="py-20">
    <div class="park-shell">
        <h2 class="park-section-title max-w-2xl text-4xl sm:text-5xl">Wahana dan fasilitas di The Nice Park</h2>

        <div class="mt-12 grid grid-cols-1 items-start gap-10 lg:grid-cols-[1.45fr_1fr]">
            @php
                $slides = ($facilitySlides ?? collect())->filter(function ($s) {
                    return $s->image && file_exists(public_path('images/facilities/' . $s->image));
                })->values();
            @endphp

            <div id="facility-slider" class="relative aspect-[4/3] w-full overflow-hidden rounded-[28px] border-[3px] border-white bg-[#17331F] shadow-[0_8px_0_rgba(46,125,50,.2)] sm:aspect-[16/10]">
                @forelse ($slides as $idx => $slide)
                    <div class="facility-slide absolute inset-0 {{ $idx === 0 ? 'is-active' : '' }}">
                        <img src="{{ asset('images/facilities/' . $slide->image) }}" alt="{{ $slide->title }}" class="h-full w-full object-cover">
                        <div class="absolute bottom-4 left-4 right-4 max-w-sm rounded-2xl bg-white p-4 shadow-lg sm:bottom-5 sm:left-5">
                            <h3 class="font-serif text-xl font-extrabold leading-tight text-[#17331F]">{{ $slide->title }}</h3>
                            @if ($slide->caption)
                                <p class="mt-1 line-clamp-2 text-sm leading-6 text-[#2C4A31]">{{ $slide->caption }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <img src="{{ asset('images/the-nice-park-hero.png') }}" alt="Fasilitas The Nice Park Rumpin" class="h-full w-full object-cover">
                    <div class="absolute bottom-4 left-4 right-4 max-w-sm rounded-2xl bg-white p-4 shadow-lg">
                        <h3 class="font-serif text-xl font-extrabold text-[#17331F]">Seluncuran pelangi</h3>
                        <p class="mt-1 text-sm leading-6 text-[#2C4A31]">Lereng rumput berwarna yang menjadi ikon The Nice Park.</p>
                    </div>
                @endforelse

                @if ($slides->count() > 1)
                    <div class="absolute right-4 top-4 z-20 flex gap-2">
                        <button type="button" id="facility-prev" class="facility-btn" aria-label="Fasilitas sebelumnya">&larr;</button>
                        <button type="button" id="facility-next" class="facility-btn" aria-label="Fasilitas berikutnya">&rarr;</button>
                    </div>
                    <div class="absolute bottom-6 right-5 z-20 hidden items-center gap-2 sm:flex">
                        @foreach ($slides as $idx => $slide)
                            <button type="button" class="facility-dot {{ $idx === 0 ? 'is-active' : '' }}" data-target="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <h3 class="font-serif text-3xl font-extrabold text-[#17331F]">Cara pesan</h3>
                <ol class="trail mt-6">
                    <li>
                        <span class="trail__dot bg-[#FFC72C]">1</span>
                        <div>
                            <p class="font-serif text-xl font-bold text-[#17331F]">Pilih tiket dan tanggal</p>
                            <p class="mt-1 text-sm leading-6 text-[#2C4A31]">Tentukan jenis tiket, jumlah orang, dan tanggal kunjungan.</p>
                        </div>
                    </li>
                    <li>
                        <span class="trail__dot bg-[#2E7D32] !text-white">2</span>
                        <div>
                            <p class="font-serif text-xl font-bold text-[#17331F]">Bayar Secara Online</p>
                            <p class="mt-1 text-sm leading-6 text-[#2C4A31]">Pilih metode pembayaran yang paling mudah untuk Anda.</p>
                        </div>
                    </li>
                    <li>
                        <span class="trail__dot bg-[#8FD3F4]">3</span>
                        <div>
                            <p class="font-serif text-xl font-bold text-[#17331F]">Tunjukkan kode QR</p>
                            <p class="mt-1 text-sm leading-6 text-[#2C4A31]">E-ticket terbit setelah pembayaran terverifikasi. Cukup tunjukkan di pintu masuk.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>

{{-- AJAKAN --}}
<section class="bg-[#FFC72C] py-16">
    <div class="park-shell flex flex-col items-start justify-between gap-8 md:flex-row md:items-center">
        <div class="max-w-xl">
            <h2 class="font-serif text-4xl font-extrabold leading-[1.05] text-[#17331F]">Bawa rombongan sekolah? Ajukan paketnya.</h2>
            <p class="mt-3 text-base leading-7 text-[#3A3000]">Harga per siswa lebih hemat untuk kunjungan berkelompok, dengan minimal peserta tertentu.</p>
        </div>
        <div class="flex flex-col gap-4 sm:flex-row">
            <a href="{{ route('school-packages.index') }}" class="park-button park-button-dark">Ajukan paket sekolah</a>
            <a href="{{ route('tickets.index') }}" class="park-button park-button-light">Beli tiket biasa</a>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const parallaxLayers = document.querySelectorAll('[data-parallax-speed]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (parallaxLayers.length && !reduceMotion) {
        let parallaxFrame = null;

        function updateParallax() {
            const scrollY = window.scrollY;

            parallaxLayers.forEach((layer) => {
                const speed = Number(layer.dataset.parallaxSpeed);
                layer.style.transform = `translate3d(0, ${-scrollY * speed}px, 0)`;
            });

            parallaxFrame = null;
        }

        function requestParallaxUpdate() {
            if (parallaxFrame === null) {
                parallaxFrame = window.requestAnimationFrame(updateParallax);
            }
        }

        parallaxLayers.forEach((layer) => {
            layer.style.willChange = 'transform';
        });
        window.addEventListener('scroll', requestParallaxUpdate, { passive: true });
        updateParallax();
    }

    const slider = document.getElementById('facility-slider');
    if (!slider) return;
    const slides = slider.querySelectorAll('.facility-slide');
    const dots = slider.querySelectorAll('.facility-dot');
    if (slides.length <= 1) return;

    let current = 0, timer = null;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function show(i) {
        current = (i + slides.length) % slides.length;
        slides.forEach((el, n) => el.classList.toggle('is-active', n === current));
        dots.forEach((d, n) => d.classList.toggle('is-active', n === current));
    }
    function start() { stop(); if (!reduce) timer = setInterval(() => show(current + 1), 4500); }
    function stop() { clearInterval(timer); }

    document.getElementById('facility-prev')?.addEventListener('click', () => { show(current - 1); start(); });
    document.getElementById('facility-next')?.addEventListener('click', () => { show(current + 1); start(); });
    dots.forEach(d => d.addEventListener('click', () => { show(parseInt(d.dataset.target, 10) || 0); start(); }));
    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);
    start();
});
</script>
@endpush
@endsection
