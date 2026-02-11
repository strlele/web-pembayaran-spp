@extends('layouts.petugas')

@section('title', 'Petugas | History Pembayaran')

@section('content')
<div class="bg-gray-100 min-h-screen">
  <div class="max-w-7xl mx-auto px-6 py-4 lg:py-8">
    <!-- Header -->
    <div class="mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-3xl font-bold text-gray-900">History Pembayaran</h1>
          <nav class="flex mt-2 text-sm text-gray-500">
            <span>Pembayaran</span>
            <span class="mx-2">/</span>
            <span>History</span>
            <span class="mx-2">/</span>
            <span class="text-gray-900 font-medium">History Pembayaran</span>
          </nav>
        </div>

        <a href="{{ route('petugas.pembayaran') }}"
          class="inline-flex items-center gap-2 rounded-lg border border-emerald-300 text-emerald-700 px-6 py-3 font-medium bg-white hover:bg-emerald-50 transition-colors shadow-sm">
          <i class="bi bi-wallet2"></i>
          Ke Entri Pembayaran
        </a>
      </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-lg shadow-sm mb-6 p-6">
      <form method="GET">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
          <div>
            <label class="block text-sm font-semibold text-gray-900 mb-2">Siswa (NISN)</label>
            <select name="nisn" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition-colors">
              <option value="">Semua</option>
              @isset($siswaOptions)
                @foreach($siswaOptions as $s)
                  @php($kelasNama = $s->kelas?->nama_kelas)
                  @php($kodeKompetensi = $s->kelas?->kompetensi?->kode_kompetensi)
                  @php($kelasKode = $kelasNama)
                  @php(
                    $kelasKode = ($kelasNama && $kodeKompetensi && stripos($kelasNama, $kodeKompetensi) === false)
                      ? ($kelasNama.'-'.$kodeKompetensi)
                      : $kelasNama
                  )
                  <option value="{{ $s->nisn }}" {{ request('nisn')==$s->nisn ? 'selected' : '' }}>
                    {{ $s->nama }}{{ $kelasKode ? ' – '.$kelasKode : '' }} ({{ $s->nisn }})
                  </option>
                @endforeach
              @endisset
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-900 mb-2">Bulan</label>
            @php($bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'])
            <select name="bulan" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition-colors">
              <option value="">Semua</option>
              @foreach($bulanList as $b)
                <option value="{{ $b }}" {{ request('bulan')==$b ? 'selected' : '' }}>{{ $b }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-900 mb-2">Tahun</label>
            <input type="text" name="tahun" value="{{ request('tahun') }}" placeholder="cth: 2026" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition-colors">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-900 mb-2">SPP</label>
            <select name="id_spp" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition-colors">
              <option value="">Semua</option>
              @isset($sppOptions)
                @foreach($sppOptions as $spp)
                  <option value="{{ $spp->id_spp }}" {{ request('id_spp')==$spp->id_spp ? 'selected' : '' }}>Tahun {{ $spp->tahun }} - Rp {{ number_format($spp->nominal,0,',','.') }}</option>
                @endforeach
              @endisset
            </select>
          </div>
          <div class="flex items-end">
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-emerald-500 via-emerald-600 to-emerald-700 text-white px-6 py-3 font-medium hover:from-emerald-600 hover:via-emerald-700 hover:to-emerald-800 transition-all shadow-lg">
              <i class="bi bi-funnel"></i>
              Filter
            </button>
          </div>
        </div>
      </form>
    </div>

    <!-- Card Container -->
    <div class="bg-white rounded-lg shadow-sm">

      <!-- Table -->
      <div class="overflow-hidden rounded-lg">
        <div class="overflow-x-auto">
          <table class="min-w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
              <tr>
                <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">
                  <div class="flex items-center gap-1">
                    Tanggal
                    <i class="bi bi-arrow-down-up text-gray-400"></i>
                  </div>
                </th>
                <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">
                  <div class="flex items-center gap-1">
                    Siswa
                    <i class="bi bi-arrow-down-up text-gray-400"></i>
                  </div>
                </th>
                <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">
                  <div class="flex items-center gap-1">
                    Bulan
                    <i class="bi bi-arrow-down-up text-gray-400"></i>
                  </div>
                </th>
                <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">
                  <div class="flex items-center gap-1">
                    Tahun
                    <i class="bi bi-arrow-down-up text-gray-400"></i>
                  </div>
                </th>
                <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">
                  <div class="flex items-center gap-1">
                    Jumlah
                    <i class="bi bi-arrow-down-up text-gray-400"></i>
                  </div>
                </th>
                <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              @forelse($items as $row)
                <tr class="hover:bg-gray-50 transition-colors">
                  <td class="py-4 px-6 text-sm text-gray-900 whitespace-nowrap">
                    {{ \Illuminate\Support\Carbon::parse($row->tgl_bayar)->format('d-m-Y') }}
                  </td>
                  <td class="py-4 px-6 text-sm">
                    @php(
                      $namaSiswa = $row->nama_siswa ?? $row->nama ?? optional($row->siswa ?? null)->nama ?? ''
                    )
                    @php(
                      $kelasLabel = $row->kelas_nama ?? optional(optional($row->siswa ?? null)->kelas ?? null)->nama_kelas ?? ''
                    )
                    @php($kodeKompetensi = $row->kode_kompetensi ?? optional(optional(optional($row->siswa ?? null)->kelas ?? null)->kompetensi ?? null)->kode_kompetensi ?? '')
                    @php(
                      $kelasKode = ($kelasLabel && $kodeKompetensi && stripos($kelasLabel, $kodeKompetensi) === false)
                        ? ($kelasLabel.'-'.$kodeKompetensi)
                        : $kelasLabel
                    )
                    @php(
                      $kelasTeks = $kelasKode ? (\Illuminate\Support\Str::startsWith($kelasKode,'Kelas') ? $kelasKode : 'Kelas '.$kelasKode) : ''
                    )
                    <div class="font-medium text-gray-900">{{ $namaSiswa }}</div>
                    <div class="text-gray-600 text-xs">{{ $row->nisn }}@if($kelasTeks) - {{ $kelasTeks }}@endif</div>
                  </td>
                  <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap">
                    {{ $row->bulan_dibayar }}
                  </td>
                  <td class="py-4 px-6 text-sm font-medium text-gray-900 whitespace-nowrap">
                    {{ $row->tahun_dibayar }}
                  </td>
                  <td class="py-4 px-6 text-sm font-semibold text-gray-900 whitespace-nowrap">
                    Rp {{ number_format($row->jumlah_bayar,0,',','.') }}
                  </td>
                  <td class="py-4 px-6">
                    @php($detailId = 'detail_'.($row->id ?? md5($row->nisn.$row->tgl_bayar.$row->bulan_dibayar.$row->tahun_dibayar)))
                    <div class="flex items-center gap-2">
                      <button type="button"
                              class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-blue-300 hover:bg-blue-50 transition-colors"
                              data-toggle-details="#{{ $detailId }}"
                              title="Detail">
                        <i class="bi bi-eye text-blue-600"></i>
                      </button>
                      @php($pembayaranId = $row->id_pembayaran ?? $row->id ?? null)
                      @if($pembayaranId)
                        <a href="{{ route('petugas.pembayaran.kwitansi', $pembayaranId) }}"
                           class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-emerald-300 hover:bg-emerald-50 transition-colors"
                           title="Cetak Kwitansi (PDF)">
                          <i class="bi bi-printer text-emerald-600"></i>
                        </a>
                      @endif
                    </div>
                  </td>
                </tr>
                <tr id="{{ $detailId }}" class="hidden bg-gray-50">
                  <td colspan="6" class="px-6 py-4">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-4 text-sm">
                      <div class="rounded-lg border border-gray-200 bg-white p-4">
                        <div class="text-gray-500 text-xs mb-1">Tahun (terpisah)</div>
                        <div class="font-medium text-gray-900">{{ $row->tahun_dibayar }}</div>
                      </div>
                      <div class="rounded-lg border border-gray-200 bg-white p-4">
                        <div class="text-gray-500 text-xs mb-1">Jenis/Tahun SPP</div>
                        <div class="font-medium text-gray-900">{{ $row->spp_tahun ? 'Tahun '.$row->spp_tahun : ($row->id_spp ?? '-') }}</div>
                      </div>
                      <div class="rounded-lg border border-gray-200 bg-white p-4">
                        <div class="text-gray-500 text-xs mb-1">Entri oleh</div>
                        <div class="font-medium text-gray-900">{{ $row->entri_nama ?? '-' }}</div>
                        <div class="text-gray-500 text-xs">{{ isset($row->entri_level) ? strtoupper($row->entri_level) : '' }}</div>
                      </div>
                      <div class="rounded-lg border border-gray-200 bg-white p-4">
                        <div class="text-gray-500 text-xs mb-1">Diskon</div>
                        <div class="space-y-1">
                          <div class="font-medium text-gray-900">Total: Rp {{ number_format((int)($row->diskon_total_nominal ?? $row->diskon_nominal ?? 0),0,',','.') }}</div>
                          <div class="text-gray-600 text-xs">Prestasi: Rp {{ number_format((int)($row->diskon_prestasi_nominal ?? 0),0,',','.') }}</div>
                          <div class="text-gray-600 text-xs">Sosial: Rp {{ number_format((int)($row->diskon_sosial_nominal ?? 0),0,',','.') }}</div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="py-12 px-6 text-center text-gray-500">
                    <i class="bi bi-inbox text-gray-400" style="font-size: 3rem;"></i>
                    <p class="text-sm font-medium mt-3">Belum ada data history pembayaran</p>
                    <p class="text-xs mt-1">Data pembayaran akan muncul di sini</p>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <!-- Pagination -->
      <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between text-sm text-gray-600">
        <!-- Left: per-page selector -->
        <div class="flex items-center gap-2">
          <span>Menampilkan</span>
          <select class="rounded-md border border-gray-300 text-sm py-1 px-2 focus:border-gray-900 focus:ring-gray-900 bg-white">
            <option selected>5</option>
            <option>10</option>
            <option>25</option>
            <option>50</option>
          </select>
          <span>entri</span>
        </div>

        <!-- Middle: summary text -->
        <div class="hidden sm:block">
          <span>
            Menampilkan {{ $items->firstItem() ?? 0 }} hingga {{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} entri
          </span>
        </div>

        <!-- Right: prev/next minimal -->
        <div class="flex items-center">
          <div class="inline-flex rounded-lg border border-gray-300 bg-white overflow-hidden">
            @if($items->onFirstPage())
              <span class="px-3 py-1.5 text-gray-300 cursor-default select-none">
                <i class="bi bi-chevron-left text-xs"></i>
              </span>
            @else
              <a href="{{ $items->previousPageUrl() }}"
                 class="px-3 py-1.5 text-gray-600 hover:bg-gray-50 flex items-center justify-center">
                <i class="bi bi-chevron-left text-xs"></i>
              </a>
            @endif

            <span class="w-px h-5 bg-gray-200"></span>

            @if($items->hasMorePages())
              <a href="{{ $items->nextPageUrl() }}"
                 class="px-3 py-1.5 text-gray-600 hover:bg-gray-50 flex items-center justify-center">
                <i class="bi bi-chevron-right text-xs"></i>
              </a>
            @else
              <span class="px-3 py-1.5 text-gray-300 cursor-default select-none">
                <i class="bi bi-chevron-right text-xs"></i>
              </span>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  document.addEventListener('click', function(e){
    const btn = e.target.closest('[data-toggle-details]');
    if(!btn) return;
    const sel = btn.getAttribute('data-toggle-details');
    if(!sel) return;
    const row = document.querySelector(sel);
    if(!row) return;
    row.classList.toggle('hidden');
  });
})();
</script>
@endpush
