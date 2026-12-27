@extends('layouts.admin')

@section('title', 'Edit Cafe - Recafe')

@section('admin-content')
    <div
        class="-mx-4 -my-8 min-h-screen bg-[url('/assets/images/tanaman1.png')] bg-cover bg-center bg-background px-4 py-8 sm:-mx-8 sm:-my-10 sm:px-8 sm:py-10 lg:-mx-12 lg:-my-12 lg:px-12 lg:py-12 lg:bg-fixed">
        <div class="mx-auto max-w-[760px]">
            <section
                class="overflow-hidden rounded-[28px] border border-border-input bg-surface shadow-[0_18px_50px_rgba(77,62,43,0.08)]">
                <div
                    class="relative flex min-h-[160px] items-end overflow-hidden px-6 py-7 sm:px-10 sm:py-8 lg:px-[42px]">
                    <img src="{{ asset('assets/images/cafe5.png') }}"
                        alt="" class="absolute inset-0 h-full w-full object-cover" />
                    <div
                        class="absolute inset-0 bg-[linear-gradient(180deg,var(--color-overlay-strong)_0%,var(--color-overlay-soft)_100%)]">
                    </div>
                    <h1 class="relative text-3xl font-bold text-surface sm:text-[34px]">Edit cafe</h1>
                </div>

                <form method="POST" action="{{ route('admin.cafe.update', $cafe) }}" enctype="multipart/form-data"
                    class="px-5 py-7 sm:px-10 sm:py-9">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="mb-6 rounded-[14px] border border-danger bg-background px-4 py-3 text-sm text-danger">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="border-b border-primary pb-8">
                        <label for="foto_cafe" class="block text-[15px] font-bold text-foreground">Foto cafe</label>
                        <label for="foto_cafe"
                            class="mt-3 flex min-h-[86px] cursor-pointer items-center gap-4 rounded-[18px] border border-dashed border-border-strong bg-surface px-4 py-3 transition hover:border-primary hover:bg-sage-soft">
                            <img id="foto-preview" src="{{ $photoUrl }}" alt="Foto cafe {{ $cafe->nama_cafe }}"
                                class="size-25 shrink-0 rounded-xl object-cover" />
                            <span>
                                <span id="foto-label-text" class="block text-sm font-bold text-primary-dark">Ganti foto cafe</span>
                                <span class="mt-1 block text-xs font-medium text-muted">
                                    Klik untuk memilih foto baru dari perangkatmu
                                </span>
                            </span>
                            <input id="foto_cafe" name="foto_cafe" type="file" accept="image/*" class="sr-only" />
                        </label>
                    </div>

                    <div class="border-b border-primary py-8">
                        <label for="nama_cafe" class="block text-[15px] font-bold text-foreground">Nama cafe</label>
                        <input id="nama_cafe" name="nama_cafe" type="text"
                            value="{{ old('nama_cafe', $cafe->nama_cafe) }}" placeholder="Masukkan nama cafe"
                            class="mt-3 h-12 w-full rounded-[14px] border border-border-input bg-sage-alt px-[19px] text-sm text-black outline-none transition placeholder:text-placeholder focus:border-primary focus:ring-2 focus:ring-primary/20" />
                    </div>

                    <div class="border-b border-primary py-8">
                        <label for="alamat_cafe" class="block text-[15px] font-bold text-foreground">Alamat</label>
                        <textarea id="alamat_cafe" name="alamat_cafe" rows="3"
                            placeholder="Masukkan alamat lengkap cafe"
                            class="mt-3 min-h-28 w-full resize-y rounded-[14px] border border-border-input bg-sage-alt px-[19px] py-[15px] text-sm text-black outline-none transition placeholder:text-placeholder focus:border-primary focus:ring-2 focus:ring-primary/20">{{ old('alamat_cafe', $cafe->alamat_cafe) }}</textarea>
                    </div>

                    <fieldset class="border-b border-primary py-8">
                        <legend class="text-[15px] font-bold text-foreground">Rentang harga</legend>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="harga_terendah" class="block text-xs text-muted">Harga terendah</label>
                                <div
                                    class="mt-1 flex h-12 items-center gap-3 rounded-[14px] border border-border-input bg-sage-alt px-[18px] focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20">
                                    <span class="text-sm text-muted">Rp</span>
                                    <input id="harga_terendah" name="harga_terendah" type="number" min="0"
                                        value="{{ old('harga_terendah', $cafe->harga_terendah) }}"
                                        class="min-w-0 flex-1 border-0 bg-transparent text-sm text-black outline-none" />
                                </div>
                            </div>
                            <div>
                                <label for="harga_tertinggi" class="block text-xs text-muted">Harga tertinggi</label>
                                <div
                                    class="mt-1 flex h-12 items-center gap-3 rounded-[14px] border border-border-input bg-sage-alt px-[18px] focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20">
                                    <span class="text-sm text-muted">Rp</span>
                                    <input id="harga_tertinggi" name="harga_tertinggi" type="number" min="0"
                                        value="{{ old('harga_tertinggi', $cafe->harga_tertinggi) }}"
                                        class="min-w-0 flex-1 border-0 bg-transparent text-sm text-black outline-none" />
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    <div class="border-b border-primary py-8">
                        <label for="rating" class="block text-[15px] font-bold text-foreground">Rating</label>
                        <input id="rating" name="rating" type="number" min="0" max="5" step="0.1"
                            value="{{ old('rating', $cafe->rating) }}"
                            class="mt-3 h-12 w-full rounded-[14px] border border-border-input bg-sage-alt px-[19px] text-sm text-black outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20" />
                    </div>

                    <fieldset class="py-8">
                        <legend class="text-[15px] font-bold text-foreground pt-8">Fasilitas</legend>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            @php
                                $selectedFacilities = old('facilities', []);
                                if (empty($selectedFacilities)) {
                                    $selectedFacilities = $cafe->fasilitas()
                                        ->wherePivot('status_fascafe', true)
                                        ->pluck('nama_fasilitas')
                                        ->all();
                                }
                            @endphp
                            @foreach (['Toilet', 'Wi-Fi', 'Parkir', 'Cocok untuk laptop', 'Cocok untuk anak-anak', 'Tempat duduk area terbuka', 'Pertunjukan live'] as $facility)
                                <label
                                    class="flex min-h-12 cursor-pointer items-center gap-3 rounded-[14px] border border-border-input bg-surface px-[19px] py-3 text-sm text-foreground transition hover:border-primary hover:bg-sage-soft has-[:checked]:border-primary has-[:checked]:bg-primary has-[:checked]:text-white">
                                    <input type="checkbox" name="facilities[]" value="{{ $facility }}"
                                        @if (in_array($facility, $selectedFacilities)) checked @endif
                                        class="size-[18px] rounded border-control-border accent-sage-alt" />
                                    <span>{{ $facility }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            class="inline-flex min-h-12 items-center justify-center gap-2 rounded-[14px] bg-primary px-8 py-3.5 text-sm font-semibold text-white shadow-[0_8px_18px_rgba(78,101,70,0.22)] transition hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                            <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m5 12 4 4L19 6" />
                            </svg>
                            Simpan data
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <script>
        const fotoInput = document.getElementById('foto_cafe');
        const fotoPreview = document.getElementById('foto-preview');
        const fotoLabelText = document.getElementById('foto-label-text');

        fotoInput.addEventListener('change', () => {
            const file = fotoInput.files[0];

            if (file) {
                fotoPreview.src = URL.createObjectURL(file);
                fotoLabelText.textContent = file.name;
            }
        });
    </script>
@endsection
