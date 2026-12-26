@extends('layouts.main')

@section('content')
    <div class="min-h-screen bg-background text-foreground">
        <div class="lg:grid lg:min-h-screen lg:grid-cols-[264px_minmax(0,1fr)]">
            <aside class="border-b border-border bg-surface lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col lg:border-r lg:border-b-0">
                <div class="px-5 py-5 sm:px-8 lg:px-6 lg:pb-7 lg:pt-8">
                    <a href="/" class="block w-fit">
                        <span class="text-2xl font-bold text-primary-alt">Recafe.</span>
                        <span class="mt-1 block text-[8px] font-semibold tracking-[0.12em] text-muted">
                            REKOMENDASI CAFE SURABAYA
                        </span>
                    </a>
                </div>

                <nav class="flex gap-2 overflow-x-auto px-4 pb-4 sm:px-8 lg:flex-col lg:overflow-visible lg:px-5"
                    aria-label="Navigasi akun">

                    @foreach ([
                        ['user.rekomendasi', 'Rekomendasi', 'M9.99984 2.5L12.2498 7.16667L17.3332 7.91667L13.6665 11.5L14.4998 16.5833L9.99984 14.1667L5.49984 16.5833L6.33317 11.5L2.6665 7.91667L7.74984 7.16667L9.99984 2.5Z'],
                        ['user.preferensi.edit', 'Ubah preferensi', 'M4 7h10M4 17h10M14 5l3 2-3 2M10 15l-3 2 3 2'],
                        ['user.history', 'History Rekomendasi', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['user.akun', 'Informasi akun', 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8a7 7 0 0 1 14 0'],
                    ] as $item)
                        @php
                            $active = request()->routeIs($item[0]);
                        @endphp
                        <a href="{{ route($item[0]) }}"
                            class="{{ $active ? 'bg-sage-alt text-primary-dark' : 'text-muted hover:bg-sage-soft hover:text-primary-dark' }} flex shrink-0 items-center gap-3 rounded-[14px] px-3.5 py-3 text-sm font-medium transition lg:w-full"
                            @if ($active) aria-current="page" @endif>
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="{{ $item[2] }}" />
                            </svg>
                            <span class="whitespace-nowrap">{{ $item[1] }}</span>
                        </a>
                    @endforeach
                </nav>

                <form method="POST" action="{{ route('logout') }}" class="px-4 pb-4 sm:px-8 lg:hidden">
                    @csrf
                    <button type="submit"
                        class="flex min-h-11 w-full items-center justify-center gap-2 rounded-full border border-primary bg-surface px-5 text-sm font-semibold text-primary transition hover:bg-primary hover:text-white">
                        Keluar
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="mt-auto hidden px-5 pb-8 lg:block">
                    @csrf
                    <button type="submit"
                        class="flex min-h-12 w-full items-center justify-center gap-2 rounded-full border border-primary bg-surface px-5 text-sm font-semibold text-primary transition hover:bg-primary hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10 5H5v14h5M14 8l4 4-4 4M18 12H9" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </aside>

            <main class="min-w-0 px-4 py-8 sm:px-8 sm:py-10 lg:px-12 lg:py-12">
                @yield('user-content')
            </main>
        </div>
    </div>
@endsection
