<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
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
        return [
            $no,
            $row->petugas->nama_petugas ?? '-',
            $row->siswa->nama ?? '-',
            $row->siswa->kelas->nama_kelas ?? '-',
            optional($row->tgl_bayar)->format('Y-m-d'),
            $row->bulan_dibayar,
            $row->tahun_dibayar,
            $row->jumlah_bayar,
        ];
    }
}
