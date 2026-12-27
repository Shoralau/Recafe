<?php

namespace Tests\Feature;

use App\Models\Cafe;
use App\Models\CafeHistory;
use App\Models\Fasilitas;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCafeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_cafe_data_from_the_database(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $cafe = Cafe::create([
            'id_cafe' => 'CF-001',
            'nama_cafe' => 'Calibre Coffee Roaster',
            'alamat_cafe' => 'Jl. Raya Darmo No. 12, Wonokromo, Surabaya',
            'latitude' => -7.2850000,
            'longitude' => 112.7370000,
            'harga_terendah' => 25000,
            'harga_tertinggi' => 60000,
            'rating' => 4.8,
            'rata_pengunjung' => 120,
            'foto_cafe' => 'calibre.jpg',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.data'));

        $response->assertOk()
            ->assertViewIs('admin.data')
            ->assertSee('Calibre Coffee Roaster')
            ->assertSee(route('admin.cafe.show', $cafe))
            ->assertSee(route('admin.cafe.edit', $cafe));
    }

    public function test_admin_can_open_cafe_detail_and_edit_pages(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $cafe = Cafe::create([
            'id_cafe' => 'CF-002',
            'nama_cafe' => 'Volks Coffee',
            'alamat_cafe' => 'Jl. Tunjungan No. 8, Genteng, Surabaya',
            'latitude' => -7.2560000,
            'longitude' => 112.7420000,
            'harga_terendah' => 22000,
            'harga_tertinggi' => 55000,
            'rating' => 4.6,
            'rata_pengunjung' => 90,
            'foto_cafe' => 'volks.jpg',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.cafe.show', $cafe))
            ->assertOk()
            ->assertSee('Volks Coffee')
            ->assertSee('Kepadatan pengunjung')
            ->assertSee('Rata-rata 90% sepekan');

        $this->actingAs($admin)
            ->get(route('admin.cafe.edit', $cafe))
            ->assertOk()
            ->assertSee('Volks Coffee');
    }

    public function test_admin_can_open_cafe_change_history(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        CafeHistory::create([
            'id_cafe' => 'CF-001',
            'nama_cafe' => 'Calibre Coffee Roaster',
            'aktivitas' => 'Ditambahkan',
            'ringkasan' => 'Data cafe baru ditambahkan.',
            'oleh' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.history'));

        $response->assertOk()
            ->assertViewIs('admin.history')
            ->assertSee('1 aktivitas')
            ->assertSee('Calibre Coffee Roaster')
            ->assertSee(route('admin.history'))
            ->assertSee('id="calendar-grid"', false)
            ->assertSee('id="date-range-button"', false);
    }

    public function test_history_shows_maximum_eight_activities_and_paginates(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        foreach (range(1, 9) as $index) {
            CafeHistory::forceCreate([
                'id_cafe' => 'CF-'.str_pad((string) $index, 3, '0', STR_PAD_LEFT),
                'nama_cafe' => 'Cafe '.$index,
                'aktivitas' => 'Ditambahkan',
                'ringkasan' => 'Data cafe baru ditambahkan.',
                'oleh' => 'admin',
                'created_at' => sprintf('2026-03-%02d 09:00:00', $index),
            ]);
        }

        $response = $this->actingAs($admin)->get(route('admin.history', [
            'dari' => '2026-03-01',
            'sampai' => '2026-03-31',
        ]));

        $response->assertOk()
            ->assertSee('8 dari 9 aktivitas')
            ->assertSee('1 Mar 2026 - 31 Mar 2026')
            ->assertSee('value="2026-03-01"', false)
            ->assertSee('value="2026-03-31"', false)
            ->assertSee('page=2', false)
            ->assertSee('dari=2026-03-01', false)
            ->assertDontSee('page=3');
    }

    public function test_history_hides_pagination_when_activities_fit_one_page(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        foreach (range(1, 5) as $index) {
            CafeHistory::create([
                'id_cafe' => 'CF-'.str_pad((string) $index, 3, '0', STR_PAD_LEFT),
                'nama_cafe' => 'Cafe '.$index,
                'aktivitas' => 'Ditambahkan',
                'ringkasan' => 'Data cafe baru ditambahkan.',
                'oleh' => 'admin',
            ]);
        }

        $response = $this->actingAs($admin)->get(route('admin.history'));

        $response->assertOk()
            ->assertSee('5 dari 5 aktivitas')
            ->assertDontSee('page=2')
            ->assertDontSee('Halaman berikutnya')
            ->assertDontSee('Halaman sebelumnya');
    }

    public function test_history_filters_activities_by_date_range(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        CafeHistory::forceCreate([
            'id_cafe' => 'CF-001',
            'nama_cafe' => 'Cafe Januari',
            'aktivitas' => 'Ditambahkan',
            'ringkasan' => 'Aktivitas lama.',
            'oleh' => 'admin',
            'created_at' => '2026-01-15 09:00:00',
        ]);

        CafeHistory::forceCreate([
            'id_cafe' => 'CF-002',
            'nama_cafe' => 'Cafe Maret',
            'aktivitas' => 'Diubah',
            'ringkasan' => 'Aktivitas terbaru.',
            'oleh' => 'admin',
            'created_at' => '2026-03-20 09:00:00',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.history', [
            'dari' => '2026-03-01',
            'sampai' => '2026-03-31',
        ]));

        $response->assertOk()
            ->assertSee('Cafe Maret')
            ->assertDontSee('Cafe Januari')
            ->assertSee('1 aktivitas');
    }

    public function test_history_ignores_invalid_date_filter(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        CafeHistory::create([
            'id_cafe' => 'CF-001',
            'nama_cafe' => 'Cafe Januari',
            'aktivitas' => 'Ditambahkan',
            'ringkasan' => 'Aktivitas lama.',
            'oleh' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.history', [
            'dari' => 'bukan-tanggal',
            'sampai' => '2026-13-45',
        ]));

        $response->assertOk()
            ->assertSee('Semua tanggal')
            ->assertSee('Cafe Januari')
            ->assertSee('1 aktivitas');
    }

    public function test_admin_can_delete_cafe_from_detail_page(): void
    {
        $admin = Pengguna::factory()->admin()->create();
        $cafe = Cafe::create([
            'id_cafe' => 'CF-004',
            'nama_cafe' => 'Cafe Dihapus',
            'alamat_cafe' => 'Jl. Contoh No. 4, Surabaya',
            'latitude' => -7.2800000,
            'longitude' => 112.7300000,
            'harga_terendah' => 10000,
            'harga_tertinggi' => 30000,
            'rating' => 4.0,
            'rata_pengunjung' => 50,
            'foto_cafe' => 'delete.jpg',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.cafe.destroy', $cafe));

        $response->assertRedirect(route('admin.data'));
        $this->assertDatabaseMissing('cafe', ['id_cafe' => $cafe->id_cafe]);
    }

    public function test_admin_can_create_cafe_with_uploaded_photo(): void
    {
        Http::fake();
        $admin = Pengguna::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.cafe.store'), [
            'nama_cafe' => 'Kedai Kopi Baru',
            'alamat_cafe' => 'Jl. Contoh No. 1, Wonokromo, Surabaya',
            'harga_terendah' => 15000,
            'harga_tertinggi' => 40000,
            'rating' => 4.5,
            'foto_cafe' => UploadedFile::fake()->image('kedai.jpg', 400, 300),
            'facilities' => ['Wi-Fi', 'Parkir'],
        ]);

        $response->assertRedirect(route('admin.data'));

        $cafe = Cafe::where('nama_cafe', 'Kedai Kopi Baru')->firstOrFail();
        $this->assertNotSame('assets/images/cafe1.png', $cafe->foto_cafe);
        Storage::disk('public')->assertExists($cafe->foto_cafe);

        $this->assertDatabaseHas('cafe_history', [
            'nama_cafe' => 'Kedai Kopi Baru',
            'aktivitas' => 'Ditambahkan',
        ]);
    }

    public function test_generated_ids_are_sequential_from_one(): void
    {
        Http::fake();
        $admin = Pengguna::factory()->admin()->create();

        $payload = fn (string $namaCafe): array => [
            'nama_cafe' => $namaCafe,
            'alamat_cafe' => 'Jl. Urut No. 1, Wonokromo, Surabaya',
            'harga_terendah' => 10000,
            'harga_tertinggi' => 30000,
            'rating' => 4.5,
            'facilities' => ['Wi-Fi', 'Parkir'],
        ];

        $this->actingAs($admin)->post(route('admin.cafe.store'), $payload('Cafe Satu'));
        $this->actingAs($admin)->post(route('admin.cafe.store'), $payload('Cafe Dua'));

        $this->assertSame('CF-001', Cafe::where('nama_cafe', 'Cafe Satu')->value('id_cafe'));
        $this->assertSame('CF-002', Cafe::where('nama_cafe', 'Cafe Dua')->value('id_cafe'));

        $this->assertSame('FAS-001', Fasilitas::where('nama_fasilitas', 'Wi-Fi')->value('id_fasilitas'));
        $this->assertSame('FAS-002', Fasilitas::where('nama_fasilitas', 'Parkir')->value('id_fasilitas'));
    }

    public function test_generated_id_skips_numbers_already_in_use(): void
    {
        Http::fake();
        $admin = Pengguna::factory()->admin()->create();

        Cafe::create([
            'id_cafe' => 'CF-001',
            'nama_cafe' => 'Cafe Lama',
            'alamat_cafe' => 'Jl. Lama No. 1, Surabaya',
            'latitude' => -7.2800000,
            'longitude' => 112.7300000,
            'harga_terendah' => 10000,
            'harga_tertinggi' => 30000,
            'rating' => 4.0,
            'rata_pengunjung' => 10,
            'foto_cafe' => 'lama.jpg',
        ]);

        $this->actingAs($admin)->post(route('admin.cafe.store'), [
            'nama_cafe' => 'Cafe Baru',
            'alamat_cafe' => 'Jl. Baru No. 2, Surabaya',
            'harga_terendah' => 12000,
            'harga_tertinggi' => 35000,
            'rating' => 4.4,
        ]);

        $this->assertSame('CF-002', Cafe::where('nama_cafe', 'Cafe Baru')->value('id_cafe'));
    }

    public function test_admin_cafe_data_is_enriched_from_google_maps(): void
    {
        Http::fake([
            'api.apify.com/*' => Http::response([
                [
                    'title' => 'Jl. Enrich No. 1',
                    'location' => ['lat' => -7.2700000, 'lng' => 112.7400000],
                    'popularTimesHistogram' => [],
                ],
                [
                    'title' => 'Kedai Enrich',
                    'location' => ['lat' => -7.2612075, 'lng' => 112.7488144],
                    'popularTimesHistogram' => [
                        'Mo' => [
                            ['hour' => 10, 'occupancyPercent' => 18],
                            ['hour' => 11, 'occupancyPercent' => 29],
                        ],
                        'Tu' => [
                            ['hour' => 10, 'occupancyPercent' => 20],
                            ['hour' => 11, 'occupancyPercent' => 30],
                        ],
                    ],
                ],
            ]),
        ]);

        $admin = Pengguna::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.cafe.store'), [
            'nama_cafe' => 'Kedai Enrich',
            'alamat_cafe' => 'Jl. Enrich No. 1, Wonokromo, Kota Surabaya, Jawa Timur 60272',
            'harga_terendah' => 15000,
            'harga_tertinggi' => 40000,
            'rating' => 4.5,
        ]);

        $response->assertRedirect(route('admin.data'));

        $cafe = Cafe::where('nama_cafe', 'Kedai Enrich')->firstOrFail();

        $this->assertEquals(-7.2612075, (float) $cafe->latitude);
        $this->assertEquals(112.7488144, (float) $cafe->longitude);
        // Rata-rata occupancyPercent: (18 + 29 + 20 + 30) / 4 = 24.25 -> 24
        $this->assertSame(24, (int) $cafe->rata_pengunjung);

        $alamat = 'Jl. Enrich No. 1, Wonokromo, Kota Surabaya, Jawa Timur 60272';

        Http::assertSent(function ($request) use ($alamat) {
            return str_contains($request->url(), 'api.apify.com')
                && $request['searchStringsArray'] === [$alamat, 'Kedai Enrich '.$alamat]
                && ! isset($request['locationQuery']);
        });
    }

    public function test_admin_cafe_is_saved_when_google_maps_lookup_fails(): void
    {
        Http::fake([
            'api.apify.com/*' => Http::response([], 500),
        ]);

        $admin = Pengguna::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.cafe.store'), [
            'nama_cafe' => 'Kedai Tanpa Data',
            'alamat_cafe' => 'Jl. Gagal No. 1, Surabaya',
            'harga_terendah' => 10000,
            'harga_tertinggi' => 30000,
            'rating' => 4.0,
        ]);

        $response->assertRedirect(route('admin.data'));

        $cafe = Cafe::where('nama_cafe', 'Kedai Tanpa Data')->firstOrFail();
        $this->assertSame(0, (int) $cafe->latitude);
        $this->assertSame(0, (int) $cafe->longitude);
        $this->assertSame(0, (int) $cafe->rata_pengunjung);
    }

    public function test_cafe_location_is_saved_even_when_visitor_data_is_missing(): void
    {
        Http::fake([
            'api.apify.com/*' => Http::response([
                [
                    'title' => 'Jl. Gagal No. 1',
                    'location' => ['lat' => -7.2500000, 'lng' => 112.7500000],
                    'popularTimesHistogram' => [],
                ],
            ]),
        ]);

        $admin = Pengguna::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.cafe.store'), [
            'nama_cafe' => 'Kedai Tanpa Popular Times',
            'alamat_cafe' => 'Jl. Gagal No. 1, Surabaya',
            'harga_terendah' => 10000,
            'harga_tertinggi' => 30000,
            'rating' => 4.0,
        ]);

        $response->assertRedirect(route('admin.data'));

        $cafe = Cafe::where('nama_cafe', 'Kedai Tanpa Popular Times')->firstOrFail();
        $this->assertEquals(-7.2500000, (float) $cafe->latitude);
        $this->assertEquals(112.7500000, (float) $cafe->longitude);
        $this->assertSame(0, (int) $cafe->rata_pengunjung);
    }

    public function test_admin_cafe_update_refreshes_google_maps_data(): void
    {
        Http::fake([
            'api.apify.com/*' => Http::response([
                [
                    'title' => 'Jl. Baru No. 8',
                    'location' => ['lat' => -7.2000000, 'lng' => 112.7000000],
                    'popularTimesHistogram' => [],
                ],
                [
                    'title' => 'Kedai Diubah',
                    'location' => ['lat' => -7.1500000, 'lng' => 112.6500000],
                    'popularTimesHistogram' => [
                        'Mo' => [
                            ['hour' => 9, 'occupancyPercent' => 40],
                            ['hour' => 10, 'occupancyPercent' => 60],
                        ],
                    ],
                ],
            ]),
        ]);

        $admin = Pengguna::factory()->admin()->create();
        $cafe = Cafe::create([
            'id_cafe' => 'CF-005',
            'nama_cafe' => 'Kedai Diubah',
            'alamat_cafe' => 'Jl. Lama No. 1, Surabaya',
            'latitude' => -7.9000000,
            'longitude' => 112.9000000,
            'harga_terendah' => 10000,
            'harga_tertinggi' => 30000,
            'rating' => 4.0,
            'rata_pengunjung' => 10,
            'foto_cafe' => 'lama.jpg',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.cafe.update', $cafe), [
            'nama_cafe' => 'Kedai Diubah',
            'alamat_cafe' => 'Jl. Baru No. 8, Wonokromo, Kota Surabaya, Jawa Timur 60231',
            'harga_terendah' => 12000,
            'harga_tertinggi' => 35000,
            'rating' => 4.4,
        ]);

        $response->assertRedirect(route('admin.data'));

        $cafe->refresh();

        $this->assertEquals(-7.1500000, (float) $cafe->latitude);
        $this->assertEquals(112.6500000, (float) $cafe->longitude);
        // Rata-rata occupancyPercent: (40 + 60) / 2 = 50
        $this->assertSame(50, (int) $cafe->rata_pengunjung);

        $alamat = 'Jl. Baru No. 8, Wonokromo, Kota Surabaya, Jawa Timur 60231';

        Http::assertSent(function ($request) use ($alamat) {
            return str_contains($request->url(), 'api.apify.com')
                && $request['searchStringsArray'] === [$alamat, 'Kedai Diubah '.$alamat]
                && ! isset($request['locationQuery']);
        });
    }

    public function test_admin_cafe_update_keeps_existing_location_when_google_maps_lookup_fails(): void
    {
        Http::fake([
            'api.apify.com/*' => Http::response([], 500),
        ]);

        $admin = Pengguna::factory()->admin()->create();
        $cafe = Cafe::create([
            'id_cafe' => 'CF-006',
            'nama_cafe' => 'Kedai Tetap',
            'alamat_cafe' => 'Jl. Tetap No. 2, Surabaya',
            'latitude' => -7.2700000,
            'longitude' => 112.7800000,
            'harga_terendah' => 15000,
            'harga_tertinggi' => 40000,
            'rating' => 4.2,
            'rata_pengunjung' => 33,
            'foto_cafe' => 'tetap.jpg',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.cafe.update', $cafe), [
            'nama_cafe' => 'Kedai Tetap',
            'alamat_cafe' => 'Jl. Tetap No. 2, Surabaya',
            'harga_terendah' => 16000,
            'harga_tertinggi' => 42000,
            'rating' => 4.3,
        ]);

        $response->assertRedirect(route('admin.data'));

        $cafe->refresh();

        $this->assertEquals(-7.2700000, (float) $cafe->latitude);
        $this->assertEquals(112.7800000, (float) $cafe->longitude);
        $this->assertSame(33, (int) $cafe->rata_pengunjung);
        $this->assertSame(16000, $cafe->harga_terendah);
    }

    public function test_user_cannot_open_admin_cafe_pages(): void
    {
        $user = Pengguna::factory()->create();
        $cafe = Cafe::create([
            'id_cafe' => 'CF-003',
            'nama_cafe' => 'Kopi Taman Sari',
            'alamat_cafe' => 'Jl. Mayjen Sungkono No. 90, Dukuh Pakis, Surabaya',
            'latitude' => -7.2860000,
            'longitude' => 112.7210000,
            'harga_terendah' => 18000,
            'harga_tertinggi' => 45000,
            'rating' => 4.5,
            'rata_pengunjung' => 75,
            'foto_cafe' => 'taman-sari.jpg',
        ]);

        foreach ([
            route('admin.data'),
            route('admin.cafe.create'),
            route('admin.cafe.show', $cafe),
            route('admin.cafe.edit', $cafe),
            route('admin.akun'),
            route('admin.history'),
        ] as $url) {
            $this->actingAs($user)->get($url)->assertForbidden();
        }

        $this->actingAs($user)
            ->delete(route('admin.cafe.destroy', $cafe))
            ->assertForbidden();
    }
}
