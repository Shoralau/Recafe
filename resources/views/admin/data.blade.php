@extends('layouts.admin')

@section('title', 'Data Cafe - Recafe')

@section('admin-content')
    <div class="mx-auto max-w-[1200px]">
        <h1 class="text-2xl font-bold text-foreground sm:text-[34px]">Data cafe</h1>

        @if (session('status'))
            <div class="mt-6 rounded-lg border border-primary-alt bg-sage px-4 py-3 text-sm text-primary-deep"
                role="status">
                {{ session('status') }}
            </div>
        @endif

        <div class="mt-8 space-y-4 md:hidden">
            @forelse ($cafes as $cafe)
                <article class="rounded-2xl border border-border bg-surface p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold text-primary-dark">{{ $cafe->id_cafe }}</p>
                            <h2 class="mt-1 text-base font-bold text-foreground">{{ $cafe->nama_cafe }}</h2>
                        </div>
                        <span class="flex items-center gap-1 text-sm font-bold text-accent">
                            <svg class="size-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m12 2.5 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5-5.8-3.1-5.8 3.1 1.1-6.5-4.7-4.6 6.5-.9L12 2.5Z" />
                            </svg>
                            {{ number_format($cafe->rating, 1, ',', '.') }}
                        </span>
                    </div>

                    <p class="mt-3 text-sm leading-5 text-muted">{{ $cafe->alamat_cafe }}</p>
                    <p class="mt-3 text-sm font-medium text-foreground">
                        Rp {{ number_format($cafe->harga_terendah, 0, ',', '.') }} –
                        {{ number_format($cafe->harga_tertinggi, 0, ',', '.') }}
                    </p>

                    <div class="mt-5 flex gap-2 border-t border-border pt-4">
                        <a href="{{ route('admin.cafe.show', $cafe) }}"
                            class="inline-flex min-h-9 flex-1 items-center justify-center rounded-full border border-primary px-4 text-[13px] font-semibold text-primary">
                            Detail
                        </a>
                        <a href="{{ route('admin.cafe.edit', $cafe) }}"
                            class="inline-flex min-h-9 flex-1 items-center justify-center rounded-full border border-primary bg-primary px-4 text-[13px] font-semibold text-white">
                            Edit
                        </a>
                    </div>
                </article>
            @empty
                <p class="rounded-2xl border border-border bg-surface px-5 py-12 text-center text-sm text-muted">
                    Belum ada data cafe.
                </p>
            @endforelse
        </div>

        <div class="mt-8 hidden overflow-hidden rounded-3xl border border-border bg-surface md:block">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[980px] border-collapse text-left">
                    <thead class="bg-sage-alt text-xs font-bold text-primary-dark">
                        <tr>
                            <th class="px-5 py-4">ID</th>
                            <th class="px-5 py-4">Nama cafe</th>
                            <th class="px-5 py-4">Alamat</th>
                            <th class="px-5 py-4">Rentang harga</th>
                            <th class="px-5 py-4">Rating</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($cafes as $cafe)
                            <tr class="transition">
                                <td class="px-5 py-6 text-sm font-bold text-primary-dark">{{ $cafe->id_cafe }}</td>
                                <td class="px-5 py-6 text-[15px] font-bold text-foreground">{{ $cafe->nama_cafe }}</td>
                                <td class="max-w-[260px] px-5 py-6 text-sm leading-5 text-muted">{{ $cafe->alamat_cafe }}</td>
                                <td class="whitespace-nowrap px-5 py-6 text-sm text-foreground">
                                    Rp {{ number_format($cafe->harga_terendah, 0, ',', '.') }} –
                                    {{ number_format($cafe->harga_tertinggi, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-6">
                                    <span class="flex items-center gap-1.5 text-sm font-bold text-accent">
                                        <svg class="size-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="m12 2.5 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5-5.8-3.1-5.8 3.1 1.1-6.5-4.7-4.6 6.5-.9L12 2.5Z" />
                                        </svg>
                                        {{ number_format($cafe->rating, 1, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-5 py-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.cafe.show', $cafe) }}"
                                            class="inline-flex min-h-9 items-center justify-center rounded-full border border-primary px-4 text-[13px] font-semibold text-primary transition hover:bg-primary hover:text-white">
                                            Detail
                                        </a>
                                        <a href="{{ route('admin.cafe.edit', $cafe) }}"
                                            class="inline-flex min-h-9 items-center justify-center rounded-full border border-primary bg-primary px-4 text-[13px] font-semibold text-white transition hover:bg-primary-hover">
                                            Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-sm text-muted">
                                    Belum ada data cafe.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
