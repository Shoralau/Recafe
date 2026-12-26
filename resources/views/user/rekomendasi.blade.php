@extends('layouts.user')

@section('title', 'Rekomendasi - Recafe')

@section('user-content')
    <div class="mx-auto max-w-[1200px]">
        <h1 class="text-2xl font-bold text-foreground sm:text-[30px]">Rekomendasi cafe untukmu</h1>

        <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ([
                [
                    'Calibre Coffee Roaster',
                    'Jl. Raya Darmo No. 12, Wonokromo, Surabaya',
                    'Rp 25.000 – 60.000',
                    '1,2 km',
                    '4,8',
                    'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=900&q=85',
                    'CF-01',
                ],
                [
                    'Ada Apa Dengan Kopi (AADK)',
                    'Jl. Dr. Soetomo No. 45, Tegalsari, Surabaya',
                    'Rp 20.000 – 50.000',
                    '2,4 km',
                    '4,7',
                    'https://images.unsplash.com/photo-1521017432531-fbd92d768814?auto=format&fit=crop&w=900&q=85',
                    'CF-002',
                ],
                [
                    'Volks Coffee',
                    'Jl. Tunjungan No. 8, Genteng, Surabaya',
                    'Rp 22.000 – 55.000',
                    '3,1 km',
                    '4,6',
                    'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=900&q=85',
                    'CF-003',
                ],
                [
                    'Kopi Taman Sari',
                    'Jl. Mayjen Sungkono No. 90, Dukuh Pakis, Surabaya',
                    'Rp 18.000 – 45.000',
                    '4,0 km',
                    '4,5',
                    'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=85',
                    'CF-004',
                ],
                [
                    'Teduh Kopi & Ruang',
                    'Jl. Ngagel Jaya No. 23, Gubeng, Surabaya',
                    'Rp 20.000 – 48.000',
                    '4,6 km',
                    '4,5',
                    'https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=900&q=85',
                    'CF-005',
                ],
                [
                    'Senja Kopi Roastery',
                    'Jl. Kertajaya No. 61, Gubeng, Surabaya',
                    'Rp 15.000 – 40.000',
                    '5,2 km',
                    '4,4',
                    'https://images.unsplash.com/photo-1559305616-3f99cd43e353?auto=format&fit=crop&w=900&q=85',
                    'CF-006',
                ],
            ] as $index => $cafe)
                <a href="{{ route('user.cafe.show', ['cafe' => $cafe[6]]) }}"
                    class="block overflow-hidden rounded-3xl border border-border bg-surface p-3 shadow-[0_10px_30px_rgba(60,40,30,0.08)] transition hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(60,40,30,0.12)] focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-gradient-sage-light">
                        <img src="{{ $cafe[5] }}" alt="{{ $cafe[0] }}"
                            class="h-full w-full object-cover" />
                        <span
                            class="absolute left-3 top-3 rounded-full bg-surface px-3 py-2 text-sm font-bold text-primary-dark shadow-[0_2px_8px_rgba(60,40,30,0.15)]">
                            #{{ $index + 1 }}
                        </span>
                    </div>

                    <div class="px-2 pb-2 pt-4">
                        <h2 class="min-h-12 text-lg font-bold leading-6 text-foreground sm:text-xl">{{ $cafe[0] }}</h2>
                        <p class="mt-3 flex gap-2 text-xs leading-5 text-muted sm:text-[13px]">
                            <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                            <span>{{ $cafe[1] }}</span>
                        </p>

                        <div
                            class="mt-5 grid grid-cols-[minmax(0,1fr)_auto_auto] items-center gap-x-3 border-t border-border pt-4 text-xs font-medium">
                            <span class="flex min-w-0 items-center gap-1.5 text-primary-dark">
                                <svg class="size-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 8L8 2H13.3333V7.33333L7.33333 13.3333L2 8Z" />
                                    <path d="M11.4667 5.33345C11.4667 5.77527 11.1085 6.13345 10.6667 6.13345C10.2249 6.13345 9.8667 5.77527 9.8667 5.33345C9.8667 4.89162 10.2249 4.53345 10.6667 4.53345C11.1085 4.53345 11.4667 4.89162 11.4667 5.33345Z"/>
                                </svg>
                                <span class="whitespace-nowrap">{{ $cafe[2] }}</span>
                            </span>
                            <span class="flex items-center justify-center gap-1.5 text-foreground">
                                <svg class="size-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 13.3334L5.33333 2.66675L8 9.33341L10 5.33341L14 13.3334" />
                                </svg>
                                <span class="whitespace-nowrap">{{ $cafe[3] }}</span>
                            </span>
                            <span class="flex items-center justify-end gap-1.5 font-semibold text-accent">
                                <svg class="size-3.5 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="m12 2.5 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5-5.8-3.1-5.8 3.1 1.1-6.5-4.7-4.6 6.5-.9L12 2.5Z" />
                                </svg>
                                <span>{{ $cafe[4] }}</span>
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection
