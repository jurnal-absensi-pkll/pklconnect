<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'identitas' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|in:siswa,guru,admin,dudi',
        ]);

        $identitas = $request->identitas;
        $role = $request->role;

        $query = User::query()
            ->where('role', $role)
            ->where(function ($q) use ($identitas, $role) {

                // Login menggunakan username atau email
                $q->where('username', $identitas)
                  ->orWhere('email', $identitas);

                // Login siswa menggunakan NISN
                if ($role === 'siswa') {
                    $q->orWhereHas('siswa', function ($siswa) use ($identitas) {
                        $siswa->where('nisn', $identitas);
                    });
                }

                // Login guru menggunakan NIP
                if ($role === 'guru') {
                    $q->orWhereHas('guru', function ($guru) use ($identitas) {
                        $guru->where('nip', $identitas);
                    });
                }
            });

        $user = $query->first();

        // Periksa akun dan password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()
                ->withInput($request->only('identitas', 'role'))
                ->withErrors([
                    'identitas' => 'Identitas atau kata sandi tidak sesuai.',
                ]);
        }

        // Periksa status akun
        if ($user->status !== 'aktif') {
            return back()
                ->withInput($request->only('identitas', 'role'))
                ->withErrors([
                    'identitas' => 'Akun kamu sedang tidak aktif.',
                ]);
        }

        // Login berhasil
        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        // Arahkan sesuai peran
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'guru' => redirect()->route('guru.dashboard'),
            'siswa' => redirect()->route('siswa.dashboard'),
            'dudi' => redirect()->route('dudi.dashboard'),
            default => redirect('/'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Kamu berhasil keluar dari akun.');
    }
}
