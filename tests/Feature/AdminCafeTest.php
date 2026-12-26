<?php

namespace Tests\Feature;

use App\Models\Cafe;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertSee('Volks Coffee');

        $this->actingAs($admin)
            ->get(route('admin.cafe.edit', $cafe))
            ->assertOk()
            ->assertSee('Volks Coffee');
    }

    public function test_admin_can_open_cafe_change_history(): void
    {
        $admin = Pengguna::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.history'));

        $response->assertOk()
            ->assertViewIs('admin.history')
            ->assertSee('38 aktivitas')
            ->assertSee('Calibre Coffee Roaster')
            ->assertSee(route('admin.history'))
            ->assertSee('id="calendar-grid"', false)
            ->assertSee('id="date-range-button"', false);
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
