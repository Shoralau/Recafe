@extends('layouts.main')

@section('title', 'Masuk - Recafe')

@section('content')
    <main class="grid min-h-screen bg-background lg:grid-cols-[52.78%_47.22%]">
        <section class="flex min-h-screen flex-col px-6 py-8 sm:px-12 sm:py-10 lg:px-[13.7%] lg:py-12">
            <a href="/" class="w-fit" aria-label="Recafe, kembali ke beranda">
                <span class="block text-[30px] font-bold leading-none text-primary-alt sm:text-[32px]">Recafe.</span>
                <span class="mt-2 block text-[9px] font-medium tracking-wide text-foreground-alt">
                    REKOMENDASI CAFE SURABAYA
                </span>
            </a>

            <div class="flex flex-1 items-center py-10 lg:py-0">
                <div class="w-full max-w-[414px]">
                    <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-primary-alt sm:text-[13px]">
                        Selamat datang kembali
                    </p>
                    <h1 class="text-3xl font-bold leading-tight text-foreground sm:text-[30px]">
                        Masuk ke Recafe.
                    </h1>
                    <p class="mt-1 text-sm leading-6 text-foreground-alt">
                        Masuk untuk menemukan cafe yang sesuai dengan preferensimu.
                    </p>

                    @if (session('status'))
                        <div class="mb-6 rounded-lg border border-primary-alt bg-sage px-4 py-3 text-sm text-primary-deep"
                            role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="mt-10 space-y-6">
                        @csrf
                        <div>
                            <label for="username" class="mb-2 block text-xs font-medium text-foreground">
                                Username
                            </label>
                            <input id="username" name="username" type="text" autocomplete="username"
                                value="{{ old('username') }}" placeholder="Masukkan username"
                                class="h-11 w-full rounded-lg border border-border-muted bg-surface px-3.5 text-sm text-foreground outline-none transition placeholder:text-placeholder focus:border-primary focus:ring-2 focus:ring-primary/20 sm:h-12" />
                            @error('username')
                                <p class="mt-2 text-xs text-danger" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-xs font-medium text-foreground">
                                Password
                            </label>
                            <div class="relative">
                                <input id="password" name="password" type="password" autocomplete="current-password"
                                    placeholder="Masukkan password"
                                    class="h-11 w-full rounded-lg border border-border-muted bg-surface px-3.5 pr-16 text-sm text-foreground outline-none transition placeholder:text-placeholder focus:border-primary focus:ring-2 focus:ring-primary/20 sm:h-12" />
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
                            class="h-11 w-full rounded-lg bg-primary px-6 text-sm font-semibold text-white transition hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 sm:h-[42px]">
                            Login
                        </button>
                    </form>

                    <div class="mt-8 border-t border-divider pt-7">
                        <p class="text-sm text-foreground-alt">Belum punya akun?</p>
                        <a href="{{ route('daftar') }}"
                            class="mt-4 inline-flex min-h-9 cursor-pointer items-center justify-center rounded-lg border border-primary-alt bg-surface px-4 py-2 text-xs font-semibold text-primary-alt transition hover:bg-primary hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                            Daftar
                        </a>
                    </div>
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
