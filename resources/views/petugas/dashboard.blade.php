@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')

@section('content')
  <div class="max-w-[1200px] mx-auto space-y-6">
    <div>
      <h1 class="text-3xl font-bold text-[#0F172A] tracking-tight">Dashboard Petugas</h1>
      <p class="mt-1 text-sm text-gray-500">Ringkasan transaksi yang telah Anda entri.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
      <div
        class="bg-gradient-to-br from-[#10B981] via-[#047857] to-[#0F172A] text-white rounded-2xl p-6 flex flex-col justify-between shadow-md">
        <div class="text-[0.7rem] uppercase tracking-[0.18em] opacity-80 mb-2">Transaksi Hari Ini</div>
        <div class="text-3xl md:text-4xl font-bold leading-none mb-1">{{ number_format($transaksiHariIni) }}</div>
        <div class="text-[0.78rem] opacity-90">Jumlah transaksi yang Anda entri pada tanggal hari ini.</div>
      </div>

      <div
        class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col justify-between shadow-sm hover:shadow-lg transition">
        <div class="text-[0.7rem] uppercase tracking-[0.18em] text-gray-600 mb-2">Transaksi Bulan Ini</div>
        <div class="text-2xl md:text-3xl font-bold text-[#0F172A] leading-none mb-1">{{ number_format($transaksiBulanIni) }}</div>
        <div class="text-[0.78rem] text-gray-600">Total transaksi yang Anda entri selama bulan
          {{ now()->translatedFormat('F Y') }}.</div>
      </div>

      <div
        class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col justify-between shadow-sm hover:shadow-lg transition">
        <div class="text-[0.7rem] uppercase tracking-[0.18em] text-gray-600 mb-2">Pendapatan Hari Ini</div>
        <div class="text-2xl md:text-3xl font-bold text-[#0F172A] leading-none mb-1">Rp
          {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
        <div class="text-[0.78rem] text-gray-600">Total nominal pembayaran SPP yang Anda entri hari ini.</div>
      </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-6">
      <div class="flex items-center justify-between mb-5">
        <div>
          <h3 class="text-base font-semibold text-[#0F172A]">Akses Cepat</h3>
          <p class="text-xs text-gray-500 mt-0.5">Akses cepat ke menu penting.</p>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <a href="{{ route('petugas.pembayaran') }}"
           class="group rounded-xl bg-emerald-50 hover:bg-emerald-100/70 border border-emerald-100 px-4 py-4 flex flex-col gap-2 transition">
          <div class="w-9 h-9 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
            <i class="bi bi-wallet2"></i>
          </div>
          <div class="text-[0.78rem] font-semibold text-[#0F172A]">Entri Pembayaran</div>
          <span class="text-[0.7rem] text-emerald-700/80">Simpan transaksi baru</span>
        </a>

        <a href="{{ route('petugas.pembayaran.history') }}"
           class="group rounded-xl bg-emerald-50/60 hover:bg-emerald-100/80 border border-emerald-100 px-4 py-4 flex flex-col gap-2 transition">
          <div class="w-9 h-9 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
            <i class="bi bi-clock-history"></i>
          </div>
          <div class="text-[0.78rem] font-semibold text-[#0F172A]">History Pembayaran</div>
          <span class="text-[0.7rem] text-emerald-700/80">Lihat transaksi Anda</span>
        </a>
      </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm">
      <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
          <h2 class="text-base font-semibold text-[#0F172A]">Transaksi Terakhir</h2>
          <p class="text-xs text-gray-500 mt-0.5">Daftar 5 transaksi terakhir yang Anda entri.</p>
        </div>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead>
            <tr class="text-left text-[0.72rem] uppercase tracking-[0.16em] text-gray-500 border-b border-gray-100">
              <th class="py-3 pr-4 px-4">Nama Siswa</th>
              <th class="py-3 px-4">Kelas</th>
              <th class="py-3 px-4">Bulan</th>
              <th class="py-3 px-4">Jumlah</th>
              <th class="py-3 px-4 text-center">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @forelse($transaksiTerakhir as $trx)
              <tr class="hover:bg-gray-50/60">
                <td class="py-3 pr-4 px-4">
                  <div class="flex items-center gap-3">
                    @php
                      $namaSiswa = optional($trx->siswa)->nama ?? '-';
                      $inisial = collect(explode(' ', $namaSiswa))->filter()->map(fn($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                    @endphp
                    <div class="w-9 h-9 rounded-full bg-emerald-500/10 text-emerald-700 flex items-center justify-center text-xs font-semibold">
                      {{ $inisial ?: '??' }}
                    </div>
                    <div>
                      <div class="text-[0.9rem] font-medium text-[#0F172A]">{{ $namaSiswa }}</div>
                      <div class="text-[0.7rem] text-gray-500">NISN: {{ $trx->nisn }}</div>
                    </div>
                  </div>
                </td>
                <td class="py-3 px-4 text-[0.85rem] text-gray-600">
                  @php($kelas = optional($trx->siswa)->kelas)
                  @if($kelas)
                    {{ $kelas->nama_kelas }}
                    @if(optional($kelas->kompetensi)->kode_kompetensi)
                      - {{ $kelas->kompetensi->kode_kompetensi }}
                    @endif
                  @else
                    -
                  @endif
                </td>
                <td class="py-3 px-4 text-[0.85rem] text-gray-600">{{ $trx->bulan_dibayar }} {{ $trx->tahun_dibayar }}</td>
                <td class="py-3 px-4 text-[0.85rem] text-gray-900 font-semibold">Rp {{ number_format($trx->jumlah_bayar, 0, ',', '.') }}</td>
                <td class="py-3 px-4 text-center">
                  <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[0.7rem] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">Lunas</span>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="py-6 px-4 text-center text-gray-500">Belum ada transaksi yang Anda entri.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
