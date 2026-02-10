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
    </header>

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
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $row->petugas->nama_petugas ?? '-' }}</td>
                    <td>{{ $row->siswa->nama ?? '-' }}</td>
                    <td>{{ $row->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td>{{ date('d/m/Y', strtotime($row->tgl_bayar)) }}</td>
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
