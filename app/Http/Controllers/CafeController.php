<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use App\Models\CafeHistory;
use App\Models\Fasilitas;
use DateTimeImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CafeController extends Controller
{
    public function index(): View
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        return view('admin.data', [
            'cafes' => Cafe::query()->orderBy('id_cafe')->get(),
        ]);
    }

    public function create(): View
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        return view('admin.cafe-create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $validated = $request->validate([
            'nama_cafe' => ['required', 'string', 'max:100'],
            'alamat_cafe' => ['required', 'string'],
            'harga_terendah' => ['required', 'integer', 'min:0'],
            'harga_tertinggi' => ['required', 'integer', 'min:0'],
            'rating' => ['required', 'numeric', 'min:0', 'max:5'],
            'foto_cafe' => ['nullable', 'image', 'max:2048'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', 'max:50'],
        ], [
            'nama_cafe.required' => 'Nama cafe wajib diisi.',
            'alamat_cafe.required' => 'Alamat wajib diisi.',
            'harga_terendah.required' => 'Harga terendah wajib diisi.',
            'harga_tertinggi.required' => 'Harga tertinggi wajib diisi.',
            'rating.required' => 'Rating wajib diisi.',
            'foto_cafe.image' => 'File harus berupa gambar.',
            'foto_cafe.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $fotoCafe = 'assets/images/cafe1.png';

        if ($request->hasFile('foto_cafe')) {
            $fotoCafe = $request->file('foto_cafe')->store('cafe', 'public');
        }

        $enriched = $this->fetchGoogleMapsData($validated['nama_cafe'], $validated['alamat_cafe']);

        $cafe = Cafe::create([
            'id_cafe' => $this->generateIdCafe(),
            'nama_cafe' => $validated['nama_cafe'],
            'alamat_cafe' => $validated['alamat_cafe'],
            'latitude' => $enriched['latitude'] ?? 0,
            'longitude' => $enriched['longitude'] ?? 0,
            'harga_terendah' => $validated['harga_terendah'],
            'harga_tertinggi' => $validated['harga_tertinggi'],
            'rating' => $validated['rating'],
            'rata_pengunjung' => $enriched['rata_pengunjung'] ?? 0,
            'foto_cafe' => $fotoCafe,
        ]);

        $this->syncFacilities($cafe, $validated['facilities'] ?? []);

        $this->logHistory($cafe->id_cafe, $cafe->nama_cafe, 'Ditambahkan', 'Data cafe baru ditambahkan.');

        $status = $enriched === null
            ? 'Data cafe berhasil ditambahkan (data Google Maps tidak tersedia).'
            : 'Data cafe berhasil ditambahkan.';

        return redirect()
            ->route('admin.data')
            ->with('status', $status);
    }

    public function show(Cafe $cafe): View
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $cafe->load('fasilitas');

        $photoUrl = $this->resolvePhotoUrl($cafe->foto_cafe);

        $facilities = Fasilitas::query()->orderBy('id_fasilitas')->get();

        if ($facilities->isEmpty()) {
            $facilities = collect([
                ['id_fasilitas' => 'TOILET', 'nama_fasilitas' => 'Toilet'],
                ['id_fasilitas' => 'WIFI', 'nama_fasilitas' => 'Wi-Fi'],
                ['id_fasilitas' => 'PARKIR', 'nama_fasilitas' => 'Parkir'],
                ['id_fasilitas' => 'LAPTOP', 'nama_fasilitas' => 'Cocok untuk laptop'],
                ['id_fasilitas' => 'ANAK', 'nama_fasilitas' => 'Cocok untuk anak-anak'],
                ['id_fasilitas' => 'OUTDOOR', 'nama_fasilitas' => 'Tempat duduk area terbuka'],
                ['id_fasilitas' => 'LIVE', 'nama_fasilitas' => 'Pertunjukan live'],
            ])->map(fn (array $facility): object => (object) $facility);
        }

        $availableFacilityIds = $cafe->fasilitas
            ->filter(fn (Fasilitas $facility): bool => (bool) $facility->pivot->status_fascafe)
            ->pluck('id_fasilitas')
            ->all();

        return view('admin.cafe-show', [
            'cafe' => $cafe,
            'photoUrl' => $photoUrl,
            'facilities' => $facilities,
            'availableFacilityIds' => $availableFacilityIds,
        ]);
    }

    public function edit(Cafe $cafe): View
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        return view('admin.cafe-edit', [
            'cafe' => $cafe,
            'photoUrl' => $this->resolvePhotoUrl($cafe->foto_cafe),
        ]);
    }

    public function update(Request $request, Cafe $cafe): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $validated = $request->validate([
            'nama_cafe' => ['required', 'string', 'max:100'],
            'alamat_cafe' => ['required', 'string'],
            'harga_terendah' => ['required', 'integer', 'min:0'],
            'harga_tertinggi' => ['required', 'integer', 'min:0'],
            'rating' => ['required', 'numeric', 'min:0', 'max:5'],
            'foto_cafe' => ['nullable', 'image', 'max:2048'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', 'max:50'],
        ], [
            'nama_cafe.required' => 'Nama cafe wajib diisi.',
            'alamat_cafe.required' => 'Alamat wajib diisi.',
            'foto_cafe.image' => 'File harus berupa gambar.',
            'foto_cafe.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $fotoCafe = $cafe->foto_cafe;

        if ($request->hasFile('foto_cafe')) {
            if (Storage::disk('public')->exists($cafe->foto_cafe)) {
                Storage::disk('public')->delete($cafe->foto_cafe);
            }

            $fotoCafe = $request->file('foto_cafe')->store('cafe', 'public');
        }

        $enriched = $this->fetchGoogleMapsData($validated['nama_cafe'], $validated['alamat_cafe']);

        $cafe->update([
            'nama_cafe' => $validated['nama_cafe'],
            'alamat_cafe' => $validated['alamat_cafe'],
            'latitude' => $enriched['latitude'] ?? $cafe->latitude,
            'longitude' => $enriched['longitude'] ?? $cafe->longitude,
            'harga_terendah' => $validated['harga_terendah'],
            'harga_tertinggi' => $validated['harga_tertinggi'],
            'rating' => $validated['rating'],
            'rata_pengunjung' => $enriched['rata_pengunjung'] ?? $cafe->rata_pengunjung,
            'foto_cafe' => $fotoCafe,
        ]);

        $this->syncFacilities($cafe, $validated['facilities'] ?? []);

        $this->logHistory($cafe->id_cafe, $cafe->nama_cafe, 'Diubah', 'Data cafe diperbarui.');

        $status = $enriched === null
            ? 'Data cafe berhasil diperbarui (data Google Maps tidak tersedia).'
            : 'Data cafe berhasil diperbarui.';

        return redirect()
            ->route('admin.data')
            ->with('status', $status);
    }

    public function destroy(Cafe $cafe): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $idCafe = $cafe->id_cafe;
        $namaCafe = $cafe->nama_cafe;

        $cafe->delete();

        $this->logHistory($idCafe, $namaCafe, 'Dihapus', 'Data cafe dihapus dari daftar.');

        return redirect()->route('admin.data');
    }

    /**
     * Tampilkan riwayat aktivitas data cafe dengan paginasi 8 baris per
     * halaman dan filter rentang tanggal lewat parameter `dari` & `sampai`.
     */
    public function history(Request $request): View
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $perPage = 8;
        $tanggalAwal = $this->parseDateFilter($request->query('dari'));
        $tanggalAkhir = $this->parseDateFilter($request->query('sampai'));

        if ($tanggalAwal !== null && $tanggalAkhir !== null && $tanggalAwal > $tanggalAkhir) {
            [$tanggalAwal, $tanggalAkhir] = [$tanggalAkhir, $tanggalAwal];
        }

        $query = CafeHistory::query()->latest('created_at');

        if ($tanggalAwal !== null) {
            $query->whereDate('created_at', '>=', $tanggalAwal);
        }

        if ($tanggalAkhir !== null) {
            $query->whereDate('created_at', '<=', $tanggalAkhir);
        }

        $paginator = $query->paginate($perPage);

        $histories = $paginator->getCollection()
            ->map(fn (CafeHistory $history): array => [
                'date' => $history->created_at->format('d M Y'),
                'time' => $history->created_at->format('H.i').' WIB',
                'cafe' => $history->nama_cafe,
                'id' => $history->id_cafe ?? '-',
                'activity' => $history->aktivitas,
                'summary' => $history->ringkasan,
            ])
            ->all();

        return view('admin.history', [
            'histories' => $histories,
            'totalActivities' => $paginator->total(),
            'currentPage' => $paginator->currentPage(),
            'totalPages' => $paginator->lastPage(),
            'pageLinks' => $this->paginationWindow($paginator->currentPage(), $paginator->lastPage()),
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'dateRangeLabel' => $this->formatDateRangeLabel($tanggalAwal, $tanggalAkhir),
        ]);
    }

    /**
     * Terima nilai `Y-m-d` yang valid, selain itu abaikan (tidak difilter).
     */
    private function parseDateFilter(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value ? $value : null;
    }

    private function formatDateRangeLabel(?string $tanggalAwal, ?string $tanggalAkhir): string
    {
        if ($tanggalAwal === null || $tanggalAkhir === null) {
            return 'Semua tanggal';
        }

        return Carbon::parse($tanggalAwal)->locale('id')->isoFormat('D MMM YYYY')
            .' - '
            .Carbon::parse($tanggalAkhir)->locale('id')->isoFormat('D MMM YYYY');
    }

    /**
     * Susun nomor halaman yang tetap ringkas: halaman pertama, terakhir, dan
     * sekitar halaman aktif dipisahkan elipsis.
     *
     * @return array<int, array{label: string, page: int|null}>
     */
    private function paginationWindow(int $currentPage, int $totalPages): array
    {
        if ($totalPages <= 1) {
            return [];
        }

        $pages = collect([1, $currentPage - 1, $currentPage, $currentPage + 1, $totalPages])
            ->filter(fn (int $page): bool => $page >= 1 && $page <= $totalPages)
            ->unique()
            ->sort()
            ->values();

        $links = [];
        $previous = null;

        foreach ($pages as $page) {
            if ($previous !== null && $page > $previous + 1) {
                $links[] = ['label' => '...', 'page' => null];
            }

            $links[] = ['label' => (string) $page, 'page' => $page];
            $previous = $page;
        }

        return $links;
    }

    public function userShow(Cafe $cafe): View
    {
        abort_unless(Auth::user()?->role === 'user', 403);

        $cafe->load([
            'fasilitas' => fn ($query) => $query->wherePivot('status_fascafe', true),
        ]);

        $photoUrl = str_starts_with($cafe->foto_cafe, 'http')
            ? $cafe->foto_cafe
            : (Storage::disk('public')->exists($cafe->foto_cafe)
                ? asset('storage/'.$cafe->foto_cafe)
                : 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1400&q=85');

        return view('user.detailcafe', [
            'cafe' => $cafe,
            'photoUrl' => $photoUrl,
        ]);
    }

    private function generateIdCafe(): string
    {
        return $this->nextSequentialId(Cafe::class, 'CF');
    }

    private function generateIdFasilitas(): string
    {
        return $this->nextSequentialId(Fasilitas::class, 'FAS');
    }

    /**
     * Susun ID berikutnya secara berurutan mulai dari 1 (CF-001, CF-002, ...)
     * dengan melompati nomor yang sudah terpakai.
     *
     * @param  class-string<Model>  $model
     */
    private function nextSequentialId(string $model, string $prefix): string
    {
        $instance = new $model;
        $pattern = '/^'.preg_quote($prefix, '/').'-(\d+)$/';

        $usedNumbers = $instance->newQuery()
            ->pluck($instance->getKeyName())
            ->map(fn (string $id): ?int => preg_match($pattern, $id, $matches) === 1 ? (int) $matches[1] : null)
            ->filter()
            ->values();

        $sequence = 1;

        while ($usedNumbers->contains($sequence)) {
            $sequence++;
        }

        return sprintf('%s-%03d', $prefix, $sequence);
    }

    private function resolvePhotoUrl(string $fotoCafe): string
    {
        if (str_starts_with($fotoCafe, 'http')) {
            return $fotoCafe;
        }

        if (Storage::disk('public')->exists($fotoCafe)) {
            return asset('storage/'.$fotoCafe);
        }

        return asset('assets/images/cafe1.png');
    }

    private function syncFacilities(Cafe $cafe, array $facilityNames): void
    {
        $cafe->fasilitas()->detach();

        foreach ($facilityNames as $name) {
            $facility = Fasilitas::firstOrCreate(
                ['nama_fasilitas' => $name],
                ['id_fasilitas' => $this->generateIdFasilitas()],
            );

            $cafe->fasilitas()->attach($facility->id_fasilitas, ['status_fascafe' => true]);
        }
    }

    private function logHistory(string $idCafe, string $namaCafe, string $aktivitas, string $ringkasan): void
    {
        CafeHistory::create([
            'id_cafe' => $idCafe,
            'nama_cafe' => $namaCafe,
            'aktivitas' => $aktivitas,
            'ringkasan' => $ringkasan,
            'oleh' => Auth::user()?->username ?? 'Admin',
        ]);
    }

    /**
     * Ambil data cafe yang belum terisi (latitude, longitude, dan persentase
     * pengunjung mingguan) dari Google Maps lewat API Apify.
     *
     * Dikirim dua kata kunci pencarian dalam satu request:
     * 1. Alamat lengkap cafe apa adanya (tanpa penyederhanaan) untuk lokasi.
     * 2. Nama + alamat untuk mengambil data popular times, karena hasil
     *    pencarian alamat saja tidak memiliki `popularTimesHistogram`.
     *
     * `locationQuery` tidak dipakai karena Apify gagal mengeodekode alamat
     * lengkap (geocoding OpenStreetMap).
     *
     * @return array{latitude: float, longitude: float, rata_pengunjung: int}|null
     */
    private function fetchGoogleMapsData(string $namaCafe, string $alamatCafe): ?array
    {
        $token = config('services.apify.token');

        if (! is_string($token) || $token === '') {
            return null;
        }

        try {
            $response = Http::withToken($token)
                ->timeout(180)
                ->post(
                    'https://api.apify.com/v2/acts/'.config('services.apify.google_maps_actor').'/run-sync-get-dataset-items',
                    [
                        'searchStringsArray' => [
                            $alamatCafe,
                            trim($namaCafe.' '.$alamatCafe),
                        ],
                        'maxCrawledPlacesPerSearch' => 1,
                        'scrapePlaceDetailPage' => true,
                        'language' => 'id',
                    ],
                );
        } catch (\Throwable $exception) {
            report($exception);

            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $items = $response->json();

        if (! is_array($items) || $items === []) {
            return null;
        }

        $place = $this->pickPlaceWithVisitorData($items);

        if ($place === null) {
            return null;
        }

        $latitude = $place['location']['lat'] ?? null;
        $longitude = $place['location']['lng'] ?? null;

        if (! is_numeric($latitude) || ! is_numeric($longitude)) {
            return null;
        }

        $histogram = $place['popularTimesHistogram'] ?? null;

        return [
            'latitude' => (float) $latitude,
            'longitude' => (float) $longitude,
            'rata_pengunjung' => is_array($histogram) ? $this->calculateWeeklyVisitorPercentage($histogram) : 0,
        ];
    }

    /**
     * Pilih tempat hasil pencarian yang paling lengkap: yang memiliki data
     * popular times lebih dulu, lalu yang hanya memiliki koordinat.
     *
     * @param  array<int, mixed>  $items
     * @return array<string, mixed>|null
     */
    private function pickPlaceWithVisitorData(array $items): ?array
    {
        $fallback = null;

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $latitude = $item['location']['lat'] ?? null;
            $longitude = $item['location']['lng'] ?? null;

            if (! is_numeric($latitude) || ! is_numeric($longitude)) {
                continue;
            }

            if ($this->hasVisitorHistogram($item)) {
                return $item;
            }

            $fallback ??= $item;
        }

        return $fallback;
    }

    /**
     * Pastikan tempat memiliki data popular times yang benar-benar terisi,
     * bukan hanya array kosong `[]`.
     *
     * @param  array<string, mixed>  $place
     */
    private function hasVisitorHistogram(array $place): bool
    {
        $histogram = $place['popularTimesHistogram'] ?? null;

        if (! is_array($histogram)) {
            return false;
        }

        foreach ($histogram as $dayHours) {
            if (is_array($dayHours) && $dayHours !== []) {
                return true;
            }
        }

        return false;
    }

    /**
     * Hitung rata-rata persentase pengunjung dalam seminggu dari histogram
     * popular times Google Maps. Setiap `occupancyPercent` adalah persentase
     * kepadatan pada jam tersebut, lalu diambil rata-ratanya untuk seluruh
     * jam x 7 hari sehingga menghasilkan persentase per minggu (0-100).
     *
     * @param  array<string, array<int, array{hour: int|int-string, occupancyPercent: int}>>  $popularTimesHistogram
     */
    private function calculateWeeklyVisitorPercentage(array $popularTimesHistogram): int
    {
        $total = 0;
        $count = 0;

        foreach ($popularTimesHistogram as $dayHours) {
            if (! is_array($dayHours)) {
                continue;
            }

            foreach ($dayHours as $entry) {
                $total += (int) ($entry['occupancyPercent'] ?? 0);
                $count++;
            }
        }

        if ($count === 0) {
            return 0;
        }

        return (int) round($total / $count);
    }
}
