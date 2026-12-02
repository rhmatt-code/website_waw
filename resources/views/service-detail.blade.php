@extends('layouts.public')

@section('title', $service->title . ' - Wonderland Adventure Waterpark')

@section('hero')
<section class="relative w-full bg-white select-none">

    {{-- 1. FOTO BANNER HERO FULL-WIDTH (TANPA TEKS DI TENGAH FOTO) --}}
    <div class="relative w-full h-[320px] sm:h-[420px] lg:h-[500px] overflow-hidden bg-stone-900">

        {{-- Shadow / Gradasi Gelap Lembut di Bagian Atas Agar Navbar Lebih Kontras --}}
        <div class="absolute inset-x-0 top-0 h-36 sm:h-48 lg:h-56 bg-gradient-to-b from-black/85 via-black/45 to-transparent pointer-events-none"></div>

        <img
            src="{{ $service->thumbnail ? asset('storage/' . $service->thumbnail) : asset('storage/image/hero-services.webp') }}"
            alt="{{ $service->title }}"
            onerror="this.src='{{ asset('storage/image/hero-services.webp') }}'"
            class="w-full h-full object-cover object-center"
        >

        {{-- Efek Pinggiran Sobek Kertas Putih di Bagian Bawah Foto --}}
        <div class="absolute inset-x-0 bottom-0 w-full h-4 sm:h-6 bg-white hero-bottom-torn"></div>
    </div>

    {{-- 2. BANNER PITA BIRU JUDUL LAYANAN (MENUMPUK DI GARIS SOBEKAN HERO) --}}
    <div class="relative z-20 flex justify-center px-4 -mt-7 sm:-mt-9 lg:-mt-10 drop-shadow-[0_10px_18px_rgba(0,0,0,0.32)]">
        <div class="bg-[#0855A1] text-white px-7 sm:px-12 lg:px-14 py-2.5 sm:py-3.5 service-title-banner">
            <h1 class="font-display uppercase text-3xl sm:text-5xl lg:text-[54px] leading-none tracking-wide text-center">
                {{ $service->title }}
            </h1>
        </div>
    </div>

</section>
@endsection

@section('content')
<section class="relative w-full bg-white pt-8 sm:pt-12 pb-16 sm:pb-24 select-none">
    <div class="max-w-[920px] mx-auto px-4 sm:px-8">
        
        {{-- 1. DESKRIPSI LAYANAN (RATA TENGAH) --}}
        <div class="max-w-[660px] mx-auto text-center text-stone-700 text-xs sm:text-sm lg:text-[15px] leading-relaxed space-y-3">
            {!! $service->description !!}
        </div>

        {{-- 2. DERETAN 5 IKON FASILITAS BIRU (#0855A1) --}}
        <div class="mt-9 sm:mt-12 mb-12 sm:mb-16 flex flex-wrap items-center justify-center gap-7 sm:gap-12 lg:gap-14 text-[#0855A1]">

            {{-- Ikon 1: Panggung / Entertainment --}}
            <div class="flex flex-col items-center gap-1.5 group" title="Panggung & Entertainment">
                <svg class="w-9 h-9 sm:w-11 sm:h-11 transition-transform duration-200 group-hover:scale-110" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M2 5v14h3v-5h14v5h3V5h-3v2H5V5H2zm5 4h10v3H7V9zm5 0.5c-.83 0-1.5.67-1.5 1.5s.67 1.5 1.5 1.5 1.5-.67 1.5-1.5-.67-1.5-1.5-1.5z"/>
                </svg>
            </div>

            {{-- Ikon 2: MC / Mikrofon --}}
            <div class="flex flex-col items-center gap-1.5 group" title="MC & Pemandu Acara">
                <svg class="w-9 h-9 sm:w-11 sm:h-11 transition-transform duration-200 group-hover:scale-110" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M16.5 3a4.5 4.5 0 0 0-4.14 6.26L4.2 17.42a1.5 1.5 0 0 0 0 2.12l.26.26a1.5 1.5 0 0 0 2.12 0l8.16-8.16A4.5 4.5 0 1 0 16.5 3zm-2.4 5.9 2-2 1.4 1.4-2 2-1.4-1.4z"/>
                </svg>
            </div>

            {{-- Ikon 3: Sound System / Speaker --}}
            <div class="flex flex-col items-center gap-1.5 group" title="Sound System">
                <svg class="w-9 h-9 sm:w-11 sm:h-11 transition-transform duration-200 group-hover:scale-110" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M6 2h12a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1zm6 3a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm0 6a4 4 0 1 0 0 8 4 4 0 0 0 0-8zm0 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4z"/>
                </svg>
            </div>

            {{-- Ikon 4: Tenda / Dekorasi --}}
            <div class="flex flex-col items-center gap-1.5 group" title="Tenda & Dekorasi">
                <svg class="w-9 h-9 sm:w-11 sm:h-11 transition-transform duration-200 group-hover:scale-110" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 3 2 19h7.5L12 13.5 14.5 19H22L12 3z"/>
                </svg>
            </div>

            {{-- Ikon 5: Konsumsi / Makanan & Minuman --}}
            <div class="flex flex-col items-center gap-1.5 group" title="Konsumsi">
                <svg class="w-9 h-9 sm:w-11 sm:h-11 transition-transform duration-200 group-hover:scale-110" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M16 4h3l.5-2H21l-.7 2.8H22L20.5 20h-4.8l-.6-8.5H16V4zM3 11.5C3 9.57 5.24 8 8 8s5 1.57 5 3.5H3zm0 2h10v1.5H3v-1.5zm0 3h10v1c0 1.38-1.12 2.5-2.5 2.5h-5C4.12 20 3 18.88 3 17.5v-1z"/>
                </svg>
            </div>

        </div>

        {{-- 3. GALERI FOTO KEGIATAN (2 KOLOM ATAS + ITEM GANJIL TERAKHIR DI TENGAH BAWAH) --}}
        @php
            // Mengambil foto dari relasi galleries jika ada, atau fallback ke array foto utama
            $galleryImages = isset($service->galleries) && $service->galleries->isNotEmpty()
                ? $service->galleries->pluck('image')->toArray()
                : array_filter([$service->image]);
        @endphp

        @if (count($galleryImages) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-8 lg:gap-10 max-w-[780px] mx-auto">
                @foreach ($galleryImages as $index => $photo)
                    @php
                        $isLastOdd = $loop->last && ($loop->count % 2 !== 0);
                    @endphp

                    <div class="{{ $isLastOdd ? 'sm:col-span-2 sm:w-[calc(50%-1rem)] lg:w-[calc(50%-1.25rem)] sm:mx-auto' : '' }}">
                        <div class="w-full drop-shadow-[0_10px_16px_rgba(0,0,0,0.22)] transition-transform duration-300 hover:scale-[1.02]">
                            <div class="w-full aspect-[16/10] bg-stone-200 overflow-hidden service-photo-torn">
                                <img
                                    src="{{ asset('storage/' . $photo) }}"
                                    alt="{{ $service->title }} - Foto {{ $index + 1 }}"
                                    onerror="this.src='{{ asset('storage/image/default-service.webp') }}'"
                                    class="w-full h-full object-cover object-center"
                                >
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- LAYANAN LAINNYA (JIKA ADA) --}}
        @if ($otherServices->isNotEmpty())
            <div class="mt-16 sm:mt-24 pt-12 border-t border-stone-200">
                <h3 class="font-display text-stone-950 uppercase text-3xl sm:text-4xl text-center mb-8 sm:mb-10">
                    Layanan Seru Lainnya
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach ($otherServices as $other)
                        <div class="parchment-torn service-card-torn p-6 sm:p-8 flex flex-col sm:flex-row items-center gap-5 drop-shadow-[0_6px_12px_rgba(0,0,0,0.12)]">
                            <img
                                src="{{ $other->thumbnail ? asset('storage/' . $other->thumbnail) : asset('storage/image/default-service.webp') }}"
                                alt="{{ $other->title }}"
                                class="w-full sm:w-40 aspect-[16/10] object-cover service-photo-torn shrink-0"
                            >
                            <div class="text-center sm:text-left flex-1">
                                <h4 class="font-display text-stone-950 uppercase text-2xl sm:text-3xl leading-none mb-2">
                                    {{ $other->title }}
                                </h4>
                                <p class="text-stone-700 text-xs sm:text-sm line-clamp-2 mb-4">
                                    {{ strip_tags($other->description) }}
                                </p>
                                <a
                                    href="{{ route('services.show', $other->slug) }}"
                                    class="inline-flex items-center justify-center bg-[#321E12] hover:bg-[#4A2D1B] text-white font-display text-lg px-6 py-1.5 btn-wood-torn transition-transform hover:scale-105"
                                >
                                    More Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>
@endsection
