<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pembayaran;

class SiswaPembayaranController extends Controller
{
    public function history(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();
        if (!$siswa) {
            abort(403);
        }
        $query = Pembayaran::where('nisn', $siswa->nisn);
        if ($request->filled('bulan')) {
            $query->where('bulan_dibayar', $request->string('bulan'));
        }
        if ($request->filled('tahun')) {
            $query->where('tahun_dibayar', $request->string('tahun'));
        }
        $items = $query->orderByDesc('tgl_bayar')->paginate(10)->appends($request->query());
        return view('siswa.history', compact('items'));
    }
}
