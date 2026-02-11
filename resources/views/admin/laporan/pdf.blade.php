<!DOCTYPE html>
<html>

<head>
    <title>Laporan Pembayaran SPP</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        header {
            text-align: center;
            margin-bottom: 20px;
        }

        h1 {
            margin: 0;
            font-size: 18px;
        }

        p {
            margin: 5px 0;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>
    <header>
        <h1>Laporan Pembayaran SPP</h1>
        <p>Dicetak Tanggal: {{ date('d F Y') }}</p>
        @if(isset($request))
            @php
                $periode = (string) $request->string('periode', 'rentang');
                if ($periode === 'semua') {
                    $filterText = 'Semua data';
                } elseif ($periode === 'bulan') {
                    $filterText = 'Bulan ' . (string) $request->string('bulan', '') . ' ' . (string) $request->string('tahun', (string) now()->year);
                } elseif ($periode === 'tahun') {
                    $filterText = 'Tahun ' . (string) $request->string('tahun', (string) now()->year);
                } else {
                    $filterText = 'Tanggal ' . (string) $request->string('tgl_awal', '') . ' s/d ' . (string) $request->string('tgl_akhir', '');
                }

                $tingkat = $request->filled('tingkat') ? (string) $request->string('tingkat') : '';
                $kodeKompetensi = $request->filled('kode_kompetensi') ? (string) $request->string('kode_kompetensi') : '';
                if ($tingkat !== '' && $kodeKompetensi !== '') {
                    $filterText .= ' | Kelas: ' . $tingkat . '-' . $kodeKompetensi;
                } elseif ($tingkat !== '') {
                    $filterText .= ' | Tingkat: ' . $tingkat;
                } elseif ($kodeKompetensi !== '') {
                    $filterText .= ' | Kode Jurusan: ' . $kodeKompetensi;
                }
            @endphp
            <p style="margin-top: 10px;">Filter: {{ $filterText }}</p>
        @endif
        @if(isset($summary))
            <p>
                Total Transaksi: {{ number_format($summary['total_transaksi'] ?? 0) }}
                | Total Nominal: Rp {{ number_format((int)($summary['total_nominal'] ?? 0),0,',','.') }}
            </p>
        @endif
    </header>

    @if(!empty($rekap))
        <table>
            <thead>
                <tr>
                    <th colspan="3">Rekap per Kelas</th>
                </tr>
                <tr>
                    <th>Kelas</th>
                    <th>Total Transaksi</th>
                    <th class="text-right">Total Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse(($rekap['kelas'] ?? []) as $r)
                    <tr>
                        <td>{{ $r['label'] ?? '-' }}</td>
                        <td>{{ number_format((int)($r['total_transaksi'] ?? 0)) }}</td>
                        <td class="text-right">Rp {{ number_format((int)($r['total_nominal'] ?? 0),0,',','.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center;">Tidak ada data rekap.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <table>
            <thead>
                <tr>
                    <th colspan="3">Rekap per Jurusan</th>
                </tr>
                <tr>
                    <th>Jurusan</th>
                    <th>Total Transaksi</th>
                    <th class="text-right">Total Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse(($rekap['kompetensi'] ?? []) as $r)
                    <tr>
                        <td>{{ $r['label'] ?? '-' }}</td>
                        <td>{{ number_format((int)($r['total_transaksi'] ?? 0)) }}</td>
                        <td class="text-right">Rp {{ number_format((int)($r['total_nominal'] ?? 0),0,',','.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center;">Tidak ada data rekap.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Petugas</th>
                <th>Siswa</th>
                <th>Kelas</th>
                <th>Tanggal Bayar</th>
                <th>Bulan</th>
                <th>Tahun</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @forelse($data as $key => $row)
                @php $total += $row->jumlah_bayar; @endphp
                @php($kelasNama = (string) ($row->siswa?->kelas?->nama_kelas ?? ''))
                @php($upperKelas = strtoupper($kelasNama))
                @php($tingkat = str_starts_with($upperKelas, 'XII') ? 'XII' : (str_starts_with($upperKelas, 'XI') ? 'XI' : (str_starts_with($upperKelas, 'X') ? 'X' : null)))
                @php($kodeKompetensi = (string) ($row->siswa?->kelas?->kompetensi?->kode_kompetensi ?? ''))
                @php($kelasKode = $kelasNama)
                @php(
                    $kelasKode = ($tingkat && $kodeKompetensi !== '')
                        ? ($tingkat.'-'.$kodeKompetensi)
                        : ($kelasKode !== '' ? $kelasKode : '-')
                )
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $row->petugas?->nama_petugas ?? '-' }}</td>
                    <td>{{ $row->siswa?->nama ?? '-' }}</td>
                    <td>{{ $kelasKode }}</td>
                    <td>{{ optional($row->tgl_bayar)->format('d/m/Y') }}</td>
                    <td>{{ $row->bulan_dibayar }}</td>
                    <td>{{ $row->tahun_dibayar }}</td>
                    <td class="text-right">Rp {{ number_format($row->jumlah_bayar, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7" class="text-right">Total</th>
                <th class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

</body>

</html>
