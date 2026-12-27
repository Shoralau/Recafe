@extends('layouts.user')

@section('title', $cafe->nama_cafe.' - Recafe')

@section('user-content')
    <div class="mx-auto max-w-[860px]">
        <article class="overflow-hidden rounded-[28px] border border-border bg-surface shadow-[0_18px_40px_rgba(90,59,46,0.07)]">
            <div class="relative aspect-[16/7] min-h-[260px] overflow-hidden bg-gradient-sage-light sm:min-h-[320px]">
                <img src="{{ $photoUrl }}"
                    alt="{{ $cafe->nama_cafe }}" class="h-full w-full object-cover" />
            </div>

            <div class="px-5 py-7 sm:px-10 sm:py-9">
                <div class="flex flex-col gap-4 border-b border-border pb-6 sm:flex-row sm:items-center sm:justify-between">
                    <h1 class="text-2xl font-bold leading-tight text-foreground sm:text-[34px]">
                        {{ $cafe->nama_cafe }}
                    </h1>
                    <span
                        class="inline-flex w-fit items-center gap-2 rounded-full border border-border bg-surface px-4 py-2 text-base font-bold text-accent">
                        <svg class="size-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="m12 2.5 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5-5.8-3.1-5.8 3.1 1.1-6.5-4.7-4.6 6.5-.9L12 2.5Z" />
                        </svg>
                        {{ number_format($cafe->rating, 1, ',', '.') }}
                    </span>
                </div>

                <dl class="mt-6 divide-y divide-border-input">
                    <div class="grid gap-1 py-4 sm:grid-cols-[180px_minmax(0,1fr)] sm:items-center sm:gap-4">
                        <dt class="text-sm text-muted">Alamat</dt>
                        <dd class="text-[15px] leading-6 text-foreground">{{ $cafe->alamat_cafe }}</dd>
                    </div>
                    <div class="grid gap-1 py-4 sm:grid-cols-[180px_minmax(0,1fr)] sm:items-center sm:gap-4">
                        <dt class="text-sm text-muted">Rentang harga</dt>
                        <dd class="text-[15px] text-foreground">
                            Rp {{ number_format($cafe->harga_terendah, 0, ',', '.') }} –
                            {{ number_format($cafe->harga_tertinggi, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="grid gap-1 py-4 sm:grid-cols-[180px_minmax(0,1fr)] sm:items-center sm:gap-4">
                        <dt class="text-sm text-muted">Kepadatan pengunjung</dt>
                        <dd class="text-[15px] text-foreground">
                            Rata-rata {{ number_format($cafe->rata_pengunjung, 0, ',', '.') }}% sepekan
                        </dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <h2 class="text-sm text-muted">Fasilitas</h2>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @forelse ($cafe->fasilitas as $fasilitas)
                            <div
                                class="flex min-h-12 items-center gap-3 rounded-[14px] border border-border-input bg-surface-alt px-4 py-3 text-sm text-foreground">
                                <span
                                    class="flex size-6 shrink-0 items-center justify-center rounded-full bg-primary text-white">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m5 12 4 4L19 6" />
                                    </svg>
                                </span>
                                {{ $fasilitas->nama_fasilitas }}
                            </div>
                        @empty
                            <p class="text-sm text-muted">Data fasilitas belum tersedia.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </article>
    </div>
@endsection
