@extends('layouts.public')

@section('title', 'WAW - Home')

@section('hero')
    <section class="relative w-full min-h-screen flex flex-col justify-between overflow-hidden bg-sky-900">
        <img
            src="{{ asset('storage/hero/hero-wonderland.jpg') }}"
            alt="Wonderland Adventure Waterpark"
            class="absolute inset-0 w-full h-full object-cover object-center select-none pointer-events-none"
        >
        <div class="absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-black/45 via-black/15 to-transparent pointer-events-none"></div>

        <div></div>
        <div class="relative z-20 w-full h-3 bg-gradient-to-r from-amber-200 via-amber-100 to-amber-200 border-t-2 border-amber-300/70"></div>
    </section>
@endsection

@section('content')
 <!-- HERO SLIDER PERKAMEN SECTION -->
    <section
        x-data="{
            activeSlide: 1,
            slides: [
                { subtitle: 'Wonderland Adventure Waterpark', titleLines: ['Promo Spesial', 'Liburan Keluarga'], ctaText: 'Buy Ticket', ctaUrl: '#buy-ticket' },
                { subtitle: 'Wonderland Adventure Waterpark', titleLines: ['Wahana Air Terbesar', 'di Karawang'], ctaText: 'Buy Ticket', ctaUrl: '#buy-ticket' },
                { subtitle: 'Wonderland Adventure Waterpark', titleLines: ['Serunya Petualangan', 'Bajak Laut'], ctaText: 'Buy Ticket', ctaUrl: '#buy-ticket' },
                { subtitle: 'Wonderland Adventure Waterpark', titleLines: ['Paket Rombongan', 'Sekolah & Perusahaan'], ctaText: 'Buy Ticket', ctaUrl: '#buy-ticket' },
                { subtitle: 'Wonderland Adventure Waterpark', titleLines: ['Nikmati Kolam Ombak', '& Gorilla Slide'], ctaText: 'Buy Ticket', ctaUrl: '#buy-ticket' },
                { subtitle: 'Wonderland Adventure Waterpark', titleLines: ['Member Tahunan', 'Berenang Sepuasnya'], ctaText: 'Buy Ticket', ctaUrl: '#buy-ticket' },
                { subtitle: 'Wonderland Adventure Waterpark', titleLines: ['Fasilitas Gazebo', '& Food Court Lengkap'], ctaText: 'Buy Ticket', ctaUrl: '#buy-ticket' },
                { subtitle: 'Wonderland Adventure Waterpark', titleLines: ['Buka Setiap Hari', 'Pukul 08.00 - 17.00'], ctaText: 'Buy Ticket', ctaUrl: '#buy-ticket' },
                { subtitle: 'Wonderland Adventure Waterpark', titleLines: ['Lokasi Strategis', 'di Galuh Mas Karawang'], ctaText: 'Buy Ticket', ctaUrl: '#buy-ticket' }
            ],
            prev() {
                this.activeSlide = (this.activeSlide === 0) ? this.slides.length - 1 : this.activeSlide - 1;
            },
            next() {
                this.activeSlide = (this.activeSlide === this.slides.length - 1) ? 0 : this.activeSlide + 1;
            }
        }"
        class="relative z-20 -mt-10 sm:-mt-14 w-full"
    >
        <div class="parchment-torn parchment-bg relative w-full py-14 sm:py-20 lg:py-24 overflow-hidden shadow-inner">

            <!-- ORNAMEN TONG KAYU KIRI -->
            <div class="scale-x-[-1] -mb-2 sm:-mb-8 hidden md:block absolute bottom-2 w-36 lg:w-52 xl:w-60 pointer-events-none select-none z-10 drop-shadow-[0_12px_16px_rgba(0,0,0,0.45)]">
                <img src="barrel.png" alt="Tong Kayu Bajak Laut" class="w-full h-auto object-contain">
            </div>

            <!-- ORNAMEN TONG KAYU KANAN -->
            <div class="transform scale-x-[1] -mb-2 sm:-mb-8 hidden md:block absolute right-0 bottom-2 w-36 lg:w-52 xl:w-60 pointer-events-none select-none z-10 drop-shadow-[0_12px_16px_rgba(0,0,0,0.45)] -scale-x-100">
                <img src="barrel.png" alt="Tong Kayu Bajak Laut" class="w-full h-auto object-contain">
            </div>

            <!-- KONTEN UTAMA & NAVIGASI PANAH -->
            <div class="relative z-20 max-w-6xl mx-auto px-4 sm:px-10 flex items-center justify-between">

                <button
                    @click="prev()"
                    type="button"
                    aria-label="Slide Sebelumnya"
                    class="group p-2 sm:p-3 text-white hover:text-[#0855A1] transition-transform duration-200 hover:-translate-x-1 focus:outline-none drop-shadow-[0_2px_4px_rgba(0,0,0,0.28)]"
                >
                    <svg class="w-10 h-10 sm:w-14 sm:h-14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="11 17 6 12 11 7"></polyline>
                        <polyline points="18 17 13 12 18 7"></polyline>
                    </svg>
                </button>

                <!-- Teks Slide Tengah (Diperbesar) -->
                <div class="font-display text-center px-2 sm:px-6 min-h-[280px] sm:min-h-[340px] flex flex-col items-center justify-center">
                    <template x-for="(slide, index) in slides" :key="index">
                        <div
                            x-show="activeSlide === index"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="flex flex-col items-center"
                        >
                            <!-- Subjudul -->
                            <p
                                x-text="slide.subtitle"
                                class="text-[#0855A1] text-2xl sm:text-3xl lg:text-[42px] tracking-normal mb-2 sm:mb-3"
                            ></p>

                            <!-- Judul Utama 2 Baris -->
                            <h2
                                class="text-[#0855A1] text-5xl sm:text-7xl lg:text-[136px] leading-[0.95] tracking-normal mb-7 sm:mb-9"
                            >
                                <span class="block" x-text="slide.titleLines[0]"></span>
                                <span class="block" x-text="slide.titleLines[1]"></span>
                            </h2>

                            <!-- Tombol CTA Biru "Buy Ticket" (Pakai font-display Burlesk & Diperbesar) -->
                            <a
                                :href="slide.ctaUrl"
                                class="font-display blue-brush-btn inline-flex items-center justify-center bg-[#0855A1] hover:bg-[#0A66C2] text-white text-3xl sm:text-4xl lg:text-[44px] px-10 sm:px-14 py-3 sm:py-4 shadow-lg transition-transform duration-200 hover:scale-105 active:scale-95"
                            >
                                <span x-text="slide.ctaText"></span>
                            </a>
                        </div>
                    </template>

                    <!-- INDIKATOR PAGINATION IKON TENGKORAK -->
                    <div class="flex items-center justify-center gap-2 sm:gap-3 mt-8 sm:mt-10" role="tablist" aria-label="Pilih Slide">
                        <template x-for="(slide, index) in slides" :key="index">
                            <button
                                @click="activeSlide = index"
                                type="button"
                                :aria-label="'Slide ' + (index + 1)"
                                :class="activeSlide === index ? 'text-[#0855A1] scale-125' : 'text-white hover:text-amber-100 opacity-95'"
                                class="transition-all duration-200 focus:outline-none drop-shadow-[0_1px_2px_rgba(0,0,0,0.3)]"
                            >
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C7.58 2 4 5.58 4 10c0 2.76 1.4 5.19 3.53 6.63V19c0 1.1.9 2 2 2h4.94c1.1 0 2-.9 2-2v-2.37C18.6 15.19 20 12.76 20 10c0-4.42-3.58-8-8-8zm-3 10.5c-.83 0-1.5-.67-1.5-1.5S8.17 9.5 9 9.5s1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm3 2.5l-1-1.5h2l-1 1.5zm3-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
                                </svg>
                            </button>
                        </template>
                    </div>
                </div>

                <button
                    @click="next()"
                    type="button"
                    aria-label="Slide Berikutnya"
                    class="group p-2 sm:p-3 text-white hover:text-[#0A66C2] transition-transform duration-200 hover:translate-x-1 focus:outline-none drop-shadow-[0_2px_4px_rgba(0,0,0,0.28)]"
                >
                    <svg class="w-10 h-10 sm:w-14 sm:h-14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="13 17 18 12 13 7"></polyline>
                        <polyline points="6 17 11 12 6 7"></polyline>
                    </svg>
                </button>

            </div>
        </div>
    </section>
    @php
    $ridesData = $ridefacility->map(function ($item) {
        $firstGallery = $item->galleries->first();
        $rawImage = $firstGallery?->image
            ?? $firstGallery?->photo
            ?? $firstGallery?->path
            ?? $firstGallery?->file
            ?? null;

        if ($rawImage) {
            $imageUrl = str_starts_with($rawImage, 'http')
                ? $rawImage
                : asset('storage/' . ltrim($rawImage, '/'));
        } else {
            $imageUrl = asset('images/rides/default.jpg');
        }

        return [
            'name'        => $item->title,
            'url'         => url('/rides/' . $item->slug),
            'image'       => $imageUrl,
            'description' => $item->description,
        ];
    })->values();

    if ($ridesData->isEmpty()) {
        $ridesData = collect([
            [
                'name'        => 'Volcano Waves',
                'url'         => '#volcano-waves',
                'image'       => asset('images/rides/volcano-waves.jpg'),
                'description' => 'Volcano Wave adalah Kolam Ombak seluas 30 x 40 m2 yang menghadirkan sensasi berenang layaknya di tengah ayunan ombak laut.',
            ],
        ]);
    }
@endphp

<!-- OUR RIDE FACILITIES SECTION -->
<section
    id="our-rides"
    x-data="{
        rides: @js($ridesData),
        activeIndex: 0,
        init() {
            if (this.rides.length >= 3) {
                this.activeIndex = Math.floor(this.rides.length / 2);
            }
        },
        get prevIndex() {
            return (this.activeIndex === 0) ? this.rides.length - 1 : this.activeIndex - 1;
        },
        get nextIndex() {
            return (this.activeIndex === this.rides.length - 1) ? 0 : this.activeIndex + 1;
        },
        prev() {
            this.activeIndex = this.prevIndex;
        },
        next() {
            this.activeIndex = this.nextIndex;
        }
    }"
    class="relative w-full -mt-10 sm:-mt-14 bg-white py-16 sm:py-24 overflow-hidden"
>
    <div class="max-w-[1360px] mx-auto px-4 sm:px-8">

        <!-- SECTION HEADER -->
        <div class="text-center mb-12 sm:mb-16">
            <h2
                class="font-display text-[#0855A1] text-5xl sm:text-7xl lg:text-[96px] leading-none tracking-normal mb-2"
            >
                Our Ride Facilities
            </h2>
            <p
                class="font-display text-[#0855A1] text-2xl sm:text-4xl lg:text-[54px] tracking-normal"
            >
                Rasakan Berbagai Wahana Seru di Wonderland
            </p>
        </div>

        <!-- 3-COLUMN SHOWCASE CAROUSEL -->
        <div class="relative flex items-center justify-center gap-4 sm:gap-7 lg:gap-10">

            <!-- 1. LEFT PREVIEW CARD -->
            <div
                x-show="rides.length > 1"
                @click="prev()"
                class="hidden md:block relative w-[26%] lg:w-[28%] aspect-[16/10] cursor-pointer group select-none shrink-0"
            >
                <div class="torn-photo-frame w-full h-full overflow-hidden bg-sky-100 shadow-md">
                    <img
                        :src="rides[prevIndex].image"
                        :alt="rides[prevIndex].name"
                        class="w-full h-full object-cover opacity-55 group-hover:opacity-75 group-hover:scale-105 transition-all duration-300"
                    >
                    <div class="absolute inset-0 bg-white/30 group-hover:bg-white/15 transition-colors"></div>
                </div>

                <button
                    type="button"
                    aria-label="Wahana Sebelumnya"
                    class="absolute left-4 lg:left-6 top-1/2 -translate-y-1/2 z-20 text-white group-hover:scale-110 group-hover:-translate-x-1 transition-all duration-200 drop-shadow-[0_2px_6px_rgba(0,0,0,0.45)] focus:outline-none"
                >
                    <svg class="w-10 h-10 lg:w-12 lg:h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="11 17 6 12 11 7"></polyline>
                        <polyline points="18 17 13 12 18 7"></polyline>
                    </svg>
                </button>
            </div>

            <!-- 2. CENTER ACTIVE CARD -->
            <div class="relative w-full md:w-[44%] lg:w-[42%] shrink-0 pb-8 sm:pb-10">
                <div class="torn-photo-frame relative w-full aspect-[16/10] overflow-hidden bg-sky-200 shadow-xl">
                    <img
                        :src="rides[activeIndex].image"
                        :alt="rides[activeIndex].name"
                        class="w-full h-full object-cover transition-all duration-500"
                    >
                </div>

                <button
                    x-show="rides.length > 1"
                    @click="prev()"
                    type="button"
                    aria-label="Sebelumnya"
                    class="md:hidden absolute left-2 top-[42%] -translate-y-1/2 z-20 p-2 rounded-full bg-black/35 text-white backdrop-blur-xs"
                >
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="11 17 6 12 11 7"></polyline>
                        <polyline points="18 17 13 12 18 7"></polyline>
                    </svg>
                </button>
                <button
                    x-show="rides.length > 1"
                    @click="next()"
                    type="button"
                    aria-label="Berikutnya"
                    class="md:hidden absolute right-2 top-[42%] -translate-y-1/2 z-20 p-2 rounded-full bg-white/80 text-[#0855A1] shadow"
                >
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="13 17 18 12 13 7"></polyline>
                        <polyline points="6 17 11 12 6 7"></polyline>
                    </svg>
                </button>

                <!-- Badge Oranye Judul Wahana -->
                <div class="absolute inset-x-0 bottom-0 z-20 flex justify-center px-4">
                    <div class="ride-title-badge bg-gradient-to-b from-[#FF9F1C] to-[#F5820D] px-9 sm:px-12 py-3 sm:py-4 shadow-lg">
                        <h3
                            x-text="rides[activeIndex].name"
                            class="font-display text-white text-4xl sm:text-5xl lg:text-[56px] leading-none tracking-normal text-center drop-shadow-[0_2px_2px_rgba(0,0,0,0.18)]"
                        ></h3>
                    </div>
                </div>
            </div>

            <!-- 3. RIGHT PREVIEW CARD -->
            <div
                x-show="rides.length > 1"
                @click="next()"
                class="hidden md:block relative w-[26%] lg:w-[28%] aspect-[16/10] cursor-pointer group select-none shrink-0"
            >
                <div class="torn-photo-frame w-full h-full overflow-hidden bg-sky-100 shadow-md">
                    <img
                        :src="rides[nextIndex].image"
                        :alt="rides[nextIndex].name"
                        class="w-full h-full object-cover opacity-55 group-hover:opacity-75 group-hover:scale-105 transition-all duration-300"
                    >
                    <div class="absolute inset-0 bg-white/30 group-hover:bg-white/15 transition-colors"></div>
                </div>

                <button
                    type="button"
                    aria-label="Wahana Berikutnya"
                    class="absolute right-4 lg:right-6 top-1/2 -translate-y-1/2 z-20 text-white group-hover:scale-110 group-hover:translate-x-1 transition-all duration-200 drop-shadow-[0_2px_6px_rgba(0,0,0,0.45)] focus:outline-none"
                >
                    <svg class="w-10 h-10 lg:w-12 lg:h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="13 17 18 12 13 7"></polyline>
                        <polyline points="6 17 11 12 6 7"></polyline>
                    </svg>
                </button>
            </div>

        </div>

        <!-- DESKRIPSI WAHANA AKTIF -->
        <div class="max-w-2xl mx-auto text-center mt-6 sm:mt-8 px-4">
            <p
                x-text="rides[activeIndex].description"
                class="text-stone-800 text-base sm:text-lg lg:text-[19px] leading-relaxed font-normal"
            ></p>
        </div>

        <!-- TOMBOL "MORE DETAIL" BIRU -->
        <div class="flex justify-center mt-7 sm:mt-9">
            <a
                :href="rides[activeIndex].url"
                class="font-display detail-brush-btn inline-flex items-center justify-center bg-[#0855A1] hover:bg-[#0A66C2] text-white text-2xl sm:text-3xl lg:text-[34px] px-9 sm:px-12 py-2.5 sm:py-3 shadow-md transition-transform duration-200 hover:scale-105 active:scale-95"
            >
                More Detail
            </a>
        </div>

        <!-- BOTTOM PAGINATION BAR -->
        <div x-show="rides.length > 1" class="flex items-center justify-center gap-2 sm:gap-2.5 mt-7 sm:mt-8" role="tablist" aria-label="Navigasi Wahana">
            <button
                @click="prev()"
                type="button"
                aria-label="Sebelumnya"
                class="p-1 text-[#0855A1] hover:text-[#FF9F1C] transition-transform duration-150 hover:-translate-x-0.5 focus:outline-none"
            >
                <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="11 17 6 12 11 7"></polyline>
                    <polyline points="18 17 13 12 18 7"></polyline>
                </svg>
            </button>

            <div class="flex items-center gap-1.5 sm:gap-2">
                <template x-for="(ride, index) in rides" :key="index">
                    <button
                        @click="activeIndex = index"
                        type="button"
                        :aria-label="'Pilih wahana ' + ride.name"
                        :class="activeIndex === index ? 'text-[#FF9F1C] scale-125' : 'text-[#0855A1] hover:text-[#0A66C2]'"
                        class="transition-all duration-200 focus:outline-none"
                    >
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C7.58 2 4 5.58 4 10c0 2.76 1.4 5.19 3.53 6.63V19c0 1.1.9 2 2 2h4.94c1.1 0 2-.9 2-2v-2.37C18.6 15.19 20 12.76 20 10c0-4.42-3.58-8-8-8zm-3 10.5c-.83 0-1.5-.67-1.5-1.5S8.17 9.5 9 9.5s1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm3 2.5l-1-1.5h2l-1 1.5zm3-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
                        </svg>
                    </button>
                </template>
            </div>

            <button
                @click="next()"
                type="button"
                aria-label="Berikutnya"
                class="p-1 text-[#0855A1] hover:text-[#FF9F1C] transition-transform duration-150 hover:translate-x-0.5 focus:outline-none"
            >
                <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="13 17 18 12 13 7"></polyline>
                    <polyline points="6 17 11 12 6 7"></polyline>
                </svg>
            </button>
        </div>

    </div>
</section>

    <!-- SVG FILTERS TERSEMBUNYI -->
    <svg class="hidden w-0 h-0" aria-hidden="true">
        <defs>
            <filter id="rough-paper-filter" x="-5%" y="-5%" width="110%" height="110%">
                <feTurbulence type="fractalNoise" baseFrequency="0.035" numOctaves="4" seed="12" result="noise" />
                <feDisplacementMap in="SourceGraphic" in2="noise" scale="14" xChannelSelector="R" yChannelSelector="G" />
            </filter>

            <filter id="photo-tear-filter" x="-4%" y="-4%" width="108%" height="108%">
                <feTurbulence type="fractalNoise" baseFrequency="0.06" numOctaves="3" seed="5" result="noise" />
                <feDisplacementMap in="SourceGraphic" in2="noise" scale="7" xChannelSelector="R" yChannelSelector="G" />
            </filter>
        </defs>
    </svg>

    <!-- EVENT & PACKAGES SECTION -->
<section id="events-packages" class="relative w-full h-auto bg-white overflow-x-clip py-4">

    <div class="rough-brush-edge h-auto -mx-4">
        <div class="navy-diagonal-shape bg-[#042C54] w-full h-auto pt-44 pb-80 sm:pt-48 sm:pb-64 lg:pt-52 lg:pb-72 px-4">

            <div class="max-w-[1220px] mx-auto px-4 sm:px-8">

                <!-- SUBJUDUL UTAMA ATAS -->
                <div class="text-center mb-16 sm:mb-24">
                    <h2 class="font-display text-[#FF9F1C] text-5xl sm:text-6xl lg:text-[84px] tracking-normal leading-[1.05]">
                        Rayakan Berbagai Kegiatan di Wonderland
                    </h2>
                </div>

                @forelse ($services as $service)
                    @php
                        // Pecah judul jadi 2 baris agar tampilan bertumpuk tetap terjaga
                        $words = explode(' ', trim($service->title ?? $service->name ?? 'Service Package'));
                        $mid = (int) ceil(count($words) / 2);
                        $line1 = implode(' ', array_slice($words, 0, $mid));
                        $line2 = implode(' ', array_slice($words, $mid));

                        // Ambil 3 foto pertama dari relasi galleries
                        $photos = $service->galleries->take(3)->map(function ($gallery) {
                            $raw = $gallery->image ?? $gallery->photo ?? $gallery->path ?? $gallery->file ?? null;
                            if (!$raw) {
                                return asset('images/events/default.jpg');
                            }
                            return str_starts_with($raw, 'http') ? $raw : asset('storage/' . ltrim($raw, '/'));
                        })->values();

                        $detailUrl = isset($service->slug)
                            ? url('/services/' . $service->slug)
                            : '#service-' . $service->id;

                        // Zigzag otomatis: item ganjil teks di kiri, item genap teks di kanan
                        $isReversed = $loop->even;
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-12 items-center gap-12 md:gap-8 {{ !$loop->last ? 'mb-28 sm:mb-36' : '' }}">

                        <!-- KOLOM TEKS -->
                        <div class="{{ $isReversed ? 'order-1 md:order-2 md:pl-6' : '' }} md:col-span-5 text-left">
                            <h3 class="font-display text-[#FF9F1C] text-[68px] sm:text-[84px] lg:text-[102px] uppercase leading-[0.85] tracking-normal mb-6">
                                <span class="block">{{ $line1 }}</span>
                                @if ($line2 !== '')
                                    <span class="block">{{ $line2 }}</span>
                                @endif
                            </h3>

                            <p class="text-white/95 text-lg sm:text-xl lg:text-[21px] leading-[1.6] mb-7 max-w-[480px] font-normal">
                                {{ $service->description }}
                            </p>

                            <a
                                href="{{ $detailUrl }}"
                                class="group inline-flex items-center gap-2.5 text-[#FF9F1C] hover:text-amber-300 transition-colors"
                            >
                                <span class="font-display text-4xl sm:text-[40px] tracking-normal">
                                    More Detail
                                </span>
                                <svg class="w-7 h-7 sm:w-8 sm:h-8 transition-transform duration-200 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="13 17 18 12 13 7"></polyline>
                                    <polyline points="6 17 11 12 6 7"></polyline>
                                </svg>
                            </a>
                        </div>

                        <!-- KOLOM KOLASE 3 FOTO -->
                        <div class="{{ $isReversed ? 'order-2 md:order-1 md:justify-start' : 'md:justify-end' }} md:col-span-7 flex justify-center">
                            <div class="relative w-full max-w-[600px] flex flex-col {{ $isReversed ? 'pb-6 md:pb-0' : '' }}">

                                @if (isset($photos[0]))
                                    <div class="collage-torn-edge relative z-10 w-[86%] sm:w-[82%] {{ $isReversed ? 'self-end sm:mr-6 rotate-2' : 'self-start -rotate-2' }} bg-white p-1.5 shadow-xl transition-transform duration-300 hover:rotate-0 hover:scale-[1.03] hover:z-40">
                                        <img src="{{ $photos[0] }}" alt="{{ $service->title ?? 'Service' }} 1" class="w-full aspect-[16/9] object-cover">
                                    </div>
                                @endif

                                @if (isset($photos[1]))
                                    <div class="collage-torn-edge relative z-20 w-[86%] sm:w-[82%] {{ $isReversed ? 'self-start -rotate-2' : 'self-end rotate-2' }} -mt-6 sm:-mt-10 bg-white p-1.5 shadow-2xl transition-transform duration-300 hover:rotate-0 hover:scale-[1.03] hover:z-40">
                                        <img src="{{ $photos[1] }}" alt="{{ $service->title ?? 'Service' }} 2" class="w-full aspect-[16/9] object-cover">
                                    </div>
                                @endif

                                @if (isset($photos[2]))
                                    <div class="collage-torn-edge relative z-30 w-[86%] sm:w-[82%] self-center {{ $isReversed ? 'rotate-1' : 'sm:mr-6 -rotate-1' }} -mt-6 sm:-mt-10 bg-white p-1.5 shadow-2xl transition-transform duration-300 hover:rotate-0 hover:scale-[1.03] hover:z-40">
                                        <img src="{{ $photos[2] }}" alt="{{ $service->title ?? 'Service' }} 3" class="w-full aspect-[16/9] object-cover">
                                    </div>
                                @endif

                            </div>
                        </div>

                    </div>
                @empty
                    <div class="text-center text-white/80 py-10">
                        Belum ada data layanan yang tersedia.
                    </div>
                @endforelse

            </div>
        </div>
    </div>

</section>
    <!-- SOCIAL MEDIA & PAYMENT SECTION -->
    <section id="social-payment" class="relative w-full bg-white pt-10 sm:pt-14 pb-16 sm:pb-24 overflow-hidden">

        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">

            <!-- Judul 2 Baris (Diperbesar) -->
            <h2
                class="font-display text-[#0855A1] uppercase tracking-normal leading-[1.05] mb-6 sm:mb-8"
            >
                <span class="block text-2xl sm:text-3xl lg:text-[40px]">
                    YUK JANGAN LUPA IKUTI SOCIAL MEDIA WONDERLAND DAN
                </span>
                <span class="block text-4xl sm:text-5xl lg:text-[58px] mt-1">
                    DAPATKAN BERBAGAI PROMO MENARIK
                </span>
            </h2>

            <div class="relative max-w-[540px] mx-auto select-none">
                <img
                    src="{{ asset('storage/image/sosmedimages.png') }}"
                    alt="Ikuti Social Media Wonderland"
                    class="w-full h-auto object-contain mx-auto pointer-events-none"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                >
                <div style="display: none;" class="scroll-parchment-fallback relative mx-auto w-[85%] h-28 sm:h-32 rounded-xl border-x-[14px] border-[#C69753] shadow-md"></div>

                <div class="absolute inset-0 flex items-center justify-center gap-5 sm:gap-7 px-16 sm:px-24">
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram Wonderland Adventure Waterpark" class="group p-1.5 text-stone-950 hover:text-[#0855A1] transition-transform duration-200 hover:scale-115 active:scale-95">
                        <svg class="w-10 h-10 sm:w-12 sm:h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook Wonderland Adventure Waterpark" class="group p-1.5 text-stone-950 hover:text-[#0855A1] transition-transform duration-200 hover:scale-115 active:scale-95">
                        <svg class="w-10 h-10 sm:w-12 sm:h-12" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h7v-7h-2v-3h2V8.5C12 6.57 13.57 5 15.5 5H18v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v7h4c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/>
                        </svg>
                    </a>
                    <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" aria-label="TikTok Wonderland Adventure Waterpark" class="group p-1.5 text-stone-950 hover:text-[#0855A1] transition-transform duration-200 hover:scale-115 active:scale-95">
                        <svg class="w-10 h-10 sm:w-12 sm:h-12" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2.3 7.6c-.9 0-1.8-.3-2.5-.8v4.3c0 2.2-1.8 4-4 4s-4-1.8-4-4 1.8-4 4-4c.2 0 .4 0 .6.1v2.1c-.2-.1-.4-.1-.6-.1-1.1 0-1.9.9-1.9 1.9s.9 1.9 1.9 1.9 1.9-.9 1.9-1.9V5.8h2.1c.2 1.5 1.4 2.7 2.9 2.8v2h-.4z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="w-full my-10 sm:my-14">
            <div class="gray-brush-divider w-full h-5 sm:h-7 bg-stone-200/80"></div>
        </div>

        <!-- METODE PEMBAYARAN (Diperbesar) -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">

            <h3
                class="font-display text-[#0855A1] text-4xl sm:text-5xl lg:text-[58px] uppercase tracking-normal leading-none mb-8 sm:mb-10"
            >
                METODE PEMBAYARAN
            </h3>

            <!-- Baris 1 -->
            <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-3.5 mb-2.5 sm:mb-3.5">
                <div class="w-[100px] sm:w-[116px] h-[52px] sm:h-[60px] rounded-lg bg-[#E62129] flex items-center justify-center px-3 shadow-xs">
                    <span class="text-white font-black tracking-widest text-base sm:text-lg border-2 border-white/80 px-1.5 py-0.5 leading-none">QRIS</span>
                </div>
                <div class="w-[100px] sm:w-[116px] h-[52px] sm:h-[60px] rounded-lg bg-[#005CAA] flex items-center justify-center px-3 shadow-xs">
                    <span class="text-white font-black italic tracking-tight text-lg sm:text-xl">BCA</span>
                </div>
                <div class="w-[100px] sm:w-[116px] h-[52px] sm:h-[60px] rounded-lg bg-[#00AED6] flex items-center justify-center gap-1.5 px-3 shadow-xs">
                    <span class="w-3.5 h-3.5 rounded-full bg-white inline-block shrink-0"></span>
                    <span class="text-white font-bold tracking-tight text-base sm:text-lg">gopay</span>
                </div>
                <div class="w-[100px] sm:w-[116px] h-[52px] sm:h-[60px] rounded-lg bg-[#00529C] flex items-center justify-center gap-1 px-2.5 shadow-xs">
                    <span class="border border-white text-white font-bold text-[10px] px-1 leading-tight">BRI</span>
                    <span class="text-white font-extrabold tracking-tight text-xs sm:text-sm">BANK BRI</span>
                </div>
                <div class="w-[100px] sm:w-[116px] h-[52px] sm:h-[60px] rounded-lg bg-[#790008] flex items-center justify-center gap-1 px-2 shadow-xs">
                    <span class="text-red-400 font-black text-xs">❯</span>
                    <span class="text-white font-bold tracking-tight text-[11px] sm:text-xs">CIMB NIAGA</span>
                </div>
                <div class="w-[100px] sm:w-[116px] h-[52px] sm:h-[60px] rounded-lg bg-[#1A1F71] flex items-center justify-center px-3 shadow-xs">
                    <span class="text-white font-black italic tracking-wider text-lg sm:text-xl">VISA</span>
                </div>
            </div>

            <!-- Baris 2 -->
            <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-3.5">
                <div class="w-[100px] sm:w-[116px] h-[52px] sm:h-[60px] rounded-lg bg-[#003D79] flex flex-col items-center justify-center px-3 shadow-xs">
                    <span class="w-10 h-1 bg-amber-400 rounded-full mb-0.5 self-end"></span>
                    <span class="text-white font-bold tracking-tight text-base sm:text-lg leading-none">mandiri</span>
                </div>
                <div class="w-[100px] sm:w-[116px] h-[52px] sm:h-[60px] rounded-lg bg-[#78BE20] flex items-center justify-center px-2.5 shadow-xs">
                    <span class="text-stone-800 font-bold tracking-tight text-[11px] sm:text-xs">Permata<span class="font-normal">Bank</span></span>
                </div>
                <div class="w-[100px] sm:w-[116px] h-[52px] sm:h-[60px] rounded-lg bg-[#FF5F00] flex flex-col items-center justify-center px-3 shadow-xs">
                    <div class="flex items-center -space-x-2">
                        <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-[#EB001B]"></span>
                        <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-[#F79E1B]/90"></span>
                    </div>
                    <span class="text-white text-[9px] font-semibold tracking-tight mt-0.5">mastercard</span>
                </div>
                <div class="w-[100px] sm:w-[116px] h-[52px] sm:h-[60px] rounded-lg bg-[#006677] flex items-center justify-center gap-1 px-3 shadow-xs">
                    <span class="text-orange-400 font-black text-sm">❖</span>
                    <span class="text-white font-black tracking-wide text-base sm:text-lg">BNI</span>
                </div>
            </div>

        </div>
    </section>
@endsection