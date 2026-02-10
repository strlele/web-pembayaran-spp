<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;

class LaporanController extends Controller
{
    public function index()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        return view('admin.laporan.index', compact('kelas'));
    }

    public function exportExcel(Request $request)
    {
        $data = $this->getLaporanData($request);
        // We will create an export class later, utilizing LaporanExport
        // For now, let's just make sure the controller logic exists.
        // Or we can use a simple collection export if the class is not mandatory yet,
        // but creating a dedicated export class is cleaner.

        // Note: You need to create App\Exports\LaporanExport class.
        return Excel::download(new \App\Exports\LaporanExport($data), 'laporan-pembayaran.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getLaporanData($request);
        $pdf = Pdf::loadView('admin.laporan.pdf', compact('data'));
        return $pdf->download('laporan-pembayaran.pdf');
    }

    private function getLaporanData(Request $request)
    {
        $request->validate([
            'tgl_awal' => 'required|date',
            'tgl_akhir' => 'required|date|after_or_equal:tgl_awal',
        ]);

        $query = Pembayaran::with(['siswa.kelas', 'petugas', 'spp'])
            ->whereBetween('tgl_bayar', [$request->tgl_awal, $request->tgl_akhir]);

        if ($request->filled('id_kelas')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('id_kelas', $request->id_kelas);
            });
        }

        return $query->latest('tgl_bayar')->get();
    }
}
