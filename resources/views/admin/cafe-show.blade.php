@extends('layouts.admin')

@section('title', $cafe->nama_cafe.' - Recafe')

@section('admin-content')
    <div class="mx-auto max-w-[860px]">
        <article
            class="overflow-hidden rounded-[28px] border border-border bg-surface shadow-[0_18px_40px_rgba(90,59,46,0.07)]">
            <div class="relative aspect-[16/7] min-h-[260px] overflow-hidden bg-gradient-sage-light sm:min-h-[320px]">
                <img src="{{ $photoUrl }}" alt="{{ $cafe->nama_cafe }}"
                    class="h-full w-full object-cover" />
            </div>

            <div class="px-5 py-7 sm:px-10 sm:py-9">
                <div class="border-b border-border pb-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <span
                            class="inline-flex w-fit items-center rounded-full bg-surface-muted px-3.5 py-1.5 text-xs font-semibold text-primary-dark">
                            {{ $cafe->id_cafe }}
                        </span>
                        <span
                            class="inline-flex w-fit items-center gap-2 rounded-full border border-border bg-surface px-4 py-2 text-base font-bold text-accent">
                            <svg class="size-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m12 2.5 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5-5.8-3.1-5.8 3.1 1.1-6.5-4.7-4.6 6.5-.9L12 2.5Z" />
                            </svg>
                            {{ number_format($cafe->rating, 1, ',', '.') }}
                        </span>
                    </div>
                    <h1 class="mt-2 text-2xl font-bold leading-tight text-foreground sm:text-[34px]">
                        {{ $cafe->nama_cafe }}
                    </h1>
                </div>

                <dl class="mt-0 divide-y divide-border-input border-b border-border-input">
                    <div class="grid gap-1 py-4 sm:grid-cols-[180px_minmax(0,1fr)] sm:items-center sm:gap-4">
                        <dt class="text-sm text-muted">Alamat</dt>
                        <dd class="text-[15px] leading-6 text-foreground font-medium">{{ $cafe->alamat_cafe }}</dd>
                    </div>
                    <div class="grid gap-1 py-4 sm:grid-cols-[180px_minmax(0,1fr)] sm:items-center sm:gap-4">
                        <dt class="text-sm text-muted">Rentang harga</dt>
                        <dd class="text-[15px] text-foreground font-medium">
                            Rp {{ number_format($cafe->harga_terendah, 0, ',', '.') }} –
                            {{ number_format($cafe->harga_tertinggi, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="grid gap-1 py-4 sm:grid-cols-[180px_minmax(0,1fr)] sm:items-center sm:gap-4">
                        <dt class="text-sm text-muted">Kepadatan pengunjung</dt>
                        <dd class="text-[15px] text-foreground font-medium">
                            Rata-rata {{ number_format($cafe->rata_pengunjung, 0, ',', '.') }}% sepekan
                        </dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <h2 class="text-sm text-muted">Fasilitas</h2>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @foreach ($facilities as $facility)
                            @php
                                $available = in_array($facility->id_fasilitas, $availableFacilityIds, true);
                            @endphp
                            <div
                                class="{{ $available ? 'border-border-input bg-surface-alt text-foreground' : 'border-border-input bg-surface-alt text-muted' }} flex min-h-12 items-center gap-3 rounded-[14px] border px-4 py-3 text-sm">
                                <span
                                    class="{{ $available ? 'bg-primary text-white' : 'bg-sage-alt text-border-muted' }} flex size-6 shrink-0 items-center justify-center rounded-full">
                                    @if ($available)
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="m5 12 4 4L19 6" />
                                        </svg>
                                    @else
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="M6 6l12 12M18 6 6 18" />
                                        </svg>
                                    @endif
                                </span>
                                {{ $facility->nama_fasilitas }}
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 pt-8 sm:flex-row sm:justify-end">
                    <button type="button" data-delete-cafe
                        class="inline-flex min-h-12 items-center justify-center gap-2 rounded-[14px] cursor-pointer border border-danger bg-surface px-8 py-3.5 text-sm font-semibold text-danger transition hover:bg-danger hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-danger focus-visible:ring-offset-2">
                        <svg class="size-[18px]" viewBox="0 0 18 18" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M0.672852 2.79785H12.0062M4.92285 5.63118V9.88118M7.75618 5.63118V9.88118M2.08952 2.79785L2.79785 11.2979C2.79785 11.4857 2.87248 11.6659 3.00532 11.7987C3.13816 11.9316 3.31832 12.0062 3.50618 12.0062H9.17285C9.36071 12.0062 9.54088 11.9316 9.67372 11.7987C9.80656 11.6659 9.88118 11.4857 9.88118 11.2979L10.5895 2.79785M4.21452 2.79785V0.672852H8.46452V2.79785" />
                        </svg>
                        Hapus
                    </button>
                    <a href="{{ route('admin.cafe.edit', $cafe) }}"
                        class="inline-flex min-h-12 items-center justify-center gap-2 rounded-[14px] bg-primary px-8 py-3.5 text-sm font-semibold text-white shadow-[0_8px_18px_rgba(78,101,70,0.22)] transition hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                        <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 20h4l10-10-4-4L4 16v4ZM14 6l4 4" />
                        </svg>
                        Edit
                    </a>
                </div>
            </div>
        </article>
    </div>

    <dialog id="delete-cafe-dialog"
        class="m-auto w-[calc(100%-2rem)] max-w-[450px] rounded-[22px] border border-border bg-surface pt-4 pb-4 text-foreground shadow-[0_24px_70px_rgba(60,40,30,0.22)] backdrop:bg-black/40">
        <form method="POST" action="{{ route('admin.cafe.destroy', $cafe) }}" class="p-6 sm:p-8">
            @csrf
            @method('DELETE')
            <h2 class="text-center text-lg font-semibold text-foreground">Apakah kamu yakin ingin hapus data ini?</h2>
            <div class="flex flex-col gap-3 sm:flex-row mt-10">
                <button type="submit"
                    class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-[14px] cursor-pointer border border-danger bg-surface px-5 text-sm font-semibold text-danger transition hover:bg-danger hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-danger focus-visible:ring-offset-2">
                    <svg class="size-[18px]" viewBox="0 0 18 18" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M0.672852 2.79785H12.0062M4.92285 5.63118V9.88118M7.75618 5.63118V9.88118M2.08952 2.79785L2.79785 11.2979C2.79785 11.4857 2.87248 11.6659 3.00532 11.7987C3.13816 11.9316 3.31832 12.0062 3.50618 12.0062H9.17285C9.36071 12.0062 9.54088 11.9316 9.67372 11.7987C9.80656 11.6659 9.88118 11.4857 9.88118 11.2979L10.5895 2.79785M4.21452 2.79785V0.672852H8.46452V2.79785" />
                    </svg>
                    Hapus
                </button>
                <button type="button" data-close-delete
                    class="inline-flex min-h-11 flex-1 items-center justify-center rounded-[14px] cursor-pointer bg-primary px-5 text-sm font-semibold text-white transition hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    Batal
                </button>
            </div>
        </form>
    </dialog>

    <script>
        const deleteDialog = document.getElementById('delete-cafe-dialog');
        const deleteButton = document.querySelector('[data-delete-cafe]');
        const closeDeleteButton = document.querySelector('[data-close-delete]');

        deleteButton.addEventListener('click', () => deleteDialog.showModal());
        closeDeleteButton.addEventListener('click', () => deleteDialog.close());
        deleteDialog.addEventListener('click', (event) => {
            if (event.target === deleteDialog) {
                deleteDialog.close();
            }
        });
    </script>
@endsection
