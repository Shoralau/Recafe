<?php

namespace Tests\Feature;

use App\Models\Cafe;
use App\Models\Fasilitas;
use App\Models\Pengguna;
use App\Models\Preferensi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UserNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_open_recommendation_page(): void
    {
        $user = Pengguna::factory()->create();

        $response = $this->actingAs($user)->get(route('user.rekomendasi'));

        $response->assertOk()
            ->assertViewIs('user.rekomendasi')
            ->assertSee(route('user.preferensi.edit'))
            ->assertSee(route('user.akun'))
            ->assertSee(route('user.cafe.show', ['cafe' => 'CF-01']));
    }

    public function test_user_can_open_edit_preferences_page(): void
    {
        $user = Pengguna::factory()->create();

        $response = $this->actingAs($user)->get(route('user.preferensi.edit'));

        $response->assertOk()
            ->assertViewIs('user.edit-preferensi')
            ->assertSee(route('user.preferensi'));
    }

    public function test_user_can_open_recommendation_history(): void
    {
        $user = Pengguna::factory()->create();

        $response = $this->actingAs($user)->get(route('user.history'));

        $response->assertOk()
            ->assertViewIs('user.history')
            ->assertSee('2 hasil rekomendasi')
            ->assertSee('Hasil rekomendasi #02')
            ->assertSee(route('user.rekomendasi'));
    }

    public function test_user_can_open_account_information_page(): void
    {
        $user = Pengguna::factory()->create([
            'username' => 'test-user',
            'email' => 'test-user@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('user.akun'));

        $response->assertOk()
            ->assertViewIs('user.akun')
            ->assertSee('test-user')
            ->assertSee('test-user@example.com');
    }

    public function test_user_can_open_cafe_detail_with_facilities(): void
    {
        $user = Pengguna::factory()->create();
        $cafe = Cafe::create([
            'id_cafe' => 'CF-01',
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
        $facility = Fasilitas::create([
            'id_fasilitas' => 'FAS-001',
            'nama_fasilitas' => 'Toilet',
        ]);
        DB::table('cafe_fasilitas')->insert([
            'id_cafe' => $cafe->id_cafe,
            'id_fasilitas' => $facility->id_fasilitas,
            'status_fascafe' => true,
        ]);

        $response = $this->actingAs($user)->get(route('user.cafe.show', $cafe));

        $response->assertOk()
            ->assertViewIs('user.detailcafe')
            ->assertSee('Calibre Coffee Roaster')
            ->assertSee('Jl. Raya Darmo No. 12, Wonokromo, Surabaya')
            ->assertSee('Kepadatan pengunjung')
            ->assertSee('Rata-rata 120% sepekan')
            ->assertSee('Toilet');
    }

    public function test_account_information_shows_the_latest_preference_address(): void
    {
        $user = Pengguna::factory()->create();

        Preferensi::create([
            'id_preferensi' => 'PREF001',
            'id_pengguna' => $user->id_pengguna,
            'tanggal_isi' => '2026-01-01',
            'alamat_pengguna' => 'Jl. Lama No. 1, Surabaya',
            'lat_pengguna' => -7.2500000,
            'long_pengguna' => 112.7500000,
        ]);
        Preferensi::create([
            'id_preferensi' => 'PREF002',
            'id_pengguna' => $user->id_pengguna,
            'tanggal_isi' => '2026-02-01',
            'alamat_pengguna' => 'Jl. Raya Darmo No. 20, Wonokromo, Surabaya',
            'lat_pengguna' => -7.2500000,
            'long_pengguna' => 112.7500000,
        ]);

        $response = $this->actingAs($user)->get(route('user.akun'));

        $response->assertOk()
            ->assertSee('Jl. Raya Darmo No. 20, Wonokromo, Surabaya')
            ->assertDontSee('Jl. Lama No. 1, Surabaya');
    }

    public function test_preferences_page_links_to_recommendations(): void
    {
        $user = Pengguna::factory()->create();

        $response = $this->actingAs($user)->get(route('user.preferensi'));

        $response->assertOk()
            ->assertSee(route('user.rekomendasi'));
    }

    public function test_admin_cannot_open_user_navigation_pages(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        foreach ([
            route('user.rekomendasi'),
            route('user.preferensi.edit'),
            route('user.akun'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertForbidden();
        }
    }
}
