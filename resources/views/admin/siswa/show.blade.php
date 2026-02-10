@extends('layouts.admin')

@section('title', 'Detail Siswa')

@section('content')
    <div class="bg-gradient-to-br from-slate-50 via-slate-100 to-slate-200 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            {{-- Header Section --}}
            <div class="mb-8">
                <div class="flex flex-col gap-3 mb-4">
                    <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                        <a href="{{ route('admin.siswa.index') }}"
                           class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-white/60 border border-slate-200 text-slate-600 hover:text-slate-900 hover:border-slate-300 shadow-sm transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>Kembali ke daftar siswa</span>
                        </a>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 flex items-center gap-2">
                                <span>Detail Siswa</span>
                                <span class="inline-flex items-center rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                    Profil & SPP
                                </span>
                            </h1>
                            <p class="mt-1 text-sm text-slate-600 max-w-2xl">Informasi lengkap profil dan riwayat pembayaran siswa untuk monitoring administrasi.</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.siswa.edit', $siswa) }}"
                               class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/90 border border-slate-200 rounded-lg text-slate-700 hover:bg-slate-50 hover:border-slate-300 hover:shadow-md transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                <span>Edit Data</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

                {{-- Profile Card --}}
                <div class="lg:col-span-1">
                    <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        {{-- Header dengan Gradient --}}
                        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 px-6 py-8 text-center relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
                            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-12 -mb-12"></div>

                            <div class="relative">
                                <div class="w-24 h-24 mx-auto rounded-full bg-white/20 backdrop-blur-sm border-4 border-white/30 flex items-center justify-center text-white text-3xl font-bold shadow-lg mb-4">
                                    @php
                                        $inisial = collect(explode(' ', $siswa->nama))
                                            ->filter()
                                            ->map(fn($part) => mb_substr($part, 0, 1))
                                            ->take(2)
                                            ->implode('');
                                    @endphp
                                    {{ $inisial ?: '??' }}
                                </div>
                                <h2 class="text-xl font-bold text-white mb-1">{{ $siswa->nama }}</h2>
                                <p class="text-emerald-100 text-sm">{{ $siswa->kelas->nama_kelas ?? 'Tidak ada kelas' }}</p>
                            </div>
                        </div>

                        {{-- Info Section --}}
                        <div class="p-6 space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0 shadow-xs">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-medium text-slate-500 mb-0.5">NISN</p>
                                    <p class="text-sm font-semibold text-slate-900">{{ $siswa->nisn }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-lg bg-purple-50 flex items-center justify-center flex-shrink-0 shadow-xs">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-medium text-slate-500 mb-0.5">Kelas</p>
                                    <p class="text-sm font-semibold text-slate-900">{{ $siswa->kelas->nama_kelas ?? '-' }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center flex-shrink-0 shadow-xs">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 7l-9-5 4.5-2.5M12 21l9-5-4.5-2.5" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-medium text-slate-500 mb-0.5">Jurusan</p>
                                    <p class="text-sm font-semibold text-slate-900">
                                        {{ $siswa->kelas->kompetensi->kode_kompetensi ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center flex-shrink-0 shadow-xs">
                                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-medium text-slate-500 mb-0.5">Total Biaya SPP</p>
                                    <p class="text-sm font-semibold text-slate-900">Rp {{ number_format($siswa->kelas->biaya_spp ?? 0, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            @if($siswa->diskon_id)
                            <div class="mt-5 pt-5 border-t border-slate-100">
                                <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-4 border border-green-200 shadow-xs">
                                    <div class="flex items-center gap-2 mb-2">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span class="text-sm font-semibold text-green-900">Diskon Aktif</span>
                                    </div>
                                    <p class="text-xs text-green-700 mb-1">{{ $siswa->diskon->nama }}</p>
                                    <p class="text-lg font-bold text-green-600">{{ $siswa->diskon->persentase }}% OFF</p>
                                </div>
                            </div>
                            @else
                            <div class="mt-5 pt-5 border-t border-slate-100">
                                <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 text-center">
                                    <svg class="w-8 h-8 text-slate-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                    </svg>
                                    <p class="text-sm font-medium text-slate-600">Tidak ada diskon</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Main Content --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Status Pembayaran SPP per Bulan (mirip desain referensi) --}}
                    @php
                        $monthsInSelectedYear = isset($paidMonthsByYear) ? $paidMonthsByYear->get($selectedYear, collect()) : collect();
                        $paidMonthNames = $monthsInSelectedYear->pluck('bulan_dibayar')->all();
                        $allMonths = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                    @endphp
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-gradient-to-r from-slate-50 to-white">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                                    <span class="inline-flex w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span>Status Pembayaran SPP</span>
                                </h3>
                                <p class="text-xs text-slate-600 mt-0.5">Monitoring pembayaran per bulan untuk tahun yang dipilih.</p>
                            </div>
                            <form method="GET" action="{{ route('admin.siswa.show', $siswa) }}" class="flex items-center gap-2">
                                <label class="text-xs font-medium text-slate-600" for="year-select">Tahun</label>
                                <select id="year-select" name="year" class="text-xs rounded-full border border-slate-300 bg-white px-3 py-1.5 text-slate-700 focus:outline-none focus:ring-1 focus:ring-emerald-500" onchange="this.form.submit()">
                                    @if(isset($availableYears) && $availableYears->count())
                                        @foreach($availableYears as $year)
                                            <option value="{{ $year }}" {{ (string)$year === (string)$selectedYear ? 'selected' : '' }}>{{ $year }}</option>
                                        @endforeach
                                    @else
                                        <option value="{{ $selectedYear }}" selected>{{ $selectedYear }}</option>
                                    @endif
                                </select>
                            </form>
                        </div>
                        <div class="px-6 py-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            @foreach($allMonths as $bulan)
                                @php
                                    $isPaid = in_array($bulan, $paidMonthNames, true);
                                @endphp
                                <div class="relative rounded-2xl border text-xs sm:text-sm p-3 sm:p-4 flex flex-col gap-1
                                            {{ $isPaid
                                                ? 'border-emerald-200 bg-emerald-50/80 shadow-sm'
                                                : 'border-slate-200 bg-slate-50' }}">
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-slate-900">{{ $bulan }}</p>
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-[11px]
                                                     {{ $isPaid ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600' }}">
                                            @if($isPaid)
                                                ✓
                                            @else
                                                ·
                                            @endif
                                        </span>
                                    </div>
                                    <p class="text-[11px] sm:text-xs font-medium {{ $isPaid ? 'text-emerald-700' : 'text-slate-500' }}">
                                        {{ $isPaid ? 'Lunas' : 'Belum Bayar' }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Riwayat Pembayaran --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-900">Riwayat Pembayaran</h3>
                                    <p class="text-sm text-slate-600 mt-0.5">Daftar transaksi pembayaran SPP untuk tahun {{ $selectedYear }}.</p>
                                </div>
                                <a href="{{ route('admin.pembayaran.index', ['siswa_id' => $siswa->nisn]) }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors shadow-sm text-xs sm:text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                    Kelola Pembayaran
                                </a>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            @if($recentPembayaran && $recentPembayaran->count())
                                <table class="w-full">
                                    <thead>
                                        <tr class="bg-slate-50 border-b border-slate-200">
                                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">Bulan Dibayar</th>
                                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">Tahun Dibayar</th>
                                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">Tanggal Bayar</th>
                                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">Jumlah Bayar</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach($recentPembayaran as $pembayaran)
                                            <tr class="hover:bg-slate-50 transition-colors">
                                                <td class="px-6 py-3 text-sm font-medium text-slate-900">{{ $pembayaran->bulan_dibayar }}</td>
                                                <td class="px-6 py-3 text-sm text-slate-700">{{ $pembayaran->tahun_dibayar }}</td>
                                                <td class="px-6 py-3 text-sm text-slate-700">
                                                    {{ optional($pembayaran->tgl_bayar)->format('d M Y') }}
                                                </td>
                                                <td class="px-6 py-3 text-sm font-semibold text-emerald-600">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="px-6 py-16 text-center">
                                    <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-slate-100 flex items-center justify-center">
                                        <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-slate-900 mb-2">Belum Ada Riwayat Pembayaran</h3>
                                    <p class="text-slate-600 mb-6 max-w-sm mx-auto">Siswa ini belum memiliki transaksi pembayaran yang tercatat.</p>
                                    <a href="{{ route('admin.pembayaran.index', ['siswa_id' => $siswa->nisn]) }}"
                                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        Buat Pembayaran Pertama
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
