@php
    $first = $pembayaranList->first();
    $siswa = optional($first)->siswa;
    $kelas = optional($siswa)->kelas;
    $spp = optional($first)->spp;
    $petugas = optional($first)->petugas;
    $total = $pembayaranList->sum('jumlah_bayar');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran SPP</title>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #1f2937;
        }

        .container {
            width: 100%;
            max-width: 180mm;
            margin: 0 auto;
        }

        /* Header */
        .header {
            text-align: center;
            padding: 15px 0;
            border-bottom: 3px solid #059669;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 18pt;
            font-weight: bold;
            color: #065f46;
            margin-bottom: 5px;
        }

        .header .school {
            font-size: 13pt;
            font-weight: 600;
            color: #047857;
            margin-bottom: 3px;
        }

        .header .print-date {
            font-size: 9pt;
            color: #6b7280;
            margin-top: 5px;
        }

        /* Info Section */
        .info-section {
            margin-bottom: 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-box {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 10px;
            background-color: #f9fafb;
        }

        .info-box.highlight {
            background-color: #ecfdf5;
            border-color: #6ee7b7;
        }

        .info-row {
            display: flex;
            padding: 4px 0;
        }

        .info-label {
            width: 120px;
            font-size: 10pt;
            color: #6b7280;
        }

        .info-separator {
            width: 15px;
            text-align: center;
            color: #9ca3af;
        }

        .info-value {
            flex: 1;
            font-weight: 600;
            color: #111827;
        }

        /* Section Title */
        .section-title {
            font-size: 11pt;
            font-weight: bold;
            color: #065f46;
            margin-bottom: 10px;
            padding-left: 8px;
            border-left: 4px solid #10b981;
        }

        /* Table */
        .table-wrapper {
            margin-bottom: 20px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #f3f4f6;
        }

        thead th {
            padding: 10px 12px;
            text-align: left;
            font-size: 9pt;
            font-weight: 700;
            color: #374151;
            border-bottom: 2px solid #d1d5db;
        }

        tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody td {
            padding: 8px 12px;
            font-size: 10pt;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .font-semibold {
            font-weight: 600;
        }

        .text-gray {
            color: #6b7280;
        }

        /* Total Row */
        tfoot {
            background-color: #ecfdf5;
            border-top: 2px solid #10b981;
        }

        tfoot td {
            padding: 12px;
            font-weight: bold;
            font-size: 11pt;
            color: #065f46;
        }

        /* Footer Section */
        .footer-section {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #d1d5db;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 60% 40%;
            gap: 20px;
        }

        .note-box {
            background-color: #dbeafe;
            border-left: 4px solid #3b82f6;
            padding: 10px;
            border-radius: 4px;
        }

        .note-box .note-title {
            font-weight: bold;
            font-size: 10pt;
            color: #1e40af;
            margin-bottom: 5px;
        }

        .note-box .note-text {
            font-size: 9pt;
            color: #1e3a8a;
            line-height: 1.5;
        }

        .disclaimer {
            font-size: 8pt;
            color: #6b7280;
            font-style: italic;
            margin-top: 8px;
        }

        .signature-box {
            text-align: right;
        }

        .signature-title {
            font-size: 10pt;
            color: #6b7280;
            margin-bottom: 60px;
        }

        .signature-line {
            display: inline-block;
            min-width: 180px;
            border-top: 2px solid #374151;
            padding-top: 8px;
        }

        .signature-name {
            font-weight: bold;
            font-size: 10pt;
            color: #111827;
        }

        /* Bottom Footer */
        .bottom-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
        }

        .bottom-footer p {
            font-size: 8pt;
            color: #9ca3af;
        }

        /* Print Specific */
        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .container {
                max-width: 100%;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>KWITANSI PEMBAYARAN SPP</h1>
            <div class="school">SMKN 1 PURWOSARI</div>
            <div class="print-date">Tanggal Cetak: {{ now()->format('d F Y, H:i') }} WIB</div>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <div class="info-grid">
                <!-- Left Column -->
                <div>
                    <div class="info-box">
                        <div class="info-row">
                            <div class="info-label">Nama Siswa</div>
                            <div class="info-separator">:</div>
                            <div class="info-value">{{ $siswa->nama ?? '-' }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">NISN</div>
                            <div class="info-separator">:</div>
                            <div class="info-value">{{ $siswa->nisn ?? '-' }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">NIS</div>
                            <div class="info-separator">:</div>
                            <div class="info-value">{{ $siswa->nis ?? '-' }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Kelas</div>
                            <div class="info-separator">:</div>
                            <div class="info-value">{{ $kelas->nama_kelas ?? '-' }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Tahun SPP</div>
                            <div class="info-separator">:</div>
                            <div class="info-value">{{ $spp->tahun ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <div class="info-box highlight">
                        <div class="info-row">
                            <div class="info-label">Tanggal Bayar</div>
                            <div class="info-separator">:</div>
                            <div class="info-value">{{ optional($first->tgl_bayar ?? null)->format('d F Y') }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Petugas</div>
                            <div class="info-separator">:</div>
                            <div class="info-value">{{ $petugas->nama_petugas ?? '-' }}</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Metode Pembayaran</div>
                            <div class="info-separator">:</div>
                            <div class="info-value">Tunai</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Table -->
        <div class="section-title">Detail Pembayaran</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 20%;">Bulan</th>
                        <th style="width: 12%;">Tahun</th>
                        <th style="width: 21%;" class="text-right">Nominal SPP</th>
                        <th style="width: 21%;" class="text-right">Total Diskon</th>
                        <th style="width: 21%;" class="text-right">Jumlah Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pembayaranList as $index => $p)
                        @php
                            $nominalSpp = optional($p->spp)->nominal ?? 0;
                            $totalDiskon = (int)($p->diskon_total_nominal ?? $p->diskon_nominal ?? 0);
                        @endphp
                        <tr>
                            <td class="text-center text-gray">{{ $index + 1 }}</td>
                            <td class="font-semibold">{{ $p->bulan_dibayar }}</td>
                            <td class="text-gray">{{ $p->tahun_dibayar }}</td>
                            <td class="text-right text-gray">Rp {{ number_format($nominalSpp,0,',','.') }}</td>
                            <td class="text-right" style="color: #059669;">Rp {{ number_format($totalDiskon,0,',','.') }}</td>
                            <td class="text-right font-semibold">Rp {{ number_format($p->jumlah_bayar,0,',','.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-right">TOTAL DIBAYAR</td>
                        <td class="text-right" style="font-size: 12pt;">Rp {{ number_format($total,0,',','.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Footer Section -->
        <div class="footer-section">
            <div class="footer-grid">
                <!-- Left: Keterangan -->
                <div>
                    <div class="note-box">
                        <div class="note-title">Keterangan:</div>
                        <div class="note-text">{{ $message ?? 'Transaksi berhasil disimpan dan tercatat dalam sistem.' }}</div>
                    </div>
                    <div class="disclaimer">
                        * Harap simpan kwitansi ini sebagai bukti pembayaran yang sah.
                    </div>
                </div>

                <!-- Right: Signature -->
                <div class="signature-box">
                    <div class="signature-title">Petugas,</div>
                    <div class="signature-line">
                        <div class="signature-name">{{ $petugas->nama_petugas ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Footer -->
        <div class="bottom-footer">
            <p>Dokumen ini dicetak secara otomatis dan sah tanpa tanda tangan basah.</p>
            <p>SMKN 1 PURWOSARI - Sistem Pembayaran SPP</p>
        </div>
    </div>
</body>
</html>
