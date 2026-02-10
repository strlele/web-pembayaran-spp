<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\KompetensiKeahlian;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    // Tampilkan daftar kelas
    public function index()
    {
        // Batasi tampilan data per halaman menjadi 5
        $items = Kelas::with('kompetensi')->orderBy('nama_kelas')->paginate(5);
        $kompetensi = KompetensiKeahlian::orderBy('nama_kompetensi')->get();
        return view('admin.kelas.index', compact('items', 'kompetensi'));
    }

    // Form create kelas
    public function create()
    {
        $kompetensi = KompetensiKeahlian::orderBy('nama_kompetensi')->get();
        return view('admin.kelas.create', compact('kompetensi'));
    }

    // Simpan kelas
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'nama_kelas' => ['required','string','max:100', 'unique:kelas,nama_kelas,NULL,id_kelas,id_kompetensi,' . $request->id_kompetensi],
                'id_kompetensi' => ['required','exists:kompetensi_keahlian,id_kompetensi'],
            ],
            [
                'nama_kelas.unique' => 'Data kelas sudah ada.',
            ],
        );

        Kelas::create($validated);
        // Jika request dari AJAX (fetch dengan Accept: application/json),
        // set flash session terlebih dahulu lalu kirim JSON.
        if ($request->wantsJson()) {
            session()->flash('success', 'Kelas berhasil ditambahkan');
            session()->flash('success_add', 'Kelas berhasil ditambahkan');

            return response()->json([
                'message' => 'Kelas berhasil ditambahkan',
            ]);
        }

        // Untuk request biasa, redirect seperti sebelumnya
        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan')
            ->with('success_add', 'Kelas berhasil ditambahkan');
    }

    // Form edit kelas
    public function edit(Kelas $kelas)
    {
        $kompetensi = KompetensiKeahlian::orderBy('nama_kompetensi')->get();
        return view('admin.kelas.edit', compact('kelas','kompetensi'));
    }

    // Update kelas
    public function update(Request $request, Kelas $kelas)
    {
        $validated = $request->validate(
            [
                'nama_kelas' => ['required','string','max:100', 'unique:kelas,nama_kelas,' . $kelas->getKey() . ',id_kelas,id_kompetensi,' . $request->id_kompetensi],
                'id_kompetensi' => ['required','exists:kompetensi_keahlian,id_kompetensi'],
            ],
            [
                'nama_kelas.unique' => 'Data kelas sudah ada.',
            ],
        );

        $kelas->update($validated);
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui');
    }

    // Hapus kelas
    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil dihapus')
            ->with('success_delete', 'Kelas berhasil dihapus');
    }
}
