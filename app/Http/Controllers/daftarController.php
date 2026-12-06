<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class daftarController extends Controller
{
    public function index(): View
    {
        return view('auth.daftar');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:100', Rule::unique('pengguna', 'email')],
            'username' => ['required', 'string', 'max:50', Rule::unique('pengguna', 'username')],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar.',
            'username.unique' => 'Username ini sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        Pengguna::create([
            'id_pengguna' => $this->generateIdPengguna(),
            ...$validated,
            'role' => 'user',
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Akun berhasil dibuat. Silakan masuk.');
    }

    private function generateIdPengguna(): string
    {
        do {
            $id = Str::upper(Str::random(7));
        } while (Pengguna::whereKey($id)->exists());

        return $id;
    }
}
