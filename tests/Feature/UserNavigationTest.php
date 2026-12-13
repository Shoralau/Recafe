<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\Preferensi;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertSee(route('user.akun'));
    }

    public function test_user_can_open_edit_preferences_page(): void
    {
        $user = Pengguna::factory()->create();

        $response = $this->actingAs($user)->get(route('user.preferensi.edit'));

        $response->assertOk()
            ->assertViewIs('user.edit-preferensi')
            ->assertSee(route('user.preferensi'));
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
