<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Satu pintu login untuk semua staf (/login).
 *
 * Staf masuk memakai EMAIL atau ID LOGIN (mis. ADM001 / KSR001) + password.
 * Setelah berhasil, tujuan ditentukan oleh peran akun:
 *   - admin → /admin  (panel pemilik / staf IT)
 *   - kasir → /kasir  (layar kasir)
 * Pelanggan tidak login: mereka scan QR di meja yang membuka /order.
 */
class AuthController extends Controller
{
    public function form(Request $request)
    {
        if ($user = $request->user()) {
            return $user->bisaPakaiKasir()
                ? redirect()->to($user->halamanAwal())
                : $this->keluarkan($request, 'Akun ini belum punya peran. Hubungi admin.');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'identitas' => ['required', 'string', 'max:255'],
            'password'  => ['required', 'string'],
        ], [
            'identitas.required' => 'Isi email atau ID staf.',
            'password.required'  => 'Password wajib diisi.',
        ]);

        $identitas = trim($data['identitas']);

        // Ada "@" → email, selain itu → ID login (tidak peka huruf besar/kecil)
        $kolom = Str::contains($identitas, '@') ? 'email' : 'id_login';
        $nilai = $kolom === 'id_login' ? strtoupper($identitas) : $identitas;

        if (! Auth::attempt([$kolom => $nilai, 'password' => $data['password']], $request->boolean('remember'))) {
            return back()
                ->withErrors(['identitas' => 'Email/ID atau password salah.'])
                ->onlyInput('identitas');
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->bisaPakaiKasir()) {
            return $this->keluarkan($request, 'Akun ini belum punya peran. Hubungi admin.');
        }

        $request->session()->regenerate();

        // Kasir tidak boleh "dilempar" ke halaman admin yang sempat ia buka sebelum login
        $tujuan = $request->session()->pull('url.intended');
        if ($tujuan && ! $user->isAdmin() && Str::startsWith(parse_url($tujuan, PHP_URL_PATH) ?? '', '/admin')) {
            $tujuan = null;
        }

        return redirect()->to($tujuan ?: $user->halamanAwal());
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function keluarkan(Request $request, string $pesan)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors(['identitas' => $pesan]);
    }
}
