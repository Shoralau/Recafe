@extends('layouts.main')

@section('content')
    <div class="min-h-screen bg-background text-foreground">
        <div class="lg:grid lg:min-h-screen lg:grid-cols-[264px_minmax(0,1fr)]">
            <aside class="border-b border-border bg-surface lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col lg:border-r lg:border-b-0">
                <div class="px-5 py-5 sm:px-8 lg:px-6 lg:pb-7 lg:pt-8">
                    <a href="/" class="block w-fit">
                        <span class="text-2xl font-bold text-primary-alt">Recafe.</span>
                        <span class="mt-1 block text-[8px] font-semibold tracking-[0.12em] text-muted">PANEL ADMIN</span>
                    </a>
                </div>

                <nav class="flex gap-2 overflow-x-auto px-4 pb-4 sm:px-8 lg:flex-col lg:overflow-visible lg:px-5"
                    aria-label="Navigasi admin">
                    @foreach ([
                        ['admin.data', 'Data cafe', 'M15.8337 5C15.8337 6.38071 13.222 7.5 10.0003 7.5C6.77866 7.5 4.16699 6.38071 4.16699 5M15.8337 5C15.8337 3.61929 13.222 2.5 10.0003 2.5C6.77866 2.5 4.16699 3.61929 4.16699 5M15.8337 5V10M4.16699 5V10M4.16699 10C4.16699 11.4167 6.75033 12.5 10.0003 12.5C13.2503 12.5 15.8337 11.4167 15.8337 10M4.16699 10V15C4.16699 16.4167 6.75033 17.5 10.0003 17.5C13.2503 17.5 15.8337 16.4167 15.8337 15V10'],
                        ['admin.cafe.create', 'Tambah cafe', 'M8.25 4.91667V8.25M8.25 8.25V11.5833M8.25 8.25H4.91667M8.25 8.25H11.5833M15.75 8.25C15.75 12.3921 12.3921 15.75 8.25 15.75C4.10786 15.75 0.75 12.3921 0.75 8.25C0.75 4.10786 4.10786 0.75 8.25 0.75C12.3921 0.75 15.75 4.10786 15.75 8.25Z'],
                        ['admin.history', 'History Data Cafe', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['admin.akun', 'Informasi akun', 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8a7 7 0 0 1 14 0'],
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
                @yield('admin-content')
            </main>
        </div>
    </div>
@endsection
