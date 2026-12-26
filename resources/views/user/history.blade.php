@extends('layouts.user')

@section('title', 'History Rekomendasi - Recafe')

@section('user-content')
    <div class="mx-auto max-w-[1200px]">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-foreground sm:text-[30px]">History Rekomendasi</h1>
                <p class="mt-2 text-sm text-muted">
                    Buka kembali hasil rekomendasi kafe berdasarkan preferensi yang kamu isi.
                </p>
            </div>
            <span
                class="inline-flex w-fit shrink-0 items-center rounded-full bg-primary px-4 py-2 text-xs font-semibold text-white">
                {{ count($histories) }} hasil rekomendasi
            </span>
        </header>

        <div class="mt-8 space-y-6">
            @foreach ($histories as $history)
                <article class="overflow-hidden rounded-[22px] border border-border bg-surface">
                    <div class="flex flex-col gap-4 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div class="flex items-center gap-4">
                            <span
                                class="flex size-11 shrink-0 items-center justify-center rounded-[14px] bg-sage-alt text-primary-dark">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-foreground">
                                    Hasil rekomendasi #{{ $history['number'] }}
                                </h2>
                                <p class="mt-1 text-xs text-muted">{{ $history['date'] }}</p>
                            </div>
                        </div>

                        <a href="{{ route('user.rekomendasi') }}"
                            class="inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-full border border-primary bg-surface px-4 text-sm font-semibold text-primary transition hover:bg-primary hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 sm:w-auto">
                            <span>Lihat hasil rekomendasi</span>
                            <svg class="size-4" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 3L11 8L6 13" />
                            </svg>
                        </a>
                    </div>

                    <div class="px-5 sm:px-6">
                      <div class="border-t border-primary py-5">
                          <h3 class="text-sm font-bold text-foreground">Preferensi saat dihitung</h3>
                          <div class="mt-2 flex flex-wrap gap-x-3 gap-y-1 text-xs text-foreground-alt sm:text-sm">
                              <span>Lokasi: {{ $history['location'] }}</span>
                              <span class="hidden text-muted sm:inline">•</span>
                              <span>Fasilitas: {{ $history['facilities'] }}</span>
                          </div>

                          <div class="mt-4 flex flex-wrap gap-2">
                              @foreach ($history['preferences'] as $preference)
                                  <span
                                      class="inline-flex items-center rounded-full bg-primary px-3 py-1.5 text-xs font-semibold text-white">
                                      {{ $preference }}
                                  </span>
                              @endforeach
                          </div>
                      </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
@endsection
