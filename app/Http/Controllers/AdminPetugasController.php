<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminPetugasController extends Controller
{
    // Tampilkan daftar petugas
    public function index()
    {
        // Batasi tampilan data per halaman menjadi 5 dan hanya tampilkan level petugas (bukan admin)
        $items = Petugas::where('level', 'petugas')->orderBy('nama_petugas')->paginate(5);
        return view('admin.petugas.index', compact('items'));
    }

    // Form create petugas
    public function create()
    {
        return view('admin.petugas.create');
    }

    // Simpan petugas baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required','string','max:100','unique:petugas,username'],
            'password' => ['required','string','min:6'],
            'nama_petugas' => ['required','string','max:100'],
            'level' => ['required','in:admin,petugas'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $petugas = Petugas::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Petugas berhasil ditambahkan', 'data' => $petugas], 201);
        }
        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil ditambahkan');
    }

    // Form edit petugas
    public function edit(Petugas $petugas)
    {
        return view('admin.petugas.edit', compact('petugas'));
    }

    // Update petugas
    public function update(Request $request, Petugas $petugas)
    {
        $validated = $request->validate([
            'username' => ['required','string','max:100','unique:petugas,username,' . $petugas->getKey() . ',id_petugas'],
            'password' => ['nullable','string','min:6'],
            'nama_petugas' => ['required','string','max:100'],
            'level' => ['required','in:admin,petugas'],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $petugas->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Petugas berhasil diperbarui']);
        }
        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil diperbarui');
    }

    // Hapus petugas
    public function destroy(Petugas $petugas)
    {
        $petugas->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Petugas berhasil dihapus']);
        }
        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil dihapus');
    }
}
