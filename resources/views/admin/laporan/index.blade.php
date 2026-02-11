@extends('layouts.admin')

@section('title', 'Laporan Pembayaran')

@section('content')
    <div class="bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-6 py-4 lg:py-8 space-y-6">
            <!-- Header -->
            <div class="flex justify-between items-center pb-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Laporan Pembayaran</h1>
                    <nav class="flex mt-2 text-sm text-gray-500">
                        <span>Laporan</span>
                        <span class="mx-2">/</span>
                        <span class="text-gray-900 font-medium">Pembayaran</span>
                    </nav>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <form action="" method="GET" id="reportForm" class="space-y-6">
                    @php($bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'])
                    @php($periode = request('periode','rentang'))

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div>
                            <label for="periode" class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
                            <select name="periode" id="periode" class="w-full rounded-lg border-gray-300 focus:border-emerald-600 focus:ring-emerald-600 shadow-sm">
                                <option value="semua" {{ $periode==='semua' ? 'selected' : '' }}>Semua</option>
                                <option value="rentang" {{ $periode==='rentang' ? 'selected' : '' }}>Rentang Tanggal</option>
                                <option value="bulan" {{ $periode==='bulan' ? 'selected' : '' }}>Per Bulan</option>
                                <option value="tahun" {{ $periode==='tahun' ? 'selected' : '' }}>Per Tahun</option>
                            </select>
                        </div>

                        <div data-periode="rentang">
                            <label for="tgl_awal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Awal</label>
                            <input type="date" name="tgl_awal" id="tgl_awal" value="{{ request('tgl_awal', date('Y-m-01')) }}"
                                class="w-full rounded-lg border-gray-300 focus:border-emerald-600 focus:ring-emerald-600 shadow-sm">
                        </div>
                        <div data-periode="rentang">
                            <label for="tgl_akhir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                            <input type="date" name="tgl_akhir" id="tgl_akhir" value="{{ request('tgl_akhir', date('Y-m-d')) }}"
                                class="w-full rounded-lg border-gray-300 focus:border-emerald-600 focus:ring-emerald-600 shadow-sm">
                        </div>

                        <div data-periode="bulan" class="hidden">
                            <label for="bulan" class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
                            <select name="bulan" id="bulan" class="w-full rounded-lg border-gray-300 focus:border-emerald-600 focus:ring-emerald-600 shadow-sm">
                                <option value="">Semua</option>
                                @foreach($bulanList as $b)
                                    <option value="{{ $b }}" {{ request('bulan')===$b ? 'selected' : '' }}>{{ $b }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div data-periode="bulan,tahun" class="hidden">
                            <label for="tahun" class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                            <input type="text" name="tahun" id="tahun" value="{{ request('tahun', now()->year) }}" placeholder="cth: 2026"
                                class="w-full rounded-lg border-gray-300 focus:border-emerald-600 focus:ring-emerald-600 shadow-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="tingkat" class="block text-sm font-medium text-gray-700 mb-1">Tingkat</label>
                            <select name="tingkat" id="tingkat" class="w-full rounded-lg border-gray-300 focus:border-emerald-600 focus:ring-emerald-600 shadow-sm">
                                <option value="">Semua Tingkat</option>
                                @foreach(($tingkatList ?? ['X','XI','XII']) as $t)
                                    <option value="{{ $t }}" {{ request('tingkat') == $t ? 'selected' : '' }}>
                                        {{ $t }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="kode_kompetensi" class="block text-sm font-medium text-gray-700 mb-1">Kode Jurusan</label>
                            <select name="kode_kompetensi" id="kode_kompetensi" class="w-full rounded-lg border-gray-300 focus:border-emerald-600 focus:ring-emerald-600 shadow-sm">
                                <option value="">Semua</option>
                                @foreach($kompetensi as $kk)
                                    <option value="{{ $kk->kode_kompetensi }}" {{ request('kode_kompetensi') == $kk->kode_kompetensi ? 'selected' : '' }}>
                                        {{ $kk->kode_kompetensi }} - {{ $kk->nama_kompetensi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end gap-3">
                            <button type="submit"
                                class="w-full inline-flex justify-center items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-emerald-500 via-emerald-600 to-emerald-700 hover:from-emerald-600 hover:via-emerald-700 hover:to-emerald-800 text-white font-medium rounded-lg transition-colors shadow-sm">
                                <i class="bi bi-funnel"></i>
                                Terapkan Filter
                            </button>
                            <a href="{{ route('admin.laporan.index') }}" class="inline-flex justify-center items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-medium rounded-lg transition-colors shadow-sm">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Reset
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-100">
                        <button type="submit" formaction="{{ route('admin.laporan.excel') }}"
                            class="inline-flex justify-center items-center gap-2 px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors shadow-sm">
                            <i class="bi bi-file-earmark-excel"></i>
                            Export Excel
                        </button>
                        <button type="submit" formaction="{{ route('admin.laporan.pdf') }}"
                            class="inline-flex justify-center items-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors shadow-sm">
                            <i class="bi bi-file-earmark-pdf"></i>
                            Export PDF
                        </button>
                    </div>
                </form>
            </div>

            @if($summary)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <div class="text-[0.7rem] uppercase tracking-[0.18em] text-gray-600 mb-2">Total Transaksi</div>
                        <div class="text-3xl font-bold text-[#0F172A] leading-none">{{ number_format($summary['total_transaksi'] ?? 0) }}</div>
                        <div class="text-[0.78rem] text-gray-600 mt-1">Jumlah transaksi yang sesuai filter.</div>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <div class="text-[0.7rem] uppercase tracking-[0.18em] text-gray-600 mb-2">Total Nominal</div>
                        <div class="text-2xl md:text-3xl font-bold text-[#0F172A] leading-none">Rp {{ number_format((int)($summary['total_nominal'] ?? 0),0,',','.') }}</div>
                        <div class="text-[0.78rem] text-gray-600 mt-1">Total uang masuk pada data laporan.</div>
                    </div>
                </div>
            @endif

            @if(!empty($rekap))
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h3 class="text-sm font-semibold text-[#0F172A]">Rekap per Tingkat</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Subtotal transaksi & nominal per tingkat.</p>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-[0.72rem] uppercase tracking-[0.16em] text-gray-500 border-b border-gray-100">
                                        <th class="py-3 pr-4">Tingkat</th>
                                        <th class="py-3 px-4">Transaksi</th>
                                        <th class="py-3 pl-4 text-right">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse(($rekap['kelas'] ?? []) as $r)
                                        <tr class="hover:bg-gray-50/60">
                                            <td class="py-3 pr-4 text-gray-700">{{ $r['label'] ?? '-' }}</td>
                                            <td class="py-3 px-4 text-gray-700">{{ number_format((int)($r['total_transaksi'] ?? 0)) }}</td>
                                            <td class="py-3 pl-4 text-right font-semibold text-gray-900">Rp {{ number_format((int)($r['total_nominal'] ?? 0),0,',','.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-6 text-center text-gray-500">Tidak ada data.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h3 class="text-sm font-semibold text-[#0F172A]">Rekap per Jurusan</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Subtotal transaksi & nominal per kode jurusan.</p>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="text-left text-[0.72rem] uppercase tracking-[0.16em] text-gray-500 border-b border-gray-100">
                                        <th class="py-3 pr-4">Jurusan</th>
                                        <th class="py-3 px-4">Transaksi</th>
                                        <th class="py-3 pl-4 text-right">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse(($rekap['kompetensi'] ?? []) as $r)
                                        <tr class="hover:bg-gray-50/60">
                                            <td class="py-3 pr-4 text-gray-700">{{ $r['label'] ?? '-' }}</td>
                                            <td class="py-3 px-4 text-gray-700">{{ number_format((int)($r['total_transaksi'] ?? 0)) }}</td>
                                            <td class="py-3 pl-4 text-right font-semibold text-gray-900">Rp {{ number_format((int)($r['total_nominal'] ?? 0),0,',','.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-6 text-center text-gray-500">Tidak ada data.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            @if($items)
                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-base font-semibold text-[#0F172A]">Preview Laporan</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Menampilkan {{ $items->count() }} dari {{ $items->total() }} transaksi.</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-[0.72rem] uppercase tracking-[0.16em] text-gray-500 border-b border-gray-100">
                                    <th class="py-3 pr-4">Tanggal</th>
                                    <th class="py-3 px-4">Petugas</th>
                                    <th class="py-3 px-4">Siswa</th>
                                    <th class="py-3 px-4">Tingkat</th>
                                    <th class="py-3 px-4">Bulan</th>
                                    <th class="py-3 px-4">Tahun</th>
                                    <th class="py-3 pl-4 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($items as $row)
                                    @php($kelasNama = (string) ($row->siswa?->kelas?->nama_kelas ?? ''))
                                    @php($upperKelas = strtoupper($kelasNama))
                                    @php($tingkat = str_starts_with($upperKelas, 'XII') ? 'XII' : (str_starts_with($upperKelas, 'XI') ? 'XI' : (str_starts_with($upperKelas, 'X') ? 'X' : '-')))
                                    <tr class="hover:bg-gray-50/60">
                                        <td class="py-3 pr-4 whitespace-nowrap">{{ optional($row->tgl_bayar)->format('d-m-Y') }}</td>
                                        <td class="py-3 px-4">{{ $row->petugas?->nama_petugas ?? '-' }}</td>
                                        <td class="py-3 px-4">
                                            <div class="font-medium text-gray-900">{{ $row->siswa?->nama ?? '-' }}</div>
                                            <div class="text-[0.7rem] text-gray-500">{{ $row->nisn }}</div>
                                        </td>
                                        <td class="py-3 px-4 text-gray-700">{{ $tingkat }}</td>
                                        <td class="py-3 px-4 text-gray-700">{{ $row->bulan_dibayar }}</td>
                                        <td class="py-3 px-4 text-gray-700">{{ $row->tahun_dibayar }}</td>
                                        <td class="py-3 pl-4 text-right font-semibold text-gray-900">Rp {{ number_format($row->jumlah_bayar,0,',','.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-8 text-center text-gray-500">Tidak ada data pada filter ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $items->links() }}
                    </div>
                </div>
            @else
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg">
                    <div class="flex">
                        <div class="shrink-0">
                            <i class="bi bi-info-circle text-blue-500"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                Atur filter periode, kelas, atau kode jurusan, lalu klik <strong>Terapkan Filter</strong>.
                                Setelah itu kamu bisa export ke Excel/PDF.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

@endsection

@push('scripts')
<script>
  (function(){
    const periode = document.getElementById('periode');
    if (!periode) return;
    function apply(){
      const val = String(periode.value || 'rentang');
      document.querySelectorAll('[data-periode]').forEach(el => {
        const allowed = String(el.getAttribute('data-periode') || '').split(',').map(s=>s.trim()).filter(Boolean);
        el.classList.toggle('hidden', allowed.indexOf(val) === -1);
      });
    }
    periode.addEventListener('change', apply);
    apply();
  })();
</script>
@endpush