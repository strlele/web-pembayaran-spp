<?php

namespace App\Http\Controllers;

use App\Models\Spp;
use Illuminate\Http\Request;

class SppController extends Controller
{
    // Tampilkan daftar SPP
    public function index()
    {
        // Batasi tampilan data per halaman menjadi 5
        $items = Spp::orderByDesc('tahun')->paginate(5);
        return view('admin.spp.index', compact('items'));
    }

    // Simpan SPP
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => ['required','integer'],
            'nominal' => ['required','integer'],
        ]);

        Spp::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'SPP berhasil ditambahkan']);
        }
        return redirect()->route('admin.spp.index')->with('success', 'SPP berhasil ditambahkan');
    }

    // Update SPP
    public function update(Request $request, Spp $spp)
    {
        $validated = $request->validate([
            'tahun' => ['required','integer'],
            'nominal' => ['required','integer'],
        ]);

        $spp->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'SPP berhasil diperbarui']);
        }
        return redirect()->route('admin.spp.index')->with('success', 'SPP berhasil diperbarui');
    }

    // Hapus SPP
    public function destroy(Spp $spp)
    {
        $spp->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'SPP berhasil dihapus']);
        }
        return redirect()->route('admin.spp.index')->with('success', 'SPP berhasil dihapus');
    }
}
