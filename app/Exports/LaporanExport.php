<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class LaporanExport implements FromCollection, WithHeadings, WithMapping, WithEvents
{
    protected $data;
    protected $rekap;

    private function extractTingkat(string $namaKelas): ?string
    {
        $namaKelas = trim($namaKelas);
        if ($namaKelas === '') {
            return null;
        }

        $upper = strtoupper($namaKelas);
        if (str_starts_with($upper, 'XII')) {
            return 'XII';
        }
        if (str_starts_with($upper, 'XI')) {
            return 'XI';
        }
        if (str_starts_with($upper, 'X')) {
            return 'X';
        }
        return null;
    }

    public function __construct($data, $rekap = null)
    {
        $this->data = $data instanceof Collection ? $data : collect($data);
        $this->rekap = $rekap;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Petugas',
            'Siswa',
            'Kelas',
            'Tanggal Bayar',
            'Bulan Dibayar',
            'Tahun Dibayar',
            'Jumlah Bayar',
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        $kelasNama = (string) ($row->siswa?->kelas?->nama_kelas ?? '');
        $tingkat = $this->extractTingkat($kelasNama);
        $kodeKompetensi = (string) ($row->siswa?->kelas?->kompetensi?->kode_kompetensi ?? '');
        $kelasKode = $kelasNama;
        if ($tingkat && $kodeKompetensi !== '') {
            $kelasKode = $tingkat . '-' . $kodeKompetensi;
        }
        if (trim((string) $kelasKode) === '') {
            $kelasKode = '-';
        }

        return [
            $no,
            $row->petugas?->nama_petugas ?? '-',
            $row->siswa?->nama ?? '-',
            $kelasKode,
            optional($row->tgl_bayar)->format('Y-m-d'),
            $row->bulan_dibayar,
            $row->tahun_dibayar,
            $row->jumlah_bayar,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                if (empty($this->rekap)) {
                    return;
                }

                $sheet = $event->sheet;
                $dataCount = $this->data->count();
                $row = $dataCount + 3;

                $sheet->setCellValue('A' . $row, 'Rekap per Kelas');
                $row++;
                $sheet->setCellValue('A' . $row, 'Kelas');
                $sheet->setCellValue('B' . $row, 'Total Transaksi');
                $sheet->setCellValue('C' . $row, 'Total Nominal');
                $row++;
                foreach (($this->rekap['kelas'] ?? []) as $r) {
                    $sheet->setCellValue('A' . $row, $r['label'] ?? '-');
                    $sheet->setCellValue('B' . $row, (int) ($r['total_transaksi'] ?? 0));
                    $sheet->setCellValue('C' . $row, (int) ($r['total_nominal'] ?? 0));
                    $row++;
                }

                $row++;
                $sheet->setCellValue('A' . $row, 'Rekap per Jurusan');
                $row++;
                $sheet->setCellValue('A' . $row, 'Jurusan');
                $sheet->setCellValue('B' . $row, 'Total Transaksi');
                $sheet->setCellValue('C' . $row, 'Total Nominal');
                $row++;
                foreach (($this->rekap['kompetensi'] ?? []) as $r) {
                    $sheet->setCellValue('A' . $row, $r['label'] ?? '-');
                    $sheet->setCellValue('B' . $row, (int) ($r['total_transaksi'] ?? 0));
                    $sheet->setCellValue('C' . $row, (int) ($r['total_nominal'] ?? 0));
                    $row++;
                }
            },
        ];
    }
}
