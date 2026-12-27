<?php

use App\Http\Controllers\CafeController;
use App\Http\Controllers\daftarController;
use App\Http\Controllers\loginController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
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

Route::get('/admin/data', [CafeController::class, 'index'])
    ->middleware('auth')
    ->name('admin.data'); // middleware('auth') digunakan untuk memastikan
//  bahwa hanya pengguna yang telah diautentikasi yang dapat mengakses halaman ini.
// Jika pengguna belum login, mereka akan diarahkan ke halaman login.

Route::get('/admin/cafe/tambah', [CafeController::class, 'create'])
    ->middleware('auth')
    ->name('admin.cafe.create');

Route::post('/admin/cafe', [CafeController::class, 'store'])
    ->middleware('auth')
    ->name('admin.cafe.store');

Route::get('/admin/cafe/{cafe}', [CafeController::class, 'show'])
    ->middleware('auth')
    ->name('admin.cafe.show');

Route::get('/admin/cafe/{cafe}/edit', [CafeController::class, 'edit'])
    ->middleware('auth')
    ->name('admin.cafe.edit');

Route::put('/admin/cafe/{cafe}', [CafeController::class, 'update'])
    ->middleware('auth')
    ->name('admin.cafe.update');

Route::delete('/admin/cafe/{cafe}', [CafeController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.cafe.destroy');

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

Route::get('/user/rekomendasi/{cafe}', [CafeController::class, 'userShow'])
    ->middleware('auth')
    ->name('user.cafe.show');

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

Route::get('/admin/history', [CafeController::class, 'history'])
    ->middleware('auth')
    ->name('admin.history');
