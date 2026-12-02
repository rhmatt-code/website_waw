@extends('layouts.public')

@section('title', 'Services - Wonderland Adventure Waterpark')

@section('hero')
<section
    x-data="{
        activeSlide: 0,
        slides: [
            {
                titleLine1: 'PLAN YOUR EVENT',
                titleLine2: 'WITH WONDERLAND',
                subtitle: 'Rayakan Berbagai Event Seru Kamu',
                bg: '{{ asset('storage/hero/hero-services.png') }}'
            },
            {
                titleLine1: 'CORPORATE & SCHOOL',
                titleLine2: 'GATHERING PACKAGES',
                subtitle: 'Keseruan Tanpa Batas Bersama Rombongan',
                bg: '{{ asset('storage/image/hero-services-2.webp') }}'
            }
        ],
        next() { this.activeSlide = (this.activeSlide + 1) % this.slides.length; },
        prev() { this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length; }
    }"
    class="relative w-full min-h-[460px] sm:min-h-[540px] lg:min-h-[600px] flex flex-col justify-between overflow-hidden bg-stone-900 select-none"
>
    {{-- 1. BACKGROUND GAMBAR KOLAM & SUASANA TROPIS --}}
    <template x-for="(slide, index) in slides" :key="index">
        <div
            x-show="activeSlide === index"
            x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 scale-105"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 w-full h-full"
        >
            <img
                :src="slide.bg"
                alt="Plan Your Event With Wonderland"
                onerror="this.src='{{ asset('storage/image/hero-services.png') }}'"
                class="w-full h-full object-cover object-center"
            >
            {{-- Overlay Gelap Lembut di Atas agar Navbar & Teks Putih Terbaca Jelas --}}
            <div class="absolute inset-0 bg-gradient-to-b from-slate-950/75 via-slate-950/35 to-transparent"></div>
        </div>
    </template>

    {{-- Spacer untuk Tinggi Navbar yang Melayang di Atas Hero --}}
    <div class="h-20 sm:h-24 lg:h-28 shrink-0"></div>

    {{-- 2. KONTEN TENGAH: PANAH SLIDER & JUDUL HERO --}}
    <div class="relative z-20 max-w-[1280px] w-full mx-auto px-3 sm:px-8 my-auto pt-2 pb-12 sm:pb-16 flex items-center justify-between gap-2 sm:gap-6">

        {{-- Panah Kiri («) --}}
        <button
            type="button"
            @click="prev()"
            aria-label="Slide Sebelumnya"
            class="shrink-0 p-2 text-white/90 hover:text-amber-400 transition-transform duration-200 hover:-translate-x-1 active:scale-90 cursor-pointer"
        >
            <svg class="w-7 h-7 sm:w-10 sm:h-10 drop-shadow-[0_3px_6px_rgba(0,0,0,0.6)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="11 17 6 12 11 7"></polyline>
                <polyline points="18 17 13 12 18 7"></polyline>
            </svg>
        </button>

        {{-- Teks Judul & Subjudul --}}
        <div class="text-center flex-1 px-1">
            <h1 class="font-display text-white uppercase tracking-wide text-4xl xs:text-5xl sm:text-6xl lg:text-[76px] leading-[0.95] drop-shadow-[0_5px_12px_rgba(0,0,0,0.65)]">
                <span class="block" x-text="slides[activeSlide].titleLine1">PLAN YOUR EVENT</span>
                <span class="block" x-text="slides[activeSlide].titleLine2">WITH WONDERLAND</span>
            </h1>

            <p
                x-text="slides[activeSlide].subtitle"
                class="font-display text-white text-xl sm:text-3xl lg:text-[38px] tracking-normal mt-2 sm:mt-3 drop-shadow-[0_4px_8px_rgba(0,0,0,0.75)]"
            >
                Rayakan Berbagai Event Seru Kamu
            </p>
        </div>

        {{-- Panah Kanan (») --}}
        <button
            type="button"
            @click="next()"
            aria-label="Slide Berikutnya"
            class="shrink-0 p-2 text-white/90 hover:text-amber-400 transition-transform duration-200 hover:translate-x-1 active:scale-90 cursor-pointer"
        >
            <svg class="w-7 h-7 sm:w-10 sm:h-10 drop-shadow-[0_3px_6px_rgba(0,0,0,0.6)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="13 17 18 12 13 7"></polyline>
                <polyline points="6 17 11 12 6 7"></polyline>
            </svg>
        </button>

    </div>

    {{-- 3. MASKOT DUDUK DI BAN PELAMPUNG KUNING (KIRI & KANAN KOLAM) --}}
    <div class="relative z-20 max-w-[1320px] w-full mx-auto px-3 sm:px-8 flex items-end justify-between pointer-events-none -mb-2 sm:-mb-3">
        {{-- Maskot Kiri (Bajak Laut Laki-Laki di Ban Kuning) --}}
        <img
            src="{{ asset('storage/image/waw-float.webp') }}"
            alt="Maskot Bajak Laut di Pelampung"
            onerror="this.style.display='none'"
            class="w-32 sm:w-52 md:w-64 lg:w-[300px] h-auto object-contain drop-shadow-[0_10px_14px_rgba(0,0,0,0.35)]"
        >

        {{-- Maskot Kanan (Bajak Laut Perempuan di Ban Kuning) --}}
        <img
            src="{{ asset('storage/image/wawa-float.webp') }}"
            alt="Maskot Bajak Laut Perempuan di Pelampung"
            onerror="this.style.display='none'"
            class="w-32 sm:w-52 md:w-64 lg:w-[300px] h-auto object-contain drop-shadow-[0_10px_14px_rgba(0,0,0,0.35)]"
        >
    </div>
</section>
@endsection

@section('content')
<section class="relative w-full bg-white py-12 sm:py-16 lg:py-20 select-none">
    <div class="max-w-[1140px] mx-auto px-4 sm:px-8 space-y-10 sm:space-y-14 lg:space-y-16">

        @forelse ($services as $service)
            <div class="grid grid-cols-1 md:grid-cols-12 items-center gap-6 sm:gap-8 lg:gap-10">

                {{-- KIRI: Foto Service dengan Efek Sobekan & Drop Shadow --}}
                <div class="md:col-span-6">
                    <div class="relative w-full drop-shadow-[0_10px_16px_rgba(0,0,0,0.22)] transition-transform duration-300 hover:scale-[1.015]">
                        <div class="w-full aspect-[16/10] bg-stone-200 overflow-hidden service-photo-torn">
                            <img
                                src="{{ $service->thumbnail ? asset('storage/' . $service->thumbnail) : asset('storage/image/default-service.webp') }}"
                                alt="{{ $service->title }}"
                                onerror="this.src='{{ asset('storage/image/default-service.webp') }}'"
                                class="w-full h-full object-cover object-center"
                            >
                        </div>
                    </div>
                </div>

                {{-- KANAN: Kartu Kertas Perkamen + Judul + Deskripsi + Tombol More Detail --}}
                <div class="md:col-span-6">
                    <div class="relative w-full drop-shadow-[0_8px_14px_rgba(0,0,0,0.14)]">
                        <div class="parchment-torn service-card-torn px-6 sm:px-9 lg:px-11 py-7 sm:py-9 lg:py-10 flex flex-col items-center text-center justify-between min-h-[260px] sm:min-h-[290px]">

                            {{-- Judul Layanan --}}
                            <h2 class="font-display text-stone-950 uppercase text-3xl sm:text-4xl lg:text-[42px] leading-none tracking-wide mb-3 sm:mb-4">
                                {{ $service->title }}
                            </h2>

                            {{-- Deskripsi Layanan --}}
                            <p class="text-stone-800 text-xs sm:text-sm lg:text-[14.5px] leading-relaxed font-normal max-w-[440px] mb-5 sm:mb-6 line-clamp-4">
                                {{ strip_tags($service->description) }}
                            </p>

                            {{-- Tombol Cokelat Tua "More Detail" dengan Pinggiran Sobek --}}
                            <a
                                href="{{ route('services.show', $service->slug) }}"
                                class="inline-flex items-center justify-center bg-[#321E12] hover:bg-[#4A2D1B] text-white font-display text-xl sm:text-2xl tracking-wide px-7 sm:px-9 py-2 sm:py-2.5 btn-wood-torn transition-all duration-200 hover:scale-105 active:scale-95 shadow-md"
                            >
                                More Detail
                            </a>

                        </div>
                    </div>
                </div>

            </div>
        @empty
            {{-- Fallback Tampilan Statis Jika Tabel Services Masih Kosong --}}
            <div class="text-center py-12 text-stone-500">
                Belum ada data layanan yang tersedia saat ini.
            </div>
        @endforelse

    </div>
</section>

{{-- SECTION: WONDERLAND SUPPORTING FACILITIES --}}
<section
    x-data="{
        scrollNext() {
            const container = this.$refs.slider;
            const step = container.querySelector('[data-slide]')?.offsetWidth || 340;
            if (container.scrollLeft + container.clientWidth >= container.scrollWidth - 20) {
                container.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                container.scrollBy({ left: step + 32, behavior: 'smooth' });
            }
        },
        scrollPrev() {
            const container = this.$refs.slider;
            const step = container.querySelector('[data-slide]')?.offsetWidth || 340;
            if (container.scrollLeft <= 20) {
                container.scrollTo({ left: container.scrollWidth, behavior: 'smooth' });
            } else {
                container.scrollBy({ left: -(step + 32), behavior: 'smooth' });
            }
        }
    }"
    class="relative w-full bg-white py-12 sm:py-16 select-none overflow-hidden"
>
    {{-- 1. JUDUL BANNER COKELAT GELAP DI ATAS --}}
    <div class="relative z-20 flex justify-center px-4 -mb-8 sm:-mb-10 lg:-mb-12 drop-shadow-[0_6px_12px_rgba(0,0,0,0.22)]">
        <div class="bg-[#2D1A0E] text-white px-7 sm:px-12 py-2.5 sm:py-3.5 text-center btn-wood-torn">
            <h2 class="font-display uppercase text-3xl sm:text-5xl lg:text-[52px] leading-[0.92] tracking-wide">
                WONDERLAND
            </h2>
            <p class="font-display uppercase text-lg sm:text-2xl lg:text-[26px] leading-none tracking-wider text-stone-100 mt-1">
                SUPPORTING FACILITIES
            </p>
        </div>
    </div>

    {{-- 2. BANNER PERKAMEN FULL-WIDTH DENGAN SLIDER 2 KARTU TENGAH + PEEK KIRI-KANAN --}}
    <div class="relative w-full py-30 sm:py-32 lg:py-60">
    {{-- Background Gambar Perkamen Utuh (100% Lebar & Tinggi Mengikuti Konten) --}}
    <img
        src="{{ asset('storage/image/support_facilities.webp') }}"
        alt=""
        class="absolute inset-0 w-full h-full object-fill pointer-events-none select-none drop-shadow-[0_10px_18px_rgba(0,0,0,0.18)]"
    >

    {{-- Tombol Panah Kiri («) --}}
    <button
        type="button"
        @click="scrollPrev()"
        aria-label="Fasilitas Sebelumnya"
        class="absolute left-2 sm:left-6 lg:left-10 top-1/2 -translate-y-1/2 z-30 p-2 text-white hover:text-amber-300 transition-transform duration-200 hover:-translate-x-1 active:scale-90 cursor-pointer drop-shadow-[0_3px_6px_rgba(0,0,0,0.85)]"
    >
        <svg class="w-7 h-7 sm:w-10 sm:h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="11 17 6 12 11 7"></polyline>
            <polyline points="18 17 13 12 18 7"></polyline>
        </svg>
    </button>

    {{-- Tombol Panah Kanan (») --}}
    <button
        type="button"
        @click="scrollNext()"
        aria-label="Fasilitas Berikutnya"
        class="absolute right-2 sm:right-6 lg:right-10 top-1/2 -translate-y-1/2 z-30 p-2 text-white hover:text-amber-300 transition-transform duration-200 hover:translate-x-1 active:scale-90 cursor-pointer drop-shadow-[0_3px_6px_rgba(0,0,0,0.85)]"
    >
        <svg class="w-7 h-7 sm:w-10 sm:h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="13 17 18 12 13 7"></polyline>
            <polyline points="6 17 11 12 6 7"></polyline>
        </svg>
    </button>

    {{-- Track Slider Horizontal (Tepat di Tengah Area Terang Perkamen) --}}
    <div
        x-ref="slider"
        class="relative z-10 flex items-start gap-5 sm:gap-8 lg:gap-10 overflow-x-auto scroll-smooth snap-x snap-mandatory px-[10%] sm:px-[11%] lg:px-[12%] no-scrollbar"
    >
        @forelse ($support as $facility)
            <div
                data-slide
                class="snap-center shrink-0 w-[82%] sm:w-[46%] lg:w-[46%] flex flex-col items-center group"
            >
                {{-- Foto Fasilitas dengan Pinggiran Sobek --}}
                <div class="w-full drop-shadow-[0_8px_14px_rgba(0,0,0,0.25)] transition-transform duration-300 group-hover:scale-[1.015]">
                    <div class="w-full aspect-[16/10] bg-stone-200 overflow-hidden service-photo-torn">
                        <img
                            src="{{ $facility->thumbnail ? asset('storage/' . $facility->thumbnail) : asset('storage/image/default-facility.webp') }}"
                            alt="{{ $facility->title ?? $facility->name }}"
                            onerror="this.src='{{ asset('storage/image/default-facility.webp') }}'"
                            class="w-full h-full object-cover object-center"
                        >
                    </div>
                </div>

                {{-- Label Nama Fasilitas (Kotak Cokelat Tua di Bawah Foto) --}}
                <div class="mt-3 sm:mt-4 bg-[#2D1A0E] text-white px-5 sm:px-7 py-1.5 sm:py-2 btn-wood-torn shadow-md">
                    <span class="font-display text-base sm:text-xl lg:text-[22px] tracking-wide leading-none block text-center">
                        {{ $facility->title ?? $facility->name }}
                    </span>
                </div>
            </div>
        @empty
            <div class="w-full text-center py-8 text-stone-700 font-display text-2xl">
                Belum ada data fasilitas pendukung.
            </div>
        @endforelse
    </div>
</div>
</section>
@endsection