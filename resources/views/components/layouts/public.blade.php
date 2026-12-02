<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Admin WAW' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    <!-- Google Fonts: Plus Jakarta Sans untuk teks paragraf & dropdown -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS & Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @font-face {
            font-family: 'Burlesk';
            src: url('{{ asset('storage/font/Burlesk-Regular.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }

        .nav-text-shadow {
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.45), 0 1px 2px rgba(0, 0, 0, 0.6);
        }

        .brush-btn {
            clip-path: polygon(
                1% 6%, 14% 2%, 32% 4%, 51% 1%, 74% 3%, 98% 2%,
                99% 24%, 97% 52%, 99% 81%, 97% 96%,
                78% 98%, 55% 95%, 31% 99%, 12% 96%, 2% 98%,
                0% 72%, 2% 43%, 0% 19%
            );
        }

        .parchment-torn {
            clip-path: polygon(
                0% 3%, 4% 1%, 9% 3%, 14% 1.5%, 19% 3.5%, 25% 1%, 31% 3%, 37% 1.2%, 43% 3%, 49% 1.5%,
                55% 3.2%, 61% 1%, 67% 3%, 73% 1.5%, 79% 3.2%, 85% 1%, 91% 2.8%, 96% 1.2%, 100% 3%,
                100% 96%, 95% 98.5%, 89% 96.5%, 83% 99%, 77% 96.5%, 71% 98.5%, 65% 96%, 59% 98.8%, 53% 96.5%,
                47% 99%, 41% 96.2%, 35% 98.5%, 29% 96.5%, 23% 98.8%, 17% 96%, 11% 98.5%, 5% 96.5%, 0% 98%
            );
        }

        .parchment-bg {
            background-color: #E7CE9E;
            background-image:
                radial-gradient(ellipse at center, rgba(255, 248, 231, 0.55) 0%, rgba(196, 154, 94, 0.45) 75%, rgba(148, 106, 52, 0.65) 100%),
                repeating-linear-gradient(45deg, rgba(160, 120, 65, 0.04) 0px, rgba(160, 120, 65, 0.04) 2px, transparent 2px, transparent 6px);
        }

        .blue-brush-btn {
            clip-path: polygon(
                2% 4%, 18% 1%, 41% 3%, 67% 1%, 96% 3%, 99% 18%,
                97% 48%, 99% 79%, 96% 97%, 72% 99%, 44% 96%, 17% 99%,
                2% 96%, 0% 74%, 2% 44%, 0% 18%
            );
        }

        .torn-photo-frame {
            clip-path: polygon(
                0% 1.5%, 6% 0.2%, 14% 1.8%, 23% 0.4%, 34% 1.6%, 45% 0.2%, 57% 1.7%, 68% 0.3%, 79% 1.5%, 90% 0.2%, 98% 1.4%, 100% 0.5%,
                99.2% 14%, 100% 29%, 99% 46%, 100% 63%, 99.1% 81%, 100% 97%,
                93% 99.4%, 82% 98.2%, 70% 99.6%, 58% 98.3%, 46% 99.5%, 33% 98.1%, 21% 99.6%, 10% 98.4%, 2% 99.5%, 0% 98%,
                0.8% 82%, 0% 65%, 0.9% 48%, 0% 31%, 0.7% 15%
            );
        }

        .ride-title-badge {
            clip-path: polygon(
                1% 6%, 24% 1%, 52% 3%, 79% 0%, 99% 4%,
                97.5% 48%, 99% 95%,
                76% 99%, 48% 96%, 21% 100%, 0% 96%,
                1.5% 51%
            );
        }

        .detail-brush-btn {
            clip-path: polygon(
                1% 5%, 22% 1%, 48% 4%, 76% 0%, 99% 4%,
                98% 49%, 99% 96%,
                74% 99%, 46% 96%, 19% 100%, 1% 95%,
                2% 50%
            );
        }

        .rough-brush-edge {
            filter: url(#rough-paper-filter);
        }

        .navy-diagonal-shape {
            clip-path: polygon(
                /* Sisi atas (maksimal potongan 55px di kiri, naik ke 2px di kanan) */
                0% 55px,
                4% 49px, 8% 53px, 13% 44px, 18% 48px, 23% 39px, 28% 42px, 34% 33px,
                39% 36px, 45% 27px, 51% 31px, 57% 21px, 63% 25px, 69% 15px, 75% 19px,
                81% 10px, 87% 13px, 93% 4px, 97% 7px, 100% 2px,

                /* Sisi bawah (maksimal potongan hanya 100px di kanan, turun ke 6px di kiri) */
                100% calc(100% - 100px),
                96% calc(100% - 93px), 91% calc(100% - 95px), 86% calc(100% - 86px), 81% calc(100% - 88px),
                75% calc(100% - 77px), 70% calc(100% - 79px), 64% calc(100% - 67px), 58% calc(100% - 70px),
                52% calc(100% - 58px), 46% calc(100% - 60px), 40% calc(100% - 47px), 34% calc(100% - 50px),
                28% calc(100% - 37px), 22% calc(100% - 39px), 16% calc(100% - 26px), 11% calc(100% - 28px),
                5% calc(100% - 14px), 2% calc(100% - 17px), 0% calc(100% - 6px)
            );
        }

        /* Di desktop (layar lebar), kemiringan diperdalam agar proporsional */
        @media (min-width: 768px) {
            .navy-diagonal-shape {
                clip-path: polygon(
                    0% 85px,
                    4% 76px, 8% 82px, 13% 68px, 18% 74px, 23% 60px, 28% 65px, 34% 51px,
                    39% 56px, 45% 41px, 51% 48px, 57% 32px, 63% 39px, 69% 24px, 75% 29px,
                    81% 15px, 87% 20px, 93% 6px, 97% 10px, 100% 3px,

                    100% calc(100% - 160px),
                    96% calc(100% - 148px), 91% calc(100% - 152px), 86% calc(100% - 137px), 81% calc(100% - 141px),
                    75% calc(100% - 123px), 70% calc(100% - 127px), 64% calc(100% - 108px), 58% calc(100% - 112px),
                    52% calc(100% - 92px), 46% calc(100% - 96px), 40% calc(100% - 76px), 34% calc(100% - 80px),
                    28% calc(100% - 59px), 22% calc(100% - 63px), 16% calc(100% - 41px), 11% calc(100% - 45px),
                    5% calc(100% - 23px), 2% calc(100% - 27px), 0% calc(100% - 10px)
                );
            }
        }

        .photo-rough-frame {
            filter: url(#photo-tear-filter);
        }

        .collage-torn-edge {
            clip-path: polygon(
                0% 1%, 12% 0.2%, 28% 1.2%, 45% 0.3%, 63% 1.1%, 81% 0.2%, 96% 1%, 100% 0.5%,
                99.4% 22%, 100% 48%, 99.3% 75%, 100% 98.5%,
                88% 99.6%, 71% 98.7%, 53% 99.7%, 35% 98.8%, 17% 99.6%, 3% 98.8%, 0% 99.5%,
                0.6% 76%, 0% 50%, 0.5% 24%
            );
        }

        .gray-brush-divider {
            clip-path: polygon(
                0% 35%, 6% 20%, 14% 38%, 23% 18%, 34% 35%, 46% 15%, 58% 36%, 70% 18%, 82% 35%, 92% 16%, 100% 32%,
                100% 72%, 91% 88%, 80% 68%, 68% 86%, 55% 66%, 43% 88%, 31% 68%, 19% 86%, 8% 66%, 0% 82%
            );
        }

        .scroll-parchment-fallback {
            background-color: #E5C893;
            background-image: radial-gradient(ellipse at center, rgba(255, 248, 231, 0.5) 0%, rgba(186, 141, 79, 0.55) 100%);
        }

        .footer-parchment-torn {
            clip-path: polygon(
                0% 3.2%, 3% 1.8%, 7% 3.5%, 12% 1.5%, 17% 3.2%, 22% 1.2%, 28% 3.0%, 34% 1.4%, 40% 3.3%, 46% 1.1%,
                52% 2.9%, 58% 1.3%, 64% 3.1%, 70% 1.2%, 76% 2.8%, 82% 1.4%, 88% 3.0%, 94% 1.1%, 98% 2.5%, 100% 1.5%,
                100% 100%, 0% 100%
            );
        }

        .footer-parchment-bg {
            background-color: #E6CD9C;
            background-image:
                radial-gradient(ellipse at center, rgba(255, 248, 232, 0.58) 0%, rgba(198, 157, 98, 0.45) 72%, rgba(145, 102, 48, 0.68) 100%),
                repeating-linear-gradient(-35deg, rgba(155, 114, 58, 0.04) 0px, rgba(155, 114, 58, 0.04) 2px, transparent 2px, transparent 7px);
        }

        .footer-blue-brush {
            clip-path: polygon(
                2% 5%, 19% 1%, 43% 4%, 69% 0%, 97% 3%, 99% 21%,
                97% 51%, 99% 82%, 96% 97%, 71% 99%, 44% 96%, 16% 99%,
                2% 96%, 0% 72%, 2% 42%, 0% 17%
            );
        }

        .black-brush-line {
            clip-path: polygon(
                0% 45%, 8% 20%, 21% 35%, 36% 15%, 52% 30%, 68% 12%, 84% 28%, 95% 18%, 100% 40%,
                96% 78%, 81% 65%, 64% 85%, 47% 68%, 31% 88%, 15% 70%, 3% 82%
            );
        }
        
        .hero-bottom-torn {
            clip-path: polygon(
                0% 45%, 4% 25%, 9% 42%, 14% 20%, 20% 38%, 26% 18%, 32% 40%, 38% 22%, 44% 38%, 50% 18%,
                56% 40%, 62% 20%, 68% 36%, 74% 18%, 80% 42%, 86% 22%, 92% 38%, 97% 20%, 100% 35%,
                100% 100%, 0% 100%
            );
        }

        /* Efek sobekan pinggiran foto kiri */
        .service-photo-torn {
            clip-path: polygon(
                0% 1%, 6% 2.5%, 14% 0.8%, 22% 2%, 31% 0.5%, 40% 2.2%, 50% 1%, 60% 2.4%,
                70% 0.8%, 80% 2%, 90% 1%, 99.2% 2%,
                98.5% 15%, 99.6% 30%, 98.2% 48%, 99.5% 66%, 98.4% 84%, 99.8% 98.5%,
                90% 99.5%, 78% 98%, 65% 99.4%, 52% 98.2%, 38% 99.5%, 24% 98%, 10% 99.2%, 0.5% 98%,
                1.5% 82%, 0.4% 64%, 1.6% 45%, 0.5% 26%, 1.4% 12%
            );
        }

        /* Efek sobekan kertas perkamen kanan */
        .service-card-torn {
            clip-path: polygon(
                0.6% 1.5%, 12% 0.5%, 25% 2%, 38% 0.6%, 52% 1.8%, 66% 0.5%, 80% 1.8%, 92% 0.6%, 99.4% 1.5%,
                98.6% 18%, 99.6% 36%, 98.4% 55%, 99.5% 74%, 98.5% 90%, 99.4% 98.8%,
                88% 99.5%, 74% 98%, 60% 99.4%, 45% 98.2%, 30% 99.5%, 15% 98.2%, 0.6% 99%,
                1.4% 85%, 0.4% 68%, 1.5% 50%, 0.5% 32%, 1.4% 15%
            );
        }

        /* Efek pinggiran sobek tombol cokelat gelap "More Detail" */
        .btn-wood-torn {
            clip-path: polygon(
                1% 4%, 18% 0%, 36% 5%, 54% 1%, 72% 5%, 88% 0%, 99% 4%,
                98% 35%, 100% 65%, 98.5% 96%,
                85% 100%, 66% 95%, 48% 99%, 30% 95%, 12% 100%, 1% 96%,
                2% 64%, 0% 34%
            );
        }


        /* Sembunyikan scrollbar horizontal bawaan browser */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Burlesk"', 'cursive'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            orange: '#F59E0B',
                            amber: '#FBBF24',
                            dark: '#1C1917',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-stone-900 font-sans antialiased selection:bg-amber-500 selection:text-white">

    <!-- WRAPPER ATAS (NAVBAR MENGAMBANG DI ATAS HERO) -->
    <div x-data="{ mobileMenuOpen: false }" class="relative w-full">

        <!-- NAVBAR (SAMA DI SEMUA HALAMAN) -->
        <header class="absolute top-0 inset-x-0 z-30 w-full max-w-[1400px] mx-auto px-4 sm:px-8 lg:px-12 pt-4 lg:pt-6">
            <nav class="flex items-center justify-between">

                <!-- 1. Logo Brand -->
                <a href="" class="relative z-40 shrink-0 transition-transform duration-200 hover:scale-105">
                    <img
                        src="{{ asset('storage/logo/logowaw.png') }}"
                        alt="Wonderland Adventure Waterpark"
                        class="h-16 sm:h-20 lg:h-24 w-auto object-contain drop-shadow-[0_4px_8px_rgba(0,0,0,0.4)]"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >
                    <div style="display: none;" class="flex-col items-center bg-gradient-to-b from-amber-400 to-orange-500 border-2 border-emerald-700 rounded-xl px-3 py-1.5 shadow-lg">
                        <span class="font-display text-2xl sm:text-3xl tracking-wider text-emerald-950 leading-none">WONDERLAND</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest bg-emerald-800 text-amber-300 px-1.5 py-0.5 rounded mt-0.5">Adventure Waterpark</span>
                    </div>
                </a>

                <!-- 2. Desktop Navigation Links -->
                <ul class="hidden lg:flex items-center gap-9 xl:gap-12">
                    <li>
                        <a
                            href=""
                            class="font-display text-[32px] xl:text-[36px] tracking-wide nav-text-shadow transition-colors {{ request()->routeIs('home') ? 'text-amber-400' : 'text-white hover:text-amber-300' }}"
                        >
                            Home
                        </a>
                    </li>
                    <li>
                        <a
                            href="#our-rides"
                            class="font-display text-[32px] xl:text-[36px] tracking-wide text-white nav-text-shadow transition-colors hover:text-amber-300"
                        >
                            Our Rides
                        </a>
                    </li>
                    <li>
                        <a
                            href="#services"
                            class="font-display text-[32px] xl:text-[36px] tracking-wide text-white nav-text-shadow transition-colors hover:text-amber-300"
                        >
                            Services
                        </a>
                    </li>
                    <li>
                        <a
                            href="#ticket"
                            class="font-display text-[32px] xl:text-[36px] tracking-wide text-white nav-text-shadow transition-colors hover:text-amber-300"
                        >
                            Ticket
                        </a>
                    </li>
                    <li>
                        <a
                            href="#about-us"
                            class="font-display text-[32px] xl:text-[36px] tracking-wide text-white nav-text-shadow transition-colors hover:text-amber-300"
                        >
                            About Us
                        </a>
                    </li>
                </ul>

                <!-- 3. CTA Button "Buy Ticket" -->
                <div class="flex items-center gap-3">
                    <a
                        href="#buy-ticket"
                        class="brush-btn inline-flex items-center justify-center bg-gradient-to-b from-amber-400 to-orange-500 hover:from-amber-300 hover:to-orange-400 text-white font-display text-2xl sm:text-3xl lg:text-[38px] tracking-wide px-6 sm:px-8 py-2.5 sm:py-3.5 shadow-xl transition-transform duration-200 hover:scale-105 active:scale-95"
                    >
                        <span class="drop-shadow-[0_2px_2px_rgba(0,0,0,0.25)]">Buy Ticket</span>
                    </a>

                    <button
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        type="button"
                        class="lg:hidden p-2.5 rounded-xl bg-black/35 backdrop-blur-md text-white border border-white/20 hover:bg-black/50 focus:outline-none"
                        aria-label="Toggle Menu"
                    >
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </nav>

            <!-- MOBILE DROPDOWN NAVIGATION -->
             <div
                x-show="mobileMenuOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-3"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-3"
                x-cloak
                class="lg:hidden mt-3 rounded-2xl bg-stone-900/95 backdrop-blur-lg border border-white/15 p-5 text-white shadow-2xl"
            >
                <div class="flex flex-col space-y-3">
                    <a href="#home" class="font-display text-3xl tracking-wide text-amber-400">Home</a>

                    <div x-data="{ sub: false }" class="border-t border-white/10 pt-2">
                        <button @click="sub = !sub" class="w-full flex items-center justify-between font-display text-3xl tracking-wide">
                            <span>Our Rides</span>
                            <svg class="w-4 h-4 transition-transform" :class="sub ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="sub" class="mt-2 pl-3 flex flex-col space-y-2 text-base text-stone-300">
                            <a href="#gorilla-slide" class="hover:text-amber-400">Gorilla Slide</a>
                            <a href="#wave-pool" class="hover:text-amber-400">Tsunami Wave Pool</a>
                            <a href="#lazy-river" class="hover:text-amber-400">Adventure Lazy River</a>
                        </div>
                    </div>

                    <div x-data="{ sub: false }" class="border-t border-white/10 pt-2">
                        <button @click="sub = !sub" class="w-full flex items-center justify-between font-display text-3xl tracking-wide">
                            <span>Services</span>
                            <svg class="w-4 h-4 transition-transform" :class="sub ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="sub" class="mt-2 pl-3 flex flex-col space-y-2 text-base text-stone-300">
                            <a href="#gazebo" class="hover:text-amber-400">Gazebo & Cabana</a>
                            <a href="#locker" class="hover:text-amber-400">Locker & Tube Rental</a>
                            <a href="#foodcourt" class="hover:text-amber-400">Food Court & Cafe</a>
                        </div>
                    </div>

                    <div x-data="{ sub: false }" class="border-t border-white/10 pt-2">
                        <button @click="sub = !sub" class="w-full flex items-center justify-between font-display text-3xl tracking-wide">
                            <span>Ticket</span>
                            <svg class="w-4 h-4 transition-transform" :class="sub ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="sub" class="mt-2 pl-3 flex flex-col space-y-2 text-base text-stone-300">
                            <a href="#weekday-weekend" class="hover:text-amber-400">Harga Tiket Reguler</a>
                            <a href="#promo" class="hover:text-amber-400">Promo & Bundling</a>
                        </div>
                    </div>

                    <div x-data="{ sub: false }" class="border-t border-white/10 pt-2">
                        <button @click="sub = !sub" class="w-full flex items-center justify-between font-display text-3xl tracking-wide">
                            <span>About Us</span>
                            <svg class="w-4 h-4 transition-transform" :class="sub ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="sub" class="mt-2 pl-3 flex flex-col space-y-2 text-base text-stone-300">
                            <a href="#park-map" class="hover:text-amber-400">Peta Wahana</a>
                            <a href="#location" class="hover:text-amber-400">Lokasi & Kontak</a>
                        </div>
                    </div>
                </div>
            </div>
            
        </header>

        <!-- SLOT HERO YANG BERBEDA-BEDA DI TIAP HALAMAN -->
        @yield('hero')

    </div>
     <main>
        @yield('content')
    </main>
    <!-- FOOTER SECTION -->
    <footer class="relative z-20 w-full bg-transparent -mt-12 sm:-mt-14 overflow-hidden select-none">

        <div class="footer-parchment-torn footer-parchment-bg relative w-full pt-16 sm:pt-20 lg:pt-24 pb-12 sm:pb-16 text-stone-950">

            <img src="background-kertas.png" alt="" class="absolute inset-0 w-full h-full object-cover opacity-90 pointer-events-none">

            <div class="relative z-10 max-w-6xl mx-auto px-6 sm:px-10 lg:px-14">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-start">

                    <!-- KOLOM KIRI -->
                    <div class="lg:col-span-6 flex flex-col items-center text-center">

                        <!-- Headline Utama (Diperbesar) -->
                        <h2
                            class="font-display text-stone-950 tracking-normal leading-[0.92] mb-6 sm:mb-7"
                        >
                            <span class="block text-6xl sm:text-7xl lg:text-[86px]">Let's Join</span>
                            <span class="block text-4xl sm:text-5xl lg:text-[56px] mt-1">Our Adventures</span>
                        </h2>

                        <!-- Tombol Biru Buy Ticket (Pakai font-display Burlesk & Diperbesar) -->
                        <a
                            href="#buy-ticket"
                            class="font-display footer-blue-brush inline-flex items-center justify-center bg-[#0855A1] hover:bg-[#0A66C2] text-white text-3xl sm:text-4xl lg:text-[42px] px-11 sm:px-14 py-3 sm:py-3.5 shadow-lg transition-transform duration-200 hover:scale-105 active:scale-95 mb-10 sm:mb-12"
                        >
                            Buy Ticket
                        </a>

                        <!-- Logo -->
                        <div class="mb-6 sm:mb-8">
                            <img
                                src="logowaw.png"
                                alt="Wonderland Adventure Waterpark"
                                class="h-24 sm:h-28 w-auto object-contain mx-auto drop-shadow-[0_4px_6px_rgba(0,0,0,0.2)]"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';"
                            >
                        </div>

                        <!-- Ubah max-w-md menjadi max-w-xl dan grid-cols-2 menjadi sm:grid-cols-[auto_1fr] -->
                        <div class="font-sans w-full max-w-xl grid grid-cols-1 sm:grid-cols-[auto_1fr] gap-5 sm:gap-7 text-left text-sm sm:text-[15px] text-stone-900">

                            <!-- Kolom Kiri (WhatsApp & Office Number) -->
                            <div class="space-y-3 whitespace-nowrap">
                                <a href="https://wa.me/6281210183070" target="_blank" rel="noopener noreferrer" class="flex items-start gap-2.5 group hover:text-[#0855A1] transition-colors">
                                    <svg class="w-5 h-5 mt-0.5 shrink-0 text-stone-950 group-hover:text-[#0855A1]" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.459 3.475 1.331 4.988L2 22l5.188-1.359a9.927 9.927 0 0 0 4.843 1.258h.004c5.515 0 9.969-4.454 9.969-9.969A9.935 9.935 0 0 0 12.031 2zm5.805 14.133c-.244.688-1.418 1.316-1.959 1.398-.502.076-1.137.108-1.835-.114-.424-.135-.969-.316-1.666-.617-2.932-1.266-4.846-4.219-4.992-4.414-.146-.195-1.191-1.584-1.191-3.021 0-1.438.754-2.145 1.021-2.438.268-.293.584-.366.779-.366.195 0 .391.002.561.01.18.009.422-.068.66.504.244.586.828 2.023.901 2.17.073.146.122.317.024.512-.098.195-.146.317-.293.488-.146.171-.307.381-.439.512-.146.146-.299.305-.128.598.171.293.758 1.25 1.627 2.025 1.119.998 2.062 1.307 2.355 1.453.293.146.463.122.634-.073.171-.195.732-.854.927-1.146.195-.293.39-.244.659-.146.268.098 1.707.805 2 .951.293.146.488.22.561.342.073.122.073.707-.171 1.395z"/>
                                    </svg>
                                    <div>
                                        <span class="block text-xs font-medium text-stone-700 leading-none mb-0.5">WhatsApp</span>
                                        <span class="font-bold tracking-tight">0812 - 1018 - 3070</span>
                                    </div>
                                </a>

                                <div class="flex items-start gap-2.5">
                                    <svg class="w-5 h-5 mt-1 shrink-0 text-stone-950" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M6.62 10.79a15.053 15.053 0 0 0 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                                    </svg>
                                    <div>
                                        <span class="block text-xs font-medium text-stone-700 leading-none mb-0.5">Office Number</span>
                                        <a href="tel:02678459000" class="block font-bold tracking-tight hover:text-[#0855A1]">0267 - 845 - 9000</a>
                                        <a href="tel:02678459009" class="block font-bold tracking-tight hover:text-[#0855A1]">0267 - 845 - 9009</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Kolom Kanan (Instagram & Email) -->
                            <div class="space-y-3 sm:pt-1">
                                <a href="https://instagram.com/wonderlandadventurewaterpark" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2.5 group hover:text-[#0855A1] transition-colors">
                                    <svg class="w-5 h-5 shrink-0 text-stone-950 group-hover:text-[#0855A1]" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/>
                                    </svg>
                                    <span class="font-semibold text-xs sm:text-sm whitespace-nowrap">@wonderlandadventurewaterpark</span>
                                </a>

                                <a href="mailto:wonderlandwaterpark@gmail.com" class="flex items-center gap-2.5 group hover:text-[#0855A1] transition-colors">
                                    <svg class="w-5 h-5 shrink-0 text-stone-950 group-hover:text-[#0855A1]" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
                                    </svg>
                                    <span class="font-semibold text-xs sm:text-sm whitespace-nowrap">wonderlandwaterpark@gmail.com</span>
                                </a>
                            </div>

                        </div>
                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="lg:col-span-6 flex flex-col items-center lg:items-start">

                        <!-- 2 Kolom Link Navigasi (Pakai font-display Burlesk & Diperbesar) -->
                        <div class="font-display w-full max-w-md grid grid-cols-2 gap-x-8 gap-y-2.5 text-left mb-7">
                            <ul class="space-y-2">
                                <li>
                                    <a href="#corporate-gathering" class="text-2xl sm:text-3xl lg:text-[34px] leading-tight text-stone-950 hover:text-[#0855A1] transition-colors">
                                        Corporate Gathering
                                    </a>
                                </li>
                                <li>
                                    <a href="#ticket-package" class="text-2xl sm:text-3xl lg:text-[34px] leading-tight text-stone-950 hover:text-[#0855A1] transition-colors">
                                        Ticket &amp; Package
                                    </a>
                                </li>
                                <li>
                                    <a href="#event-venues" class="text-2xl sm:text-3xl lg:text-[34px] leading-tight text-stone-950 hover:text-[#0855A1] transition-colors">
                                        Event &amp; Venues
                                    </a>
                                </li>
                                <li>
                                    <a href="#night-swim" class="text-2xl sm:text-3xl lg:text-[34px] leading-tight text-stone-950 hover:text-[#0855A1] transition-colors">
                                        Night Swim
                                    </a>
                                </li>
                            </ul>

                            <ul class="space-y-2">
                                <li>
                                    <a href="#fitness-center" class="text-2xl sm:text-3xl lg:text-[34px] leading-tight text-stone-950 hover:text-[#0855A1] transition-colors">
                                        Fitness Center
                                    </a>
                                </li>
                                <li>
                                    <a href="#school-packages" class="text-2xl sm:text-3xl lg:text-[34px] leading-tight text-stone-950 hover:text-[#0855A1] transition-colors">
                                        School Packages
                                    </a>
                                </li>
                                <li>
                                    <a href="#join-agent" class="text-2xl sm:text-3xl lg:text-[34px] leading-tight text-stone-950 hover:text-[#0855A1] transition-colors">
                                        Join Agent
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="w-full max-w-md mb-6">
                            <div class="black-brush-line w-full h-2.5 bg-stone-950"></div>
                        </div>

                        <!-- Opening Hours (Diperbesar) -->
                        <div class="font-display w-full max-w-md text-center mb-5">
                            <h3
                                class="text-stone-950 text-4xl sm:text-5xl lg:text-[54px] leading-none tracking-normal"
                            >
                                <span class="block">Opening Hours</span>
                                <span class="block mt-1">Open Daily 9 AM - 5 PM</span>
                            </h3>
                        </div>

                        <!-- Google Maps Embed -->
                        <div class="w-full max-w-md">
                            <div class="w-full h-36 sm:h-40 rounded-md overflow-hidden border border-stone-400/70 shadow-sm bg-stone-100">
                                <iframe
                                    title="Lokasi Wonderland Adventure Waterpark Galuh Mas"
                                    src="https://www.google.com/maps?q=Wonderland+Adventure+Waterpark+Galuh+Mas+Karawang&output=embed"
                                    class="w-full h-full border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                ></iframe>
                            </div>

                            <p class="font-sans text-center text-stone-950 text-sm sm:text-[15px] font-semibold leading-snug mt-3 px-2">
                                Jl. Galuh Mas Raya No.1, Telukjambe, Telukjambe Timur, Karawang, Jawa Barat 41361.
                            </p>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </footer>
</body>
</html>