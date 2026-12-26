@extends('layouts.main')

@section('title', 'Form Preferensi - Recafe')

@section('content')
    <div
        class="min-h-screen bg-[url('/assets/images/tanaman1.png')] bg-cover bg-center bg-background text-foreground lg:bg-fixed">
        <header class="fixed inset-x-0 top-0 z-50 border-b border-border/70 bg-surface/95 backdrop-blur">
            <div class="mx-auto flex min-h-20 max-w-7xl items-center justify-between gap-4 px-5 sm:px-8 lg:px-12">
                <a href="/" class="text-2xl font-bold text-primary-alt">Recafe.</a>
                <p class="hidden text-[10px] font-semibold tracking-[0.15em] text-muted sm:block">
                    REKOMENDASI CAFE SURABAYA
                </p>
            </div>
        </header>

        <main
            class="mx-auto max-w-7xl px-4 pb-10 pt-[120px] sm:px-8 sm:pb-12 sm:pt-[128px] lg:px-12">
            <section
                class="mx-auto max-w-[760px] overflow-hidden rounded-[28px] border border-border-input bg-surface shadow-[0_18px_50px_rgba(77,62,43,0.08)]">
                <div
                    class="relative flex min-h-[160px] items-end overflow-hidden px-6 py-7 sm:px-10 sm:py-8 lg:px-[42px]">
                    <img src="{{ asset('assets/images/cafe5.png') }}"
                        alt="" class="absolute inset-0 h-full w-full object-cover" />
                    <div
                        class="absolute inset-0 bg-[linear-gradient(90deg,var(--color-overlay-strong)_0%,var(--color-overlay-soft)_100%)]">
                    </div>
                    <h1 class="relative text-3xl font-bold text-surface sm:text-[32px]">Form Preferensi</h1>
                </div>

                <form class="space-y-0 px-5 py-7 sm:px-10 sm:py-9 lg:px-[42px]">
                    <div class="border-b border-border-input pb-8 pt-2">
                        <label for="address" class="block text-sm font-semibold">
                            1. Alamat
                        </label>
                        <textarea id="address" name="address" rows="3"
                            placeholder="Masukkan alamat lengkap"
                            class="mt-3 min-h-28 w-full resize-y rounded-[14px] border border-border-input bg-sage-alt px-4 py-3.5 text-sm text-black outline-none transition placeholder:text-placeholder focus:border-primary focus:ring-2 focus:ring-primary/20"></textarea>
                    </div>

                    @foreach ([
                        [
                            'harga',
                            '2. Seberapa penting harga yang terjangkau?',
                            'Pilih angka tinggi jika kamu ingin cafe murah. Pilih angka rendah jika harga tidak masalah.',
                        ],
                        [
                            'jarak',
                            '3. Seberapa penting jarak yang dekat?',
                            'Pilih angka tinggi jika kamu ingin cafe yang dekat dari lokasimu.',
                        ],
                        [
                            'rating',
                            '4. Seberapa penting rating yang tinggi?',
                            'Pilih angka tinggi jika kamu ingin cafe dengan rating terbaik.',
                        ],
                    ] as $question)
                        <fieldset class="border-b border-border-input pb-7">
                            <legend class="text-sm font-semibold pt-8">{{ $question[1] }}</legend>
                            <p class="mt-0 text-xs leading-5 text-placeholder">{{ $question[2] }}</p>

                            <div class="mt-4 grid grid-cols-3 gap-2 sm:grid-cols-5 lg:grid-cols-9">
                                @for ($value = 1; $value <= 9; $value++)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="{{ $question[0] }}" value="{{ $value }}"
                                            data-preference-radio class="peer sr-only" />
                                        <span
                                            class="flex min-h-12 items-center justify-center rounded-[10px] border border-border-input bg-surface text-sm font-semibold transition hover:border-primary hover:bg-sage-soft peer-checked:border-primary peer-checked:bg-primary peer-checked:text-white peer-checked:hover:bg-placeholder peer-disabled:cursor-not-allowed peer-disabled:bg-surface-muted peer-disabled:text-placeholder peer-disabled:opacity-60 peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2">
                                            {{ $value }}
                                        </span>
                                    </label>
                                @endfor
                            </div>

                            <p class="mt-3 text-[11px] leading-5 text-placeholder">
                                1 Tidak penting · 3 Kurang penting · 5 Cukup penting · 7 Penting · 9 Sangat penting
                            </p>
                        </fieldset>
                    @endforeach

                    <fieldset class="border-b border-border-input pb-7">
                        <legend class="text-sm font-semibold pt-8">5. Fasilitas apa yang kamu butuhkan?</legend>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach (['Toilet', 'Wi-Fi', 'Parkir', 'Cocok untuk laptop', 'Cocok untuk anak-anak', 'Tempat duduk area terbuka', 'Pertunjukan Live'] as $facility)
                                <label
                                    class="flex min-h-12 cursor-pointer items-center gap-3 rounded-[11px] border border-border-input bg-surface px-4 py-3 text-sm transition hover:border-primary hover:bg-sage-soft has-[:checked]:border-primary has-[:checked]:bg-primary has-[:checked]:text-white">
                                    <input type="checkbox" name="facilities[]" value="{{ $facility }}"
                                        class="size-4 rounded border-control-border accent-sage-alt" />
                                    <span>{{ $facility }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    @foreach ([
                        [
                            'fasilitas',
                            '6. Seberapa penting fasilitas yang kamu pilih?',
                            'Pilih angka tinggi jika fasilitas yang dipilih sangat penting bagimu.',
                        ],
                        [
                            'keramaian',
                            '7. Seberapa penting keramaian di cafe?',
                            'Pilih angka tinggi jika kamu ingin cafe yang sepi dan tenang.',
                        ],
                    ] as $question)
                        <fieldset class="border-b border-border-input pb-7">
                            <legend class="text-sm font-semibold pt-8">{{ $question[1] }}</legend>
                            <p class="mt-0 text-xs leading-5 text-placeholder">{{ $question[2] }}</p>

                            <div class="mt-4 grid grid-cols-3 gap-2 sm:grid-cols-5 lg:grid-cols-9">
                                @for ($value = 1; $value <= 9; $value++)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="{{ $question[0] }}" value="{{ $value }}"
                                            data-preference-radio class="peer sr-only" />
                                        <span
                                            class="flex min-h-12 items-center justify-center rounded-[10px] border border-border-input bg-surface text-sm font-semibold transition hover:border-primary hover:bg-sage-soft peer-checked:border-primary peer-checked:bg-primary peer-checked:text-white peer-checked:hover:bg-placeholder peer-disabled:cursor-not-allowed peer-disabled:bg-surface-muted peer-disabled:text-placeholder peer-disabled:opacity-60 peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2">
                                            {{ $value }}
                                        </span>
                                    </label>
                                @endfor
                            </div>

                            <p class="mt-3 text-[11px] leading-5 text-placeholder">
                                1 Tidak penting · 3 Kurang penting · 5 Cukup penting · 7 Penting · 9 Sangat penting
                            </p>
                        </fieldset>
                    @endforeach

                    <div class="flex justify-end pt-7">
                        <a href="{{ route('user.rekomendasi') }}"
                            class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-primary px-6 py-3 text-sm font-semibold text-white shadow-[0_8px_18px_rgba(77,101,70,0.17)] transition hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                            Lihat Rekomendasi
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </form>
            </section>
        </main>
    </div>

    <script>
        // ambil semua elemen radio button yang memiliki atribut data-preference-radio
        const preferenceRadios = Array.from(document.querySelectorAll('[data-preference-radio]'));

        // fungsi untuk memperbarui opsi radio button berdasarkan nilai yang dipilih
        function updatePreferenceOptions() {
            // buat set untuk menyimpan nilai yang dipilih. set adalah struktur data yang hanya menyimpan nilai unik, sehingga jika ada nilai yang sama, hanya akan disimpan satu kali.
            const selectedValues = new Set(
                // ambil semua nilai dari radio button yang dipilih dan simpan dalam set
                preferenceRadios
                // filter untuk mengambil hanya radio button yang dipilih (checked)
                    .filter((radio) => radio.checked)
                    // ambil nilai dari radio button yang dipilih dan simpan dalam set
                    .map((radio) => radio.value),
            );
            // periksa setiap radio button dan nonaktifkan jika nilainya sudah dipilih dan tidak sedang dipilih
            preferenceRadios.forEach((radio) => {
                // jika nilai radio button sudah dipilih dan tidak sedang dipilih, maka nonaktifkan radio button tersebut
                radio.disabled = selectedValues.has(radio.value) && !radio.checked;
            });
        }
        // tambahkan event listener untuk setiap radio button agar memanggil fungsi updatePreferenceOptions saat nilainya berubah
        preferenceRadios.forEach((radio) => {
            radio.addEventListener('change', updatePreferenceOptions);
        });

        updatePreferenceOptions();
    </script>
@endsection
