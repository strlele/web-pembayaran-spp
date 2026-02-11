@php
    $first = $pembayaranList->first();
    $siswa = optional($first)->siswa;
    $kelas = optional($siswa)->kelas;
    $kodeKompetensi = optional($kelas?->kompetensi)->kode_kompetensi;
    $kelasNama = $kelas?->nama_kelas;
    $kelasKode = $kelasNama;
    if ($kelasNama && $kodeKompetensi && stripos($kelasNama, $kodeKompetensi) === false) {
        $kelasKode = $kelasNama . '-' . $kodeKompetensi;
    }
    $spp = optional($first)->spp;
    $petugas = optional($first)->petugas;
    $total = $pembayaranList->sum('jumlah_bayar');
    $transYear = $first->tahun_dibayar ?? now()->year;
    $transId = $first->id_pembayaran ?? 0;
    $noTransaksi = sprintf('SPP/%s/%04d', $transYear, $transId);

    $logoPath = public_path('img/logo/logo_smk.png');
    $logoSrc = '';
    if (is_file($logoPath)) {
        $logoSrc = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
    }

    if (!function_exists('terbilang')) {
        function terbilang($angka)
        {
            $angka = (int) $angka;
            $bil = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];

            if ($angka < 12) {
                return $bil[$angka];
            }
            if ($angka < 20) {
                return terbilang($angka - 10) . ' belas';
            }
            if ($angka < 100) {
                return terbilang((int) ($angka / 10)) . ' puluh ' . terbilang($angka % 10);
            }
            if ($angka < 200) {
                return 'seratus ' . terbilang($angka - 100);
            }
            if ($angka < 1000) {
                return terbilang((int) ($angka / 100)) . ' ratus ' . terbilang($angka % 100);
            }
            if ($angka < 2000) {
                return 'seribu ' . terbilang($angka - 1000);
            }
            if ($angka < 1000000) {
                return terbilang((int) ($angka / 1000)) . ' ribu ' . terbilang($angka % 1000);
            }
            if ($angka < 1000000000) {
                return terbilang((int) ($angka / 1000000)) . ' juta ' . terbilang($angka % 1000000);
            }
            if ($angka < 1000000000000) {
                return terbilang((int) ($angka / 1000000000)) . ' miliar ' . terbilang($angka % 1000000000);
            }
            return terbilang((int) ($angka / 1000000000000)) . ' triliun ' . terbilang($angka % 1000000000000);
        }
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi Pembayaran SPP</title>
    <style>
        @page {
            size: A4;
            margin: 14mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: sans-serif;
            font-size: 10pt;
            color: #000;
        }

        .container { width: 100%; margin: 0 auto; }

        .header-row { display: table; width: 100%; }
        .header-logo { display: table-cell; width: 85px;}
        .header-logo img { max-width: 75px; }
        .header-text { display: table-cell; text-align: start; vertical-align: top; }

        .header-text h1 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header-text p {
            margin: 2px 0;
            font-size: 9pt;
        }

        .title {
            margin-top: 8px;
            margin-bottom: 8px;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 4px 0;
        }

        .info-section {
            margin-top: 12px;
            margin-bottom: 12px;
        }

        .info-row {
            display: table;
            width: 100%;
        }

        .info-left {
            display: table-cell;
            width: 55%;
            vertical-align: top;
            padding: 2px 0;
        }

        .info-right {
            display: table-cell;
            width: 40%;
            vertical-align: top;
            padding: 2px 0;
            padding-left: 50px;
        }

        .info-item {
            display: table;
            width: 100%;
            margin-bottom: 4px;
        }

        .info-label {
            display: table-cell;
            width: 110px;
            padding-right: 10px;
        }

        .info-separator {
            display: table-cell;
            width: 15px;
            text-align: center;
        }

        .info-value {
            display: table-cell;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .detail-table th, .detail-table td { padding: 4px 6px; font-size: 9pt; }
        .detail-table thead th {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }
        .detail-table tbody td { border-bottom: 0; }
        .detail-table .total-row td {
            border-top: 1px solid #000;
            font-weight: bold;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }

        .mt-2 { margin-top: 8px; }
        .mt-4 { margin-top: 16px; }

        .footer { width: 100%; }
        .footer td { vertical-align: top; font-size: 10pt; }

        .summary-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .summary-table td { vertical-align: top; font-size: 9pt; }
        .summary-total {
            border-top: 1px solid #000;
            padding-top: 6px;
            text-align: right;
            font-weight: bold;
        }

        hr.bottom-line {
            margin-top: 4px;
            margin-bottom: 4px;
            border: 0;
            border-top: 1px solid #000;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-row">
        <div class="header-logo">
            @if($logoSrc)
                <img src="{{ $logoSrc }}" alt="Logo SMK">
            @endif
        </div>
        <div class="header-text">
            <h1>SMKN 1 PURWOSARI</h1>
            <p>Jl. Raya Purwosari, Polerejo, Purwosari, Pasuruan, Jawa Timur</p>
            <p>Telp. 085136075267 | Email: purwosarismkn1@yahoo.co.id | Laman: www.smkn1purwosari.sch.id</p>
        </div>
    </div>

    <div class="title">BUKTI PEMBAYARAN SPP SISWA</div>

    <div class="info-section">
        <div class="info-row">
            <div class="info-left">
                <div class="info-item">
                    <span class="info-label">Nama Siswa</span>
                    <span class="info-separator">:</span>
                    <span class="info-value">{{ $siswa->nama ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">NIS / NISN</span>
                    <span class="info-separator">:</span>
                    <span class="info-value">{{ $siswa->nis ?? '-' }} / {{ $siswa->nisn ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kelas</span>
                    <span class="info-separator">:</span>
                    <span class="info-value">{{ $kelasKode ?: '-' }}</span>
                </div>
            </div>
            <div class="info-right">
                <div class="info-item">
                    <span class="info-label">No. Transaksi</span>
                    <span class="info-separator">:</span>
                    <span class="info-value">{{ $noTransaksi }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tanggal</span>
                    <span class="info-separator">:</span>
                    <span class="info-value">{{ optional($first->tgl_bayar ?? null)->format('d-m-Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Petugas</span>
                    <span class="info-separator">:</span>
                    <span class="info-value">{{ $petugas->nama_petugas ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <table class="detail-table mt-4">
        <thead>
        <tr>
            <th style="width: 5%;" class="text-center">No.</th>
            <th style="width: 45%;" class="text-left">Keterangan Pembayaran</th>
            <th style="width: 20%;" class="text-right">Nominal SPP</th>
            <th style="width: 15%;" class="text-right">Diskon</th>
            <th style="width: 20%;" class="text-right">Jumlah Bayar</th>
        </tr>
        </thead>
        <tbody>
        @foreach($pembayaranList as $index => $p)
            @php
                $nominalSpp = optional($p->spp)->nominal ?? 0;
                $totalDiskon = (int)($p->diskon_total_nominal ?? $p->diskon_nominal ?? 0);
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-left">SPP Bulan {{ $p->bulan_dibayar }} {{ $p->tahun_dibayar }}</td>
                <td class="text-right">{{ number_format($nominalSpp,0,',','.') }}</td>
                <td class="text-right">{{ number_format($totalDiskon,0,',','.') }}</td>
                <td class="text-right">{{ number_format($p->jumlah_bayar,0,',','.') }}</td>
            </tr>
        @endforeach
        <tr class="total-row summary-total">
            <td colspan="4" class="text-right"><strong>Total Dibayar</strong></td>
            <td class="text-right"><strong>{{ number_format($total,0,',','.') }}</strong></td>
        </tr>
        </tbody>
    </table>

    <table class="summary-table">
        <tr>
            <td width="65%">
                <strong>Terbilang :</strong>
                <span style="font-style: italic;">{{ ucwords(trim(terbilang($total))) }} Rupiah</span>
            </td>
            <td width="35%" class="summary-total"></td>
        </tr>
    </table>

    <table class="footer">
        <tr>
            <td width="60%">
                <p><strong>Catatan:</strong></p>
                <p style="font-size: 11px">- Simpan kwitansi ini sebagai bukti pembayaran yang sah.</p>
                <p style="font-size: 11px">- Uang yang sudah dibayarkan tidak dapat diminta kembali.</p>
            </td>
            <td width="40%" class="text-right" style="padding-top: 18px;">
                <p>Petugas,</p>
                <br><br><br>
                <p><strong>{{ $petugas->nama_petugas ?? '-' }}</strong></p>
            </td>
        </tr>
    </table>

    <hr class="bottom-line">
    <p style="font-size: 8pt; text-align: center;">Dicetak pada: {{ now()->format('d-m-Y') }}</p>
</div>
</body>
</html>