@extends('layouts.public')

@section('title', 'WAW - Home')

@section('hero')
    <!-- HERO SECTION: OUR RIDE FACILITIES -->
    <section class="relative w-full min-h-[78vh] lg:min-h-[88vh] flex items-center overflow-hidden bg-[#042C54]">

        <!-- 1. Background Banner Image (Karakter Bajak Laut & Seluncuran) -->
        <img
            src="{{ asset('storage/hero/hero-rides.png') }}"
            alt="Our Ride Facilities Wonderland Adventure Waterpark"
            class="absolute inset-0 w-full h-full object-cover object-center select-none pointer-events-none"
        >

        <!-- 2. Overlay Gradient Gelap (Atas untuk kontras Navbar, Kiri-Bawah untuk kontras Teks Judul) -->
        <div class="absolute inset-x-0 top-0 h-44 bg-gradient-to-b from-[#041E3A]/85 via-[#041E3A]/40 to-transparent pointer-events-none"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#032342]/75 via-[#032342]/25 to-transparent pointer-events-none"></div>
        <div class="absolute inset-x-0 bottom-0 h-48 bg-gradient-to-t from-[#021A33]/90 via-[#021A33]/40 to-transparent pointer-events-none"></div>

        <!-- 3. Teks Judul & Subjudul di Sisi Kiri Bawah -->
        <div class="relative z-20 w-full max-w-[1400px] mx-auto px-6 sm:px-10 lg:px-14 pt-36 pb-20 lg:pt-44 lg:pb-24">
            <div class="max-w-2xl text-left">
                <h1 class="font-display text-white text-6xl sm:text-7xl lg:text-[96px] leading-[0.95] tracking-normal nav-text-shadow mb-3 sm:mb-4">
                    Our Ride Facilities
                </h1>
                <p class="font-display text-white text-2xl sm:text-3xl lg:text-[40px] leading-tight tracking-normal nav-text-shadow">
                    Rasakan Berbagai Wahana Seru di Wonderland
                </p>
            </div>
        </div>

        <!-- 4. Efek Pinggiran Kertas Sobek Putih di Bawah -->
        <div class="hero-bottom-torn absolute inset-x-0 -bottom-1 z-20 w-full h-8 sm:h-12 bg-white pointer-events-none"></div>

    </section>
@endsection

@section('content')
<section x-data="{ modal: null, slide: 0 }" @keydown.escape.window="modal = null" class="bg-white py-14 sm:py-20">
    <div class="max-w-[1140px] mx-auto px-5 sm:px-10">

        {{-- GRID DAFTAR WAHANA --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 lg:gap-x-14 gap-y-14 sm:gap-y-16">
            @forelse ($rides as $ride)
                <div
                    @click="modal = {{ Js::from([
                        'title'       => $ride->title,
                        'description' => $ride->description,
                        'type'        => $ride->rideType?->name ?? 'All Ages',
                        'regulations' => $ride->regulations ?? '',
                        'photos'      => $ride->galleries->pluck('image')->map(fn($img) => asset('storage/' . $img))->values(),
                    ]) }}; slide = 0"
                    class="relative w-full pb-6 cursor-pointer group select-none {{ $loop->last && $loop->odd ? 'md:col-span-2 md:w-[calc(50%-1.75rem)] md:mx-auto' : '' }}"
                >
                    {{-- Foto Wahana --}}
                    <div class="torn-photo-frame relative w-full aspect-[16/10] overflow-hidden bg-sky-100 shadow-lg">
                        <img
                            src="{{ $ride->cover_url }}"
                            alt="{{ $ride->title }}"
                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                        >
                    </div>

                    {{-- Badge Judul Biru Tua --}}
                    <div class="absolute inset-x-0 bottom-0 z-20 flex justify-center px-3">
                        <div class="blue-brush-btn bg-[#064A8E] group-hover:bg-[#0855A1] px-7 sm:px-10 py-2 sm:py-2.5 shadow-lg transition-transform duration-200 group-hover:scale-105">
                            <h2 class="font-display text-white text-3xl sm:text-4xl lg:text-[42px] leading-none text-center">
                                {{ $ride->title }}
                            </h2>
                        </div>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 text-center text-stone-500 py-12 text-lg">
                    Belum ada data wahana yang tersedia.
                </div>
            @endforelse
        </div>

    </div>

    {{-- MODAL POP-UP PERKAMEN --}}
    <div x-show="modal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-black/75 overflow-y-auto">
        <div @click="modal = null" class="fixed inset-0"></div>

        <template x-if="modal">
            <div class="parchment-torn parchment-bg relative z-10 w-full max-w-[740px] my-auto px-6 sm:px-12 pt-11 pb-12 sm:pt-14 sm:pb-14 text-stone-950 shadow-2xl">
                <img src="{{ asset('storage/background-kertas.png') }}" alt="" onerror="this.style.display='none'" class="absolute inset-0 w-full h-full object-cover opacity-85 pointer-events-none">

                <div class="relative z-10">
                    {{-- Tombol Close (X) --}}
                    <button @click="modal = null" type="button" class="absolute -top-5 -right-1 sm:-top-7 sm:-right-4 p-1.5 text-white hover:text-amber-200 text-3xl font-bold leading-none drop-shadow">
                        &times;
                    </button>

                    {{-- Slider Foto --}}
                    <div class="relative flex items-center justify-center my-2 sm:my-3">
                        <button
                            x-show="modal.photos.length > 1"
                            @click="slide = (slide - 1 + modal.photos.length) % modal.photos.length"
                            type="button"
                            class="absolute -left-4 sm:-left-8 z-20 p-1.5 text-white hover:text-amber-200 text-4xl font-bold drop-shadow"
                        >&laquo;</button>

                        <div class="torn-photo-frame w-full max-w-[540px] aspect-[16/10] overflow-hidden bg-stone-200 shadow-md">
                            <img :src="modal.photos[slide]" :alt="modal.title" class="w-full h-full object-cover">
                        </div>

                        <button
                            x-show="modal.photos.length > 1"
                            @click="slide = (slide + 1) % modal.photos.length"
                            type="button"
                            class="absolute -right-4 sm:-right-8 z-20 p-1.5 text-white hover:text-amber-200 text-4xl font-bold drop-shadow"
                        >&raquo;</button>
                    </div>

                    {{-- Judul & Deskripsi --}}
                    <h3 x-text="modal.title" class="font-display text-stone-950 text-4xl sm:text-5xl lg:text-[58px] leading-none text-center mt-4 mb-3"></h3>
                    <p x-text="modal.description" class="font-sans text-stone-900 text-xs sm:text-sm lg:text-[15px] leading-relaxed text-justify max-w-[540px] mx-auto mb-5"></p>

                    {{-- Regulasi & Rides Type --}}
                    <div class="max-w-[540px] mx-auto">
                        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 mb-2">
                            <h4 class="font-display text-stone-950 text-2xl sm:text-[28px] leading-none">Regulasi Wahana :</h4>
                            <div class="font-display text-stone-950 text-3xl sm:text-[34px] leading-none">
                                Rides Type: <span x-text="modal.type"></span>
                            </div>
                        </div>

                        <div
                            x-show="modal.regulations"
                            x-html="modal.regulations"
                            class="font-sans text-stone-900 text-xs sm:text-sm lg:text-[15px] leading-relaxed [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:space-y-1 [&_ol]:list-decimal [&_ol]:pl-5 [&_ol]:space-y-1"
                        ></div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</section>

{{-- SECTION CTA: YUK PESAN TIKET DISINI --}}
<section class="relative w-full bg-white pt-6 sm:pt-12 overflow-hidden select-none">

    {{-- 1. BANNER GULUNGAN PERKAMEN (TOMBOL PESAN TIKET) --}}
    <div class="relative z-30 flex justify-center px-4">
        <a
            href="#buy-ticket"
            class="group relative inline-flex items-center justify-center w-full max-w-[340px] sm:max-w-[460px] lg:max-w-[520px] transition-transform duration-200 hover:scale-105 active:scale-95"
        >
            <img
                src="{{ asset('storage/image/scroll1.webp') }}"
                alt="Yuk Pesan Tiket Disini"
                class="w-full h-auto object-contain drop-shadow-[0_10px_18px_rgba(0,0,0,0.22)]"
            >
            <span class="font-display absolute inset-0 flex items-center justify-center text-stone-950 text-3xl sm:text-4xl lg:text-[52px] tracking-normal text-center px-10 leading-none group-hover:text-[#0855A1] transition-colors">
                Yuk Pesan Tiket Disini
            </span>
        </a>
    </div>

    {{-- 2. AREA PASIR PANTAI, MASKOT & SPEECH BUBBLE --}}
    <div class="relative w-full -mt-4 sm:-mt-8 pt-10 sm:pt-16 pb-10 sm:pb-12">

    {{-- Background Hamparan Pasir Pantai (Full Width + Fade Lembut di Atas) --}}
    <div class="absolute inset-x-0 bottom-0 w-full h-[76%] sm:h-[78%] pointer-events-none">
        <img
            src="{{ asset('storage/image/sand.webp') }}"
            alt=""
            onerror="this.style.display='none'"
            class="w-full h-full object-cover object-top"
            style="-webkit-mask-image: linear-gradient(to bottom, transparent 0%, black 24%, black 100%); mask-image: linear-gradient(to bottom, transparent 0%, black 24%, black 100%);"
        >
    </div>

    {{-- Kontainer Maskot & Bubble --}}
    <div class="relative z-10 max-w-[1160px] mx-auto px-3 sm:px-8 grid grid-cols-12 items-end">

        {{-- KIRI: Maskot Laki-Laki (waw.webp) + Bubble Atas --}}
        <div class="col-span-6 relative flex items-end justify-start sm:justify-center md:justify-start">
            <img
                src="{{ asset('storage/image/waw.webp') }}"
                alt="Maskot Bajak Laut Wonderland"
                class="w-28 sm:w-52 md:w-64 lg:w-[300px] shrink-0 h-auto object-contain relative z-10 translate-y-3 sm:translate-y-5 drop-shadow-[0_8px_12px_rgba(0,0,0,0.18)]"
            >

            {{-- Speech Bubble Kiri (Sudut Kiri-Bawah Lancip Menyatu) --}}
            <div class="relative z-20 -ml-3 sm:-ml-7 md:-ml-9 mb-11 sm:mb-24 lg:mb-32 bg-gradient-to-b from-white to-stone-100 rounded-2xl sm:rounded-[26px] rounded-bl-[4px] sm:rounded-bl-[6px] px-3 sm:px-6 lg:px-7 py-2 sm:py-3.5 shadow-[0_8px_20px_rgba(0,0,0,0.12)] border border-white">
                <p class="font-display text-[#064A8E] text-[15px] sm:text-2xl md:text-3xl lg:text-[34px] leading-[1.05] text-center whitespace-nowrap">
                    Yuk Berpetualang di<br>Wonderland !
                </p>
            </div>
        </div>

        {{-- KANAN: Bubble Bawah + Maskot Perempuan (wawa.webp) --}}
        <div class="col-span-6 relative flex items-end justify-end sm:justify-center md:justify-end pr-1 sm:pr-4">
            {{-- Speech Bubble Kanan (Sudut Kanan-Atas Lancip Menyatu) --}}
            <div class="relative z-20 -mr-2 sm:-mr-6 md:-mr-8 mb-3 sm:mb-10 lg:mb-14 bg-gradient-to-b from-white to-stone-100 rounded-2xl sm:rounded-[26px] rounded-tr-[4px] sm:rounded-tr-[6px] px-3 sm:px-6 lg:px-7 py-2 sm:py-3.5 shadow-[0_8px_20px_rgba(0,0,0,0.12)] border border-white">
                <p class="font-display text-[#064A8E] text-[15px] sm:text-2xl md:text-3xl lg:text-[34px] leading-[1.05] text-center whitespace-nowrap">
                    Kita Tunggu<br>Kedatangan Kamu!
                </p>
            </div>

            <img
                src="{{ asset('storage/image/wawa.webp') }}"
                alt="Maskot Bajak Laut Perempuan Wonderland"
                class="w-32 sm:w-60 md:w-72 lg:w-[360px] shrink-0 h-auto object-contain relative z-10 translate-y-3 sm:translate-y-5 drop-shadow-[0_8px_14px_rgba(0,0,0,0.2)]"
            >
        </div>

    </div>
</div>

</section>
@endsection