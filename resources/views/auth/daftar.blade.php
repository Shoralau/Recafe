@extends('layouts.main')

@section('title', 'Daftar - Recafe')

@section('content')
    <main class="grid min-h-screen bg-background lg:grid-cols-[54%_46%]">
        <section class="flex min-h-screen flex-col px-6 py-8 sm:px-12 sm:py-10 lg:px-[12.5%] lg:py-9">
            <a href="/" class="w-fit" aria-label="Recafe, kembali ke beranda">
                <span class="block text-[30px] font-bold leading-none text-primary-alt sm:text-[32px]">Recafe.</span>
                <span class="mt-2 block text-[9px] font-medium tracking-wide text-foreground-alt">
                    REKOMENDASI CAFE SURABAYA
                </span>
            </a>

            <div class="flex flex-1 items-center py-10 lg:py-8">
                <div class="w-full max-w-[414px]">
                    <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-primary-alt sm:text-[13px]">
                        Gabung bersama Recafe
                    </p>
                    <h1 class="text-3xl font-bold leading-tight text-foreground sm:text-[30px]">
                        Buat akun baru.
                    </h1>

                    <form method="POST" action="{{ route('daftar.store') }}" class="mt-8 space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="mb-2 block text-xs font-medium text-foreground">
                                Email
                            </label>
                            <input id="email" name="email" type="email" autocomplete="email"
                                value="{{ old('email') }}" placeholder="Masukkan alamat email"
                                class="h-11 w-full rounded-lg border border-border bg-surface px-3.5 text-sm text-foreground outline-none transition placeholder:text-placeholder focus:border-primary focus:ring-2 focus:ring-primary/20 sm:h-11" />
                            @error('email')
                                <p class="mt-2 text-xs text-danger" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="username" class="mb-2 block text-xs font-medium text-foreground">
                                Username
                            </label>
                            <input id="username" name="username" type="text" autocomplete="username"
                                value="{{ old('username') }}" placeholder="Buat username"
                                class="h-11 w-full rounded-lg border border-border bg-surface px-3.5 text-sm text-foreground outline-none transition placeholder:text-placeholder focus:border-primary focus:ring-2 focus:ring-primary/20 sm:h-11" />
                            @error('username')
                                <p class="mt-2 text-xs text-danger" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-xs font-medium text-foreground">
                                Password
                            </label>
                            <div class="relative">
                                <input id="password" name="password" type="password" autocomplete="new-password"
                                    placeholder="Buat password"
                                    class="h-11 w-full rounded-lg border border-border bg-surface px-3.5 pr-24 text-sm text-foreground outline-none transition placeholder:text-placeholder focus:border-primary focus:ring-2 focus:ring-primary/20 sm:h-11" />
                                <button id="password-visibility" type="button"
                                    class="absolute inset-y-0 right-0 rounded-r-lg px-4 text-xs font-semibold text-primary-deep transition hover:text-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary"
                                    aria-controls="password" aria-label="Tampilkan password" aria-pressed="false">
                                    Lihat
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-2 text-xs text-danger" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="h-11 w-full rounded-lg bg-primary px-6 text-sm font-semibold text-white transition hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                            Daftar
                        </button>
                    </form>

                    <p class="mt-5 flex flex-wrap items-center gap-x-1 text-xs leading-5 text-foreground-alt sm:text-[13px]">
                        <span>Sudah punya akun?</span>
                        <a href="{{ route('login') }}"
                            class="font-semibold text-primary transition hover:text-primary-hover focus:outline-none focus-visible:underline">
                            Masuk ke Login
                        </a>
                    </p>
                </div>
            </div>
        </section>

        <aside class="relative hidden min-h-screen overflow-hidden bg-sage lg:block" aria-hidden="true">
            <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1600&q=85"
                alt="" class="absolute inset-0 h-full w-full object-cover" />
            <div class="absolute inset-0 bg-foreground/10"></div>
        </aside>
    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordVisibility = document.getElementById('password-visibility');

        passwordVisibility.addEventListener('click', () => {
            const shouldShowPassword = passwordInput.type === 'password';

            passwordInput.type = shouldShowPassword ? 'text' : 'password';
            passwordVisibility.textContent = shouldShowPassword ? 'Sembunyikan' : 'Lihat';
            passwordVisibility.setAttribute('aria-label', shouldShowPassword ? 'Sembunyikan password' :
                'Tampilkan password');
            passwordVisibility.setAttribute('aria-pressed', String(shouldShowPassword));
        });
    </script>
@endsection
