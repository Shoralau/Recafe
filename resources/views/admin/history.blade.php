@extends('layouts.admin')

@section('title', 'History Data Cafe - Recafe')

@section('admin-content')
    <div class="mx-auto max-w-[1200px]">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-foreground sm:text-[34px]">History data cafe</h1>
                <p class="mt-2 text-sm text-muted">
                    Riwayat penambahan, perubahan, dan penghapusan data cafe.
                </p>
            </div>

            <div class="relative w-full sm:w-auto">
                <button id="date-range-button" type="button"
                    class="flex min-h-11 w-full items-center justify-center gap-2 rounded-full border border-border-input bg-surface px-5 text-sm font-medium text-foreground transition hover:border-primary hover:text-primary sm:w-auto"
                    aria-expanded="false" aria-controls="date-range-panel">
                    <svg class="size-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M16 3v4M8 3v4M3 10h18" />
                    </svg>
                    <span id="date-range-label">1 Des 2026 - 31 Des 2026</span>
                </button>

                <div id="date-range-panel"
                    class="absolute right-0 z-20 mt-2 hidden w-full min-w-[280px] rounded-2xl border border-border bg-surface p-4 shadow-[0_18px_40px_rgba(90,59,46,0.16)] sm:w-[340px]">
                    <div class="grid gap-3">
                        <div class="flex items-center justify-between">
                            <button id="calendar-prev" type="button"
                                class="flex size-9 items-center justify-center rounded-full text-primary transition hover:bg-sage-soft"
                                aria-label="Bulan sebelumnya">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                            </button>
                            <p id="calendar-month" class="text-sm font-semibold text-foreground"></p>
                            <button id="calendar-next" type="button"
                                class="flex size-9 items-center justify-center rounded-full text-primary transition hover:bg-sage-soft"
                                aria-label="Bulan berikutnya">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        </div>
                        <div class="grid grid-cols-7 text-center text-[10px] font-semibold text-muted">
                            @foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $weekday)
                                <span>{{ $weekday }}</span>
                            @endforeach
                        </div>
                        <div id="calendar-grid"
                            class="grid grid-cols-7 gap-1 touch-none select-none"
                            aria-label="Pilih rentang tanggal">
                        </div>
                        <button id="apply-date-range" type="button"
                            class="mt-1 inline-flex min-h-11 items-center justify-center rounded-xl bg-primary px-5 text-sm font-semibold text-white transition hover:bg-primary-hover">
                            Terapkan tanggal
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <section class="mt-8 overflow-hidden rounded-[24px] border border-border bg-surface">
            <div class="flex items-center justify-between gap-4 px-5 py-5 sm:px-6">
                <h2 class="text-lg font-semibold text-foreground">Aktivitas terbaru</h2>
                <span class="rounded-full bg-primary px-3 py-1 text-xs font-semibold text-white">
                    {{ $totalActivities }} aktivitas
                </span>
            </div>

            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[960px] border-collapse text-left">
                    <thead class="bg-sage-alt text-xs font-bold text-primary-dark">
                        <tr>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Data cafe</th>
                            <th class="px-6 py-4">Aktivitas</th>
                            <th class="px-6 py-4">Ringkasan perubahan</th>
                            <th class="px-6 py-4">Oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($histories as $history)
                            <tr class="transition hover:bg-sage-soft">
                                <td class="px-6 py-5">
                                    <p class="text-sm font-medium text-foreground">{{ $history['date'] }}</p>
                                    <p class="mt-1 text-xs text-muted">{{ $history['time'] }}</p>
                                </td>
                                <td class="px-6 py-5">
                                    <p class="text-sm font-medium text-foreground">{{ $history['cafe'] }}</p>
                                    <p class="mt-1 text-xs text-muted">{{ $history['id'] }}</p>
                                </td>
                                <td class="px-6 py-5">
                                    @php
                                        $activityClass = match ($history['activity']) {
                                            'Ditambahkan' => 'bg-sage-alt text-primary-dark',
                                            'Dihapus' => 'bg-background text-danger',
                                            default => 'bg-surface-muted text-foreground',
                                        };
                                    @endphp
                                    <span
                                        class="{{ $activityClass }} inline-flex rounded-full px-3 py-1 text-xs font-semibold">
                                        {{ $history['activity'] }}
                                    </span>
                                </td>
                                <td class="max-w-[360px] px-6 py-5 text-sm leading-5 text-foreground">
                                    {{ $history['summary'] }}
                                </td>
                                <td class="px-6 py-5 text-xs text-muted">Admin</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-border md:hidden">
                @foreach ($histories as $history)
                    <article class="p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-foreground">{{ $history['date'] }}</p>
                                <p class="mt-1 text-xs text-muted">{{ $history['time'] }}</p>
                            </div>
                            @php
                                $activityClass = match ($history['activity']) {
                                    'Ditambahkan' => 'bg-sage-alt text-primary-dark',
                                    'Dihapus' => 'bg-background text-danger',
                                    default => 'bg-surface-muted text-foreground',
                                };
                            @endphp
                            <span class="{{ $activityClass }} rounded-full px-3 py-1 text-xs font-semibold">
                                {{ $history['activity'] }}
                            </span>
                        </div>
                        <p class="mt-4 text-sm font-semibold text-foreground">{{ $history['cafe'] }}</p>
                        <p class="mt-1 text-xs text-muted">{{ $history['id'] }} · Admin</p>
                        <p class="mt-3 text-sm leading-5 text-foreground">{{ $history['summary'] }}</p>
                    </article>
                @endforeach
            </div>

            <footer
                class="flex flex-col gap-3 border-t border-border px-5 py-4 text-xs text-muted sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <span>1-8 dari {{ $totalActivities }} aktivitas</span>
                <div class="flex items-center gap-2">
                    <button type="button"
                        class="flex size-10 items-center justify-center rounded-lg border border-border text-muted">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </button>
                    <button type="button"
                        class="flex size-10 items-center justify-center rounded-lg bg-primary text-xs font-semibold text-white">
                        1
                    </button>
                    <button type="button"
                        class="flex size-10 items-center justify-center rounded-lg border border-border text-foreground">
                        2
                    </button>
                    <span>...</span>
                    <button type="button"
                        class="flex size-10 items-center justify-center rounded-lg border border-border text-foreground">
                        5
                    </button>
                    <button type="button"
                        class="flex size-10 items-center justify-center rounded-lg border border-border text-muted">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </footer>
        </section>
    </div>

    <script>
        const dateRangeButton = document.getElementById('date-range-button');
        const dateRangePanel = document.getElementById('date-range-panel');
        const dateRangeLabel = document.getElementById('date-range-label');
        const calendarGrid = document.getElementById('calendar-grid');
        const calendarMonth = document.getElementById('calendar-month');
        const calendarPrev = document.getElementById('calendar-prev');
        const calendarNext = document.getElementById('calendar-next');
        const applyDateRange = document.getElementById('apply-date-range');

        const formatDate = (date) => new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'short',
            year: 'numeric',
        }).format(date);

        const toDateKey = (date) => {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');

            return `${year}-${month}-${day}`;
        };

        const parseDateKey = (dateKey) => {
            const [year, month, day] = dateKey.split('-').map(Number);

            return new Date(year, month - 1, day);
        };

        let visibleMonth = new Date(2026, 11, 1);
        let rangeStart = parseDateKey('2026-12-01');
        let rangeEnd = parseDateKey('2026-12-31');
        let dragging = false;

        const renderCalendar = () => {
            calendarMonth.textContent = new Intl.DateTimeFormat('id-ID', {
                month: 'long',
                year: 'numeric',
            }).format(visibleMonth);
            calendarGrid.innerHTML = '';

            const firstDay = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth(), 1);
            const startDate = new Date(firstDay);
            startDate.setDate(firstDay.getDate() - firstDay.getDay());

            for (let index = 0; index < 42; index++) {
                const date = new Date(startDate);
                date.setDate(startDate.getDate() + index);
                const dateKey = toDateKey(date);
                const inRange = date >= rangeStart && date <= rangeEnd;
                const isStart = toDateKey(rangeStart) === dateKey;
                const isEnd = toDateKey(rangeEnd) === dateKey;
                const isOutsideMonth = date.getMonth() !== visibleMonth.getMonth();
                const button = document.createElement('button');

                button.type = 'button';
                button.dataset.calendarDay = dateKey;
                button.textContent = String(date.getDate());
                button.className =
                    'flex size-9 items-center justify-center rounded-lg text-xs font-medium transition ' +
                    (inRange ? 'bg-sage-alt text-primary-dark ' : 'text-foreground hover:bg-sage-soft ') +
                    (isStart || isEnd ? 'bg-primary text-white hover:bg-primary ' : '') +
                    (isOutsideMonth ? 'opacity-40 ' : '');
                button.setAttribute('aria-pressed', String(inRange));
                calendarGrid.appendChild(button);
            }
        };

        const updateRange = (dateKey) => {
            const selectedDate = parseDateKey(dateKey);

            if (dragging) {
                rangeEnd = selectedDate;
            } else {
                rangeStart = selectedDate;
                rangeEnd = selectedDate;
            }

            if (rangeStart > rangeEnd) {
                [rangeStart, rangeEnd] = [rangeEnd, rangeStart];
            }

            renderCalendar();
        };

        dateRangeButton.addEventListener('click', () => {
            const isOpen = !dateRangePanel.classList.contains('hidden');
            dateRangePanel.classList.toggle('hidden', isOpen);
            dateRangeButton.setAttribute('aria-expanded', String(!isOpen));
        });

        calendarPrev.addEventListener('click', () => {
            visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() - 1, 1);
            renderCalendar();
        });

        calendarNext.addEventListener('click', () => {
            visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() + 1, 1);
            renderCalendar();
        });

        calendarGrid.addEventListener('pointerdown', (event) => {
            const dayButton = event.target.closest('[data-calendar-day]');

            if (!dayButton) {
                return;
            }

            event.preventDefault();
            dragging = true;
            rangeStart = parseDateKey(dayButton.dataset.calendarDay);
            rangeEnd = rangeStart;
            renderCalendar();
        });

        document.addEventListener('pointermove', (event) => {
            if (!dragging) {
                return;
            }

            const dayButton = document.elementFromPoint(event.clientX, event.clientY)
                ?.closest('[data-calendar-day]');

            if (dayButton && calendarGrid.contains(dayButton)) {
                rangeEnd = parseDateKey(dayButton.dataset.calendarDay);

                if (rangeStart > rangeEnd) {
                    [rangeStart, rangeEnd] = [rangeEnd, rangeStart];
                }

                renderCalendar();
            }
        });

        document.addEventListener('pointerup', () => {
            dragging = false;
        });

        applyDateRange.addEventListener('click', () => {
            dateRangeLabel.textContent = `${formatDate(rangeStart)} - ${formatDate(rangeEnd)}`;
            dateRangePanel.classList.add('hidden');
            dateRangeButton.setAttribute('aria-expanded', 'false');
        });

        document.addEventListener('click', (event) => {
            if (!dateRangePanel.contains(event.target) && !dateRangeButton.contains(event.target)) {
                dateRangePanel.classList.add('hidden');
                dateRangeButton.setAttribute('aria-expanded', 'false');
            }
        });

        renderCalendar();
    </script>
@endsection
