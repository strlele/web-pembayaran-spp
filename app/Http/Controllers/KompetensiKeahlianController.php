<?php

namespace App\Http\Controllers;

use App\Models\KompetensiKeahlian;
use Illuminate\Http\Request;

class KompetensiKeahlianController extends Controller
{
    // Tampilkan daftar kompetensi
    public function index()
    {
        // Batasi tampilan data per halaman menjadi 5
        $items = KompetensiKeahlian::orderBy('kode_kompetensi')->paginate(5);
        return view('admin.kompetensi.index', compact('items'));
    }

    // Form create
    public function create()
    {
        return view('admin.kompetensi.create');
    }

    // Simpan data
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kompetensi' => ['required', 'string', 'max:50', 'unique:kompetensi_keahlian,kode_kompetensi'],
            'nama_kompetensi' => ['required', 'string', 'max:255'],
        ]);

        KompetensiKeahlian::create($validated);
        return redirect()->route('admin.kompetensi.index')
            ->with('success', 'Kompetensi berhasil ditambahkan')
            ->with('success_add', 'Kompetensi berhasil ditambahkan');
    }

    // Form edit
    public function edit(KompetensiKeahlian $kompetensi)
    {
        return view('admin.kompetensi.edit', compact('kompetensi'));
    }

    // Update data
    public function update(Request $request, KompetensiKeahlian $kompetensi)
    {
        $validated = $request->validate([
            'kode_kompetensi' => ['required', 'string', 'max:50', 'unique:kompetensi_keahlian,kode_kompetensi,' . $kompetensi->getKey() . ',id_kompetensi'],
            'nama_kompetensi' => ['required', 'string', 'max:255'],
        ]);

        $kompetensi->update($validated);
        return redirect()->route('admin.kompetensi.index')->with('success', 'Kompetensi berhasil diperbarui');
    }

    // Hapus data
    public function destroy(KompetensiKeahlian $kompetensi)
    {
        $kompetensi->delete();
        return redirect()->route('admin.kompetensi.index')
            ->with('success', 'Kompetensi berhasil dihapus')
            ->with('success_delete', 'Kompetensi berhasil dihapus');
    }
}
