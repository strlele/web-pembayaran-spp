<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Siswa - Pembayaran SPP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50">

    {{-- Top Navigation --}}
    <nav class="bg-white/95 border-b border-slate-200 sticky top-0 z-10 backdrop-blur">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-emerald-600 rounded flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-sm font-semibold text-slate-900">Dashboard Siswa</h1>
                            <p class="text-xs text-slate-500">Pembayaran SPP</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-slate-900">{{ auth('siswa')->user()->nama ?? 'Siswa' }}</p>
                        <p class="text-xs text-slate-500">{{ auth('siswa')->user()->nisn ?? '-' }}</p>
                    </div>
                    <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                        @php
                            $siswaUser = auth('siswa')->user();
                            $inisialSiswa = $siswaUser ? collect(explode(' ', $siswaUser->nama))->filter()->map(fn($p) => mb_substr($p, 0, 1))->take(2)->implode('') : 'S';
                        @endphp
                        <span class="text-sm font-semibold text-emerald-700">{{ $inisialSiswa }}</span>
                    </div>
                    <form method="POST" action="{{ route('siswa.logout') }}">
                        @csrf
                        <button class="text-sm text-slate-600 hover:text-slate-900 px-3 py-2">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">

        {{-- Page Header --}}
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-900 mb-1">Dashboard</h1>
            <p class="text-sm text-slate-600">Ringkasan pembayaran SPP dan status tagihan Anda.</p>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div
                class="bg-gradient-to-br from-emerald-500 via-emerald-600 to-slate-900 rounded-lg shadow-sm p-6 text-white">
                <div class="text-xs font-medium text-emerald-100 uppercase mb-2">Total Tagihan</div>
                <div class="text-3xl font-bold mb-1">
                    {{ $paidCountThisYear }}/12
                </div>
                <div class="text-sm text-emerald-100">Bulan sudah dibayar</div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6">
                <div class="text-xs font-medium text-slate-500 uppercase mb-2">Total Tagihan (Rupiah)</div>
                <div class="text-2xl font-bold text-slate-900 mb-1">
                    Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                </div>
                <div class="text-xs text-slate-500">Periode tahun ini</div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6">
                <div class="text-xs font-medium text-slate-500 uppercase mb-2">Sudah Dibayar</div>
                <div class="text-2xl font-bold text-emerald-600 mb-1">
                    Rp {{ number_format($totalSudahBayar, 0, ',', '.') }}
                </div>
                @php
                    $persenTerbayar = $totalTagihan > 0 ? round(($totalSudahBayar / $totalTagihan) * 100) : 0;
                @endphp
                <div class="text-xs text-slate-500">{{ $persenTerbayar }}% dari total tagihan</div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6">
                <div class="text-xs font-medium text-slate-500 uppercase mb-2">Sisa Tagihan</div>
                <div class="text-2xl font-bold text-slate-900 mb-1">
                    Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
                </div>
                <div class="text-xs text-slate-500">{{ 12 - $paidCountThisYear }} bulan tersisa</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Status Pembayaran Bulanan --}}
            <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-semibold text-slate-900">Status Pembayaran Bulanan</h2>
                            <p class="text-sm text-slate-500 mt-1">Tahun {{ $currentYear }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 text-xs">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                <span class="text-slate-600">Lunas</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-xs">
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span>
                                <span class="text-slate-600">Belum Bayar</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                        @foreach($allMonths as $bulanNama)
                            @php
                                $paid = in_array($bulanNama, $paidMonthsThisYear, true);
                              @endphp
                            <div class="relative border rounded-lg p-4 transition-all
                              {{ $paid ? 'bg-teal-50 border-teal-200' : 'bg-white border-gray-200' }}">
                                <div class="absolute top-3 right-3">
                                    <div class="w-2.5 h-2.5 rounded-full {{ $paid ? 'bg-teal-500' : 'bg-gray-300' }}"></div>
                                </div>
                                <div class="text-sm font-semibold text-gray-900 mb-1">{{ $bulanNama }}</div>
                                <div class="text-xs {{ $paid ? 'text-teal-700' : 'text-gray-500' }}">
                                    {{ $paid ? 'Lunas' : 'Belum Bayar' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Sidebar Info --}}
            <div class="space-y-6">

                {{-- Bulan Ini --}}
                <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6">
                    <div class="text-xs font-medium text-slate-500 uppercase mb-4">Status Bulan Ini</div>

                    <div
                        class="text-center py-6 mb-6 rounded-lg {{ $bulanIniSudahBayar ? 'bg-emerald-50' : 'bg-slate-50' }}">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-full flex items-center justify-center
                        {{ $bulanIniSudahBayar ? 'bg-emerald-100' : 'bg-slate-200' }}">
                            @if($bulanIniSudahBayar)
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @endif
                        </div>
                        <div
                            class="text-base font-semibold {{ $bulanIniSudahBayar ? 'text-emerald-700' : 'text-slate-900' }} mb-1">
                            {{ $bulanIniSudahBayar ? 'Sudah Dibayar' : 'Belum Dibayar' }}
                        </div>
                        <div class="text-sm text-gray-600">{{ $currentMonthName }} {{ $currentYear }}</div>
                    </div>

                    @if(!$bulanIniSudahBayar)
                        <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                            <div class="flex gap-3">
                                <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <div>
                                    <p class="text-xs font-medium text-amber-900 mb-1">Peringatan</p>
                                    <p class="text-xs text-amber-700 leading-relaxed">
                                        Lakukan pembayaran sebelum tanggal 10 untuk menghindari denda keterlambatan.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Info Kelas --}}
                <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6">
                    <div class="text-xs font-medium text-slate-500 uppercase mb-4">Informasi Siswa</div>

                    <div class="space-y-3">
                        <div>
                            <div class="text-xs text-slate-500 mb-1">Nama Lengkap</div>
                            <div class="text-sm font-medium text-slate-900">{{ auth('siswa')->user()->nama ?? '-' }}
                            </div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 mb-1">NISN</div>
                            <div class="text-sm font-medium text-slate-900">{{ auth('siswa')->user()->nisn ?? '-' }}
                            </div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 mb-1">Kelas</div>
                            <div class="text-sm font-medium text-slate-900">
                                {{ auth('siswa')->user()->kelas->nama_kelas }} -
                                {{ auth('siswa')->user()->kelas->kompetensi->kode_kompetensi }}
                            </div>

                        </div>
                        <div>
                            <div class="text-xs text-slate-500 mb-1">Biaya SPP/Bulan</div>
                            <div class="text-sm font-semibold text-emerald-600">
                                Rp {{ number_format(optional(auth('siswa')->user()->spp)->nominal ?? 0, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</body>

</html>