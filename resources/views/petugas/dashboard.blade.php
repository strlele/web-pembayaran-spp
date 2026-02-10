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

    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm">
      <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
          <h2 class="text-base font-semibold text-[#0F172A]">Transaksi Terakhir</h2>
          <p class="text-xs text-gray-500 mt-0.5">Daftar 5 transaksi terakhir yang Anda entri.</p>
        </div>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm whitespace-nowrap">
          <thead>
            <tr
              class="text-left text-[0.72rem] uppercase tracking-[0.16em] text-gray-500 border-b border-gray-100 bg-gray-50">
              <th class="py-3 px-4">Tanggal</th>
              <th class="py-3 px-4">NISN</th>
              <th class="py-3 px-4">Bulan/Tahun</th>
              <th class="py-3 px-4">Jumlah</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 bg-white">
            @forelse($transaksiTerakhir as $trx)
              <tr class="hover:bg-gray-50/60">
                <td class="py-3 px-4">{{ optional($trx->tgl_bayar)->format('d M Y') }}</td>
                <td class="py-3 px-4 font-medium text-gray-800">{{ $trx->nisn }}</td>
                <td class="py-3 px-4 text-gray-700">{{ $trx->bulan_dibayar }} / {{ $trx->tahun_dibayar }}</td>
                <td class="py-3 px-4 font-semibold text-gray-900">Rp {{ number_format($trx->jumlah_bayar, 0, ',', '.') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="py-6 px-4 text-center text-gray-500">Belum ada transaksi yang Anda entri.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
