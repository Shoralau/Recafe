<?php

use App\Http\Controllers\daftarController;
use App\Http\Controllers\loginController;
use App\Models\Cafe;
use App\Models\Fasilitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

Route::get('/', function () {
    return view('landpage');
});

Route::get('/login', [loginController::class, 'index'])->name('login');
Route::post('/login', [loginController::class, 'store'])
    ->middleware('throttle:5,1') // mencegah brute force attack dengan membatasi percobaan login
    ->name('login.store');
Route::get('/daftar', [daftarController::class, 'index'])->name('daftar');
Route::post('/daftar', [daftarController::class, 'store'])
    ->middleware('throttle:5,1') // mencegah pembuatan akun secara berlebihan
    ->name('daftar.store');

Route::get('/admin/data', function (): View {
    abort_unless(Auth::user()?->role === 'admin', 403); // mencegah akses ke halaman admin/data jika pengguna yang sedang login bukan admin

    return view('admin.data', [
        'cafes' => Cafe::query()->orderBy('id_cafe')->get(),
    ]);
})->middleware('auth')->name('admin.data'); // middleware('auth') digunakan untuk memastikan
//  bahwa hanya pengguna yang telah diautentikasi yang dapat mengakses halaman ini.
// Jika pengguna belum login, mereka akan diarahkan ke halaman login.

Route::get('/admin/cafe/tambah', function (): View {
    abort_unless(Auth::user()?->role === 'admin', 403);

    return view('admin.cafe-create');
})
    ->middleware('auth')
    ->name('admin.cafe.create');

Route::get('/admin/cafe/{cafe}', function (Cafe $cafe): View {
    abort_unless(Auth::user()?->role === 'admin', 403);

    $cafe->load('fasilitas');

    $photoUrl = str_starts_with($cafe->foto_cafe, 'http')
        ? $cafe->foto_cafe
        : (Storage::disk('public')->exists($cafe->foto_cafe)
            ? asset('storage/'.$cafe->foto_cafe)
            : asset('assets/images/cafe1.png'));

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
})
    ->middleware('auth')
    ->name('admin.cafe.show');

Route::delete('/admin/cafe/{cafe}', function (Cafe $cafe): RedirectResponse {
    abort_unless(Auth::user()?->role === 'admin', 403);

    $cafe->delete();

    return redirect()->route('admin.data');
})
    ->middleware('auth')
    ->name('admin.cafe.destroy');

Route::get('/admin/cafe/{cafe}/edit', function (Cafe $cafe): View {
    abort_unless(Auth::user()?->role === 'admin', 403);

    return view('admin.cafe-edit', ['cafe' => $cafe]);
})
    ->middleware('auth')
    ->name('admin.cafe.edit');

Route::get('/admin/akun', function (): View {
    abort_unless(Auth::user()?->role === 'admin', 403);

    return view('admin.akun');
})
    ->middleware('auth')
    ->name('admin.akun');

Route::get('/user/preferensi', function (): View {
    abort_unless(Auth::user()?->role === 'user', 403);

    return view('user.preferensi');
})->middleware('auth')->name('user.preferensi');

Route::get('/user/rekomendasi', function (): View {
    abort_unless(Auth::user()?->role === 'user', 403);

    return view('user.rekomendasi');
})->middleware('auth')->name('user.rekomendasi');

Route::get('/user/rekomendasi/{cafe}', function (Cafe $cafe): View {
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
})->middleware('auth')->name('user.cafe.show');

Route::get('/user/preferensi/edit', function (): View {
    abort_unless(Auth::user()?->role === 'user', 403);

    return view('user.edit-preferensi');
})->middleware('auth')->name('user.preferensi.edit');

Route::get('/user/akun', function (): View {
    abort_unless(Auth::user()?->role === 'user', 403);

    $alamat = Auth::user()?->preferensi()->latest('tanggal_isi')->value('alamat_pengguna');

    return view('user.akun', ['alamat' => $alamat]);
})->middleware('auth')->name('user.akun');

Route::post('/logout', function (): RedirectResponse {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::get('/user/history', function (): View {
    abort_unless(Auth::user()?->role === 'user', 403);

    $histories = [
        [
            'number' => '02',
            'date' => '19 Desember 2026',
            'location' => 'Wonokromo, Surabaya',
            'facilities' => 'Wi-Fi, Cocok untuk laptop',
            'preferences' => [
                'Harga 7/9',
                'Jarak 9/9',
                'Rating 7/9',
                'Fasilitas 8/9',
                'Suasana tenang 8/9',
            ],
        ],
        [
            'number' => '01',
            'date' => '12 Desember 2026',
            'location' => 'Genteng, Surabaya',
            'facilities' => 'Parkir, Tempat duduk area terbuka',
            'preferences' => [
                'Harga 9/9',
                'Jarak 5/9',
                'Rating 8/9',
                'Fasilitas 6/9',
                'Suasana tenang 4/9',
            ],
        ],
    ];

    return view('user.history', ['histories' => $histories]);
})->middleware('auth')->name('user.history');

Route::get('/admin/history', function (): View {
    abort_unless(Auth::user()?->role === 'admin', 403);

    $histories = [
        [
            'date' => '24 Des 2026',
            'time' => '14.32 WIB',
            'cafe' => 'Calibre Coffee Roaster',
            'id' => 'CF-001',
            'activity' => 'Diubah',
            'summary' => 'Rentang harga diperbarui menjadi Rp 25.000 - 60.000.',
        ],
        [
            'date' => '24 Des 2026',
            'time' => '10.18 WIB',
            'cafe' => 'Pagi Hari Kopi',
            'id' => 'CF-008',
            'activity' => 'Ditambahkan',
            'summary' => 'Data cafe baru ditambahkan.',
        ],
        [
            'date' => '23 Des 2026',
            'time' => '16.05 WIB',
            'cafe' => 'Kedai Sore Kopi',
            'id' => 'CF-006',
            'activity' => 'Dihapus',
            'summary' => 'Data cafe dihapus dari daftar.',
        ],
        [
            'date' => '23 Des 2026',
            'time' => '11.42 WIB',
            'cafe' => 'Volks Coffee',
            'id' => 'CF-005',
            'activity' => 'Diubah',
            'summary' => 'Rating diperbarui menjadi 4,6.',
        ],
        [
            'date' => '22 Des 2026',
            'time' => '13.26 WIB',
            'cafe' => 'Ada Apa Dengan Kopi (AADK)',
            'id' => 'CF-002',
            'activity' => 'Diubah',
            'summary' => 'Alamat diperbarui menjadi Jl. Dr. Soetomo No. 45, Tegalsari, Surabaya.',
        ],
        [
            'date' => '21 Des 2026',
            'time' => '09.14 WIB',
            'cafe' => 'Rimbun Coffee Garden',
            'id' => 'CF-007',
            'activity' => 'Ditambahkan',
            'summary' => 'Data cafe baru ditambahkan.',
        ],
        [
            'date' => '21 Des 2026',
            'time' => '07.20 WIB',
            'cafe' => 'Kedai Sore Kopi',
            'id' => 'CF-006',
            'activity' => 'Ditambahkan',
            'summary' => 'Data cafe baru ditambahkan.',
        ],
        [
            'date' => '20 Des 2026',
            'time' => '12.30 WIB',
            'cafe' => 'Volks Coffee',
            'id' => 'CF-005',
            'activity' => 'Ditambahkan',
            'summary' => 'Data cafe baru ditambahkan.',
        ],
    ];

    return view('admin.history', [
        'histories' => $histories,
        'totalActivities' => 38,
    ]);
})
    ->middleware('auth')
    ->name('admin.history');
