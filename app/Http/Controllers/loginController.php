<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class loginController extends Controller
{
    public function index(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) { //mencari akun melalui auth.php, jika tidak ditemukan maka akan mengembalikan false
            return back()
                ->withErrors(['username' => 'Username atau password yang kamu masukkan salah.'])
                ->onlyInput('username');
        }

        // Jika autentikasi berhasil, regenerasi sesi untuk mencegah serangan 
        // session fixation (serangan yang memanfaatkan sesi yang sudah ada untuk 
        // mendapatkan akses tidak sah ke akun pengguna).
        $request->session()->regenerate();

        // Mengambil peran pengguna yang telah diautentikasi
        $role = Auth::user()?->role;

        if ($role === 'admin') {
            return redirect()->route('admin.data');
        }

        if ($role === 'user') {
            return redirect()->route('user.preferensi');
        }

        // Jika peran pengguna tidak sesuai dengan yang diharapkan, logout dan
        // kembalikan ke halaman login dengan pesan kesalahan.
        Auth::logout();
        // Invalidasi sesi untuk menghapus semua data sesi yang terkait dengan pengguna
        //  yang telah logout.
        $request->session()->invalidate();
        // Regenerasi token sesi untuk mencegah serangan CSRF (Cross-Site Request Forgery).
        $request->session()->regenerateToken();

        return back()
            ->withErrors(['username' => 'Akun ini tidak memiliki role yang dapat mengakses aplikasi.'])
            ->onlyInput('username'); //onlyInput('username') digunakan untuk mengembalikan 
            //input username yang telah dimasukkan sebelumnya, sehingga pengguna tidak 
            // perlu mengetik ulang username mereka saat mencoba login lagi.
    }
}
