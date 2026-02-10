<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;

class SiswaAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('siswa')->check()) {
            return redirect()->route('siswa.dashboard');
        }
        return view('auth.siswa-login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'nisn' => ['required','string'],
            'nama' => ['required','string'],
        ]);

        $nisn = trim($data['nisn']);
        $nama = trim($data['nama']);

        $siswa = Siswa::where('nisn', $nisn)
            ->whereRaw('LOWER(nama) = ?', [mb_strtolower($nama)])
            ->first();

        if ($siswa) {
            Auth::guard('siswa')->login($siswa, $request->boolean('remember'));
            $request->session()->regenerate();
            return redirect()->route('siswa.dashboard');
        }

        return back()->withErrors([
            'nisn' => 'NISN atau nama tidak cocok.',
        ])->onlyInput('nisn','nama');
    }

    public function logout(Request $request)
    {
        Auth::guard('siswa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('landing');
    }
}
