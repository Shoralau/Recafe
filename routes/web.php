<?php

use App\Http\Controllers\daftarController;
use App\Http\Controllers\loginController;
use App\Models\Cafe;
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

    return view('admin.cafe-show', ['cafe' => $cafe]);
})
    ->middleware('auth')
    ->name('admin.cafe.show');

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
