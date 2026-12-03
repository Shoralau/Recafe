@extends('layouts.main')

@section('title', 'Recafe - Temukan Cafe Favoritmu')

@section('content')
    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 5rem;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }
    </style>

    <div class="min-h-screen overflow-x-hidden bg-background text-foreground-alt">
        <header class="fixed inset-x-0 top-0 z-50 border-b border-border/70 bg-surface/95 backdrop-blur">
            <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 sm:px-8 lg:px-12"
                aria-label="Navigasi utama">
                <a href="/" class="shrink-0">
                    <span class="block text-2xl font-bold leading-none text-primary-alt sm:text-[28px]">Recafe.</span>
                    <span class="mt-2 block text-[8px] font-medium tracking-[0.08em] text-foreground sm:text-[9px]">
                        TEMUKAN CAFE FAVORITMU
                    </span>
                </a>

                <div class="items-center gap-20 md:flex">
                    <div class="hidden items-center gap-12 md:flex">
                        <a href="#beranda" class="text-sm font-medium transition hover:text-primary">Beranda</a>
                        <a href="#cara-kerja" class="text-sm font-medium transition hover:text-primary">Cara Kerja</a>
                        <a href="#rekomendasi" class="text-sm font-medium transition hover:text-primary">Rekomendasi</a>
                    </div>
                    <a href="{{ route('login') }}"
                        class="rounded-full bg-primary px-5 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-primary-hover sm:px-6 sm:text-[13px]">
                        Masuk
                    </a>
                </div>

                
            </nav>
        </header>

        <main class="pt-20">
            <section id="beranda" class="mx-auto scroll-mt-20 grid max-w-7xl items-center gap-10 px-5 py-14 sm:px-8 sm:py-16 lg:min-h-[630px] lg:grid-cols-[0.92fr_1.08fr] lg:px-12 lg:py-20">
                <div class="max-w-xl">
                    <p class="mb-5 text-[11px] font-semibold uppercase tracking-[0.08em] text-primary-deep">
                        Temukan tempat yang pas untukmu
                    </p>
                    <h1 class="text-4xl font-bold leading-[1.12] text-foreground sm:text-5xl lg:text-[42px]">
                        Temukan cafe yang<br class="hidden sm:block" /> terasa seperti tempatmu.
                    </h1>
                    <p class="mt-5 max-w-md text-base leading-7 text-foreground-alt sm:text-lg">
                        Cari cafe di Surabaya sesuai suasana, kebutuhan, dan preferensimu tanpa bingung memilih.
                    </p>
                    <a href="#rekomendasi"
                        class="mt-8 inline-flex rounded-full bg-primary px-6 py-4 text-sm font-semibold text-white transition hover:bg-primary-hover">
                        Mulai cari cafe
                    </a>
                </div>

                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1200&q=85"
                        alt="Suasana cafe yang nyaman"
                        class="h-[360px] w-full rounded-2xl object-cover sm:h-[460px] lg:h-[500px]" />
                    <p
                        class="absolute bottom-5 right-5 max-w-[230px] rounded-2xl bg-surface px-5 py-4 text-sm font-semibold text-foreground shadow-[0_10px_30px_rgba(60,40,30,0.12)] sm:bottom-8 sm:right-8 sm:max-w-[330px] sm:px-6 sm:py-5 sm:text-base">
                        A little pause, a better place.
                    </p>
                </div>
            </section>

            <section id="cara-kerja" class="scroll-mt-20 bg-sage py-16 sm:py-20 lg:py-24">
                <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
                    <div class="grid items-end gap-6 lg:grid-cols-2 lg:gap-12">
                        <div>
                            <p class="mb-4 text-[11px] font-semibold uppercase tracking-[0.08em] text-primary-deep">
                                Pilihan yang lebih personal
                            </p>
                            <h2 class="text-3xl font-bold leading-tight text-foreground sm:text-[34px]">
                                Cafe yang cocok, dimulai dari<br class="hidden lg:block" /> hal yang kamu suka.
                            </h2>
                        </div>
                        <p class="max-w-xl text-base leading-7 text-foreground-alt lg:justify-self-end">
                            Website ini membantu menemukan rekomendasi cafe di Surabaya berdasarkan preferensi pengguna.
                            Tentukan hal yang kamu cari, lalu temukan pilihan tempat yang paling sesuai.
                        </p>
                    </div>

                    <div class="mt-10 grid gap-4 md:grid-cols-3 lg:mt-12">
                        @foreach ([
                            ['01', 'Tentukan preferensimu', 'Sesuaikan pencarian dengan kebutuhan dan suasana cafe yang kamu inginkan.'],
                            ['02', 'Temukan rekomendasi', 'Sistem mencocokkan preferensimu dengan pilihan cafe yang tersedia.'],
                            ['03', 'Pilih tempat favorit', 'Lihat ringkasan rekomendasi dan foto cafe sebelum menentukan pilihan.'],
                        ] as $step)
                            <article class="flex gap-5 rounded-[18px] bg-surface-alt p-5 sm:p-6">
                                <span class="shrink-0 text-xl font-semibold text-foreground">{{ $step[0] }}</span>
                                <div>
                                    <h3 class="text-base font-semibold text-foreground sm:text-[17px]">{{ $step[1] }}</h3>
                                    <p class="mt-2 text-xs leading-5 text-foreground-alt">{{ $step[2] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="rekomendasi" class="scroll-mt-20 mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20 lg:px-12 lg:py-24">
                <p class="mb-4 text-[11px] font-semibold uppercase tracking-[0.08em] text-primary-deep">
                    Contoh hasil rekomendasi
                </p>
                <h2 class="text-3xl font-bold text-foreground sm:text-[34px]">Tempat yang mungkin kamu suka.</h2>
                <p class="mt-3 text-sm text-foreground-alt">Beberapa contoh cafe untuk memulai pencarianmu.</p>

                <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                        [
                            'Calibre Coffee Roaster',
                            'Suasana hijau untuk menikmati waktu santai.',
                            'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=900&q=85',
                        ],
                        [
                            'Ada Apa Dengan Kopi (AADK)',
                            'Interior semi-outdoor',
                            'https://images.unsplash.com/photo-1521017432531-fbd92d768814?auto=format&fit=crop&w=900&q=85',
                        ],
                        [
                            'Volks Coffee',
                            'Sudut nyaman untuk menikmati secangkir kopi.',
                            'https://images.unsplash.com/photo-1559305616-3f99cd43e353?auto=format&fit=crop&w=900&q=85',
                        ],
                    ] as $cafe)
                        <article class="overflow-hidden rounded-[20px] bg-surface-alt">
                            <img src="{{ $cafe[2] }}" alt="{{ $cafe[0] }}"
                                class="h-56 w-full object-cover" />
                            <div class="p-5 sm:p-6">
                                <p class="text-[10px] font-semibold text-primary-deep">Surabaya</p>
                                <h3 class="mt-2 text-lg font-bold text-foreground sm:text-[21px]">{{ $cafe[0] }}</h3>
                                <p class="mt-2 text-[13px] leading-5 text-foreground-alt">{{ $cafe[1] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </main>

        <footer class="mx-auto max-w-7xl px-5 pb-8 sm:px-8 lg:px-12">
            <div class="flex flex-col gap-4 border-t border-foreground pt-7 sm:flex-row sm:items-center">
                <strong class="shrink-0 text-2xl text-primary-alt">Recafe.</strong>
                <p class="text-[13px] text-foreground-alt">
                    Temukan cafe yang sesuai dengan preferensimu di Surabaya.
                </p>
            </div>
        </footer>
    </div>
@endsection
