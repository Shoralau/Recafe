@extends('layouts.user')

@section('title', 'Informasi Akun - Recafe')

@section('user-content')
<div
        class="-mx-4 -my-8 min-h-screen bg-[url('/assets/images/tanaman1.png')] bg-cover bg-center bg-background px-4 py-8 sm:-mx-8 sm:-my-10 sm:px-8 sm:py-10 lg:-mx-12 lg:-my-12 lg:px-12 lg:py-12 lg:bg-fixed">
    <div class="mx-auto max-w-[760px]">
        <section class="overflow-hidden rounded-[28px] border border-border bg-surface shadow-[0_18px_40px_rgba(90,59,46,0.07)]">
            <div class="relative flex min-h-[124px] items-end overflow-hidden px-6 py-7 sm:min-h-[150px] sm:px-10 sm:py-8">
                <img src="{{ asset('assets/images/tanaman2.png') }}"
                    alt="" class="absolute inset-0 h-full w-full object-cover" />
                <div
                    class="absolute inset-0 bg-[linear-gradient(180deg,var(--color-overlay-strong)_0%,var(--color-overlay-soft)_100%)]">
                </div>
                <h1 class="relative text-3xl font-bold text-surface sm:text-[34px]">Informasi akun</h1>
            </div>

            <div class="px-5 py-4 sm:px-10">
                <dl>
                    <div class="grid gap-1 border-b border-border-input py-5 sm:grid-cols-[180px_minmax(0,1fr)] sm:items-center sm:gap-4 sm:py-6">
                        <dt class="text-sm text-muted">Email</dt>
                        <dd class="break-all text-base text-foreground">{{ auth()->user()?->email }}</dd>
                    </div>
                    <div class="grid gap-1 border-b border-border-input py-5 sm:grid-cols-[180px_minmax(0,1fr)] sm:items-center sm:gap-4 sm:py-6">
                        <dt class="text-sm text-muted">Username</dt>
                        <dd class="text-base text-foreground">{{ auth()->user()?->username }}</dd>
                    </div>
                    <div class="grid gap-1 border-b border-border-input py-5 sm:grid-cols-[180px_minmax(0,1fr)] sm:items-center sm:gap-4 sm:py-6">
                        <dt class="text-sm text-muted">Alamat</dt>
                        <dd class="text-base leading-6 text-foreground">
                            {{ $alamat ?: 'Belum ada alamat preferensi.' }}
                        </dd>
                    </div>
                </dl>

                <div class="flex justify-end pt-8 pb-10">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="inline-flex min-h-12 items-center justify-center gap-2 rounded-[14px] bg-primary px-8 py-3.5 text-sm font-semibold text-white shadow-[0_8px_18px_rgba(78,101,70,0.22)] transition hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                            <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M10 5H5v14h5M14 8l4 4-4 4M18 12H9" />
                            </svg>
                            Keluar dari akun
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
