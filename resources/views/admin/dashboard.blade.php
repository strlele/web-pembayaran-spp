@extends('layouts.admin')

@section('title', 'SPP')

@section('content')

    @push('styles')
        <style>
            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes growBar {
                from {
                    transform: scaleY(0);
                }

                to {
                    transform: scaleY(1);
                }
            }

            .animate-slide-up {
                animation: slideUp 0.4s ease forwards;
            }

            .animate-grow-bar {
                animation: growBar 0.6s ease-out forwards;
                transform-origin: bottom;
            }

            .delay-50 {
                animation-delay: 0.05s;
            }

            .delay-100 {
                animation-delay: 0.1s;
            }

            .delay-150 {
                animation-delay: 0.15s;
            }

            .delay-200 {
                animation-delay: 0.2s;
            }

            .chart-bar-striped {
                background: repeating-linear-gradient(45deg,
                        #10B981,
                        #10B981 10px,
                        #047857 10px,
                        #047857 20px);
            }
        </style>
    @endpush

    <!-- Background Gradients -->
    <div class="fixed inset-0 pointer-events-none -z-10">
        <div class="absolute top-[80%] left-[20%] w-[500px] h-[500px] bg-emerald-500/4 rounded-full blur-3xl"></div>
        <div class="absolute top-[20%] left-[80%] w-[500px] h-[500px] bg-slate-900/3 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-[1480px] mx-auto relative">

        <div class="mb-6">
            <h1 class="text-3xl md:text-4xl font-bold text-[#0F172A] tracking-tight">Dashboard</h1>
            <p class="text-gray-500 text-sm mt-1">Ringkasan data siswa dan pembayaran SPP.</p>
        </div>

        <!-- <div class="grid grid-cols-1 lg:grid-cols-[2fr_1.1fr] gap-5 mb-8">

            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#047857] via-[#10B981] to-[#0F172A] text-white p-7 md:p-8">
                <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-emerald-300/10 blur-3xl"></div>
                <div class="absolute -left-8 bottom-0 w-40 h-40 rounded-full bg-emerald-900/20 blur-3xl"></div>

                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="flex items-center gap-2 text-xs uppercase tracking-[0.16em] mb-3">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500/30">
                                <i class="bi bi-mortarboard-fill text-sm"></i>
                            </span>
                            <span class="opacity-80">Selamat Datang Kembali!</span>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-semibold mb-2">Administrator</h2>
                        <p class="text-sm md:text-[0.9rem] text-emerald-50/90 max-w-xl leading-relaxed">
                            Kelola data siswa, kelas, petugas, dan pembayaran SPP dengan mudah melalui dashboard admin.
                            Semua informasi utama tersedia untuk memudahkan pekerjaan Anda.
                        </p>
                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="#" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-white/90 text-[#0F172A] text-sm font-semibold shadow-sm hover:bg-white hover:-translate-y-0.5 transition">
                                <i class="bi bi-speedometer2"></i>
                                Panel Admin
                            </a>
                            <a href="#" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-emerald-200/80 text-sm font-semibold text-white/90 hover:bg-emerald-900/20 hover:border-emerald-100 transition">
                                <i class="bi bi-cash-coin"></i>
                                Kelola Pembayaran SPP
                            </a>
                        </div>
                    </div>

                    <div class="shrink-0 flex flex-col items-start md:items-end gap-3">
                        <div class="px-3 py-1.5 rounded-full bg-emerald-900/40 text-[0.7rem] uppercase tracking-[0.18em] font-semibold">
                            Status Bulan Ini
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-emerald-50/70 mb-1">Total Pembayaran Bulan Ini</div>
                            <div class="text-2xl md:text-3xl font-bold leading-tight">Rp {{ number_format($totalUangBulanIni, 0, ',', '.') }}</div>
                            <div class="text-xs text-emerald-50/70 mt-1">{{ $totalTransaksiBulanIni }} transaksi
                                @if($persentaseUangMasukBulanIni !== null)
                                    • {{ $persentaseUangMasukBulanIni }}% dari total tagihan
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white/90 border border-gray-200 rounded-2xl p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-base font-semibold text-[#0F172A]">Quick Access</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Akses cepat ke menu penting.</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <a href="#" class="group rounded-xl bg-emerald-50 hover:bg-emerald-100/70 border border-emerald-100 px-4 py-4 flex flex-col gap-2 transition cursor-pointer">
                        <div class="w-9 h-9 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="text-[0.78rem] font-semibold text-[#0F172A]">Data Siswa</div>
                        <span class="text-[0.7rem] text-emerald-700/80">Kelola data siswa</span>
                    </a>

                    <a href="#" class="group rounded-xl bg-emerald-50/60 hover:bg-emerald-100/80 border border-emerald-100 px-4 py-4 flex flex-col gap-2 transition cursor-pointer">
                        <div class="w-9 h-9 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <div class="text-[0.78rem] font-semibold text-[#0F172A]">Petugas</div>
                        <span class="text-[0.7rem] text-emerald-700/80">Kelola akun petugas</span>
                    </a>

                    <a href="#" class="group rounded-xl bg-emerald-50/70 hover:bg-emerald-100 border border-emerald-100 px-4 py-4 flex flex-col gap-2 transition cursor-pointer">
                        <div class="w-9 h-9 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
                            <i class="bi bi-columns-gap"></i>
                        </div>
                        <div class="text-[0.78rem] font-semibold text-[#0F172A]">Kelas</div>
                        <span class="text-[0.7rem] text-emerald-700/80">Data kelas & jurusan</span>
                    </a>

                    <a href="#" class="group rounded-xl bg-emerald-50/60 hover:bg-emerald-100/80 border border-emerald-100 px-4 py-4 flex flex-col gap-2 transition cursor-pointer">
                        <div class="w-9 h-9 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <div class="text-[0.78rem] font-semibold text-[#0F172A]">Pembayaran</div>
                        <span class="text-[0.7rem] text-emerald-700/80">Entri & riwayat SPP</span>
                    </a>
                </div>
            </div>
        </div> -->

        <!-- Stats SPP (layout 4 grid lama) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <!-- Kartu utama: Total Siswa -->
            <div
                class="bg-gradient-to-br from-[#10B981] via-[#047857] to-[#0F172A] text-white rounded-2xl p-7 flex flex-col justify-between cursor-pointer transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl animate-slide-up delay-50">
                <div class="text-[0.7rem] uppercase tracking-[0.18em] opacity-80 mb-3">Total Siswa</div>
                <div class="text-4xl md:text-5xl font-bold leading-none mb-2">{{ $totalSiswa }}</div>
                <div class="flex items-center text-xs font-medium opacity-90">
                    Seluruh siswa terdaftar dalam sistem
                </div>
            </div>

            <!-- Total Pembayaran Bulan Ini -->
            <div
                class="bg-white border border-gray-200 rounded-2xl p-7 relative overflow-hidden cursor-pointer transition-all duration-300 hover:border-[#10B981] hover:-translate-y-0.5 hover:shadow-lg animate-slide-up delay-100">
                <div class="text-[0.7rem] uppercase tracking-[0.18em] opacity-70 mb-3 text-gray-600">Total Pembayaran Bulan Ini
                </div>
                <div class="text-2xl md:text-3xl font-bold leading-none mb-1 text-[#0F172A]">Rp
                    {{ number_format($totalUangBulanIni, 0, ',', '.') }}</div>
                <div class="flex items-center text-[0.75rem] font-medium opacity-80 text-gray-600">
                    Jumlah pembayaran SPP yang sudah masuk bulan ini
                </div>
            </div>

            <!-- Sudah Bayar -->
            <div
                class="bg-white border border-gray-200 rounded-2xl p-7 flex flex-col justify-between cursor-pointer transition-all duration-300 hover:border-[#10B981] hover:-translate-y-0.5 hover:shadow-lg animate-slide-up delay-150">
                <div class="text-[0.7rem] uppercase tracking-[0.18em] opacity-70 mb-3 text-gray-600">Sudah Bayar</div>
                <div class="text-2xl md:text-3xl font-bold leading-none mb-1 text-[#0F172A]">{{ $totalSiswaSudahBayar }}
                    Siswa</div>
                <div class="flex items-center text-[0.75rem] font-medium opacity-80 text-gray-600">
                    {{ $persentaseSiswaSudahBayar }}% dari total siswa telah melakukan pembayaran
                </div>
            </div>

            <!-- Belum Bayar -->
            <div
                class="bg-white border border-gray-200 rounded-2xl p-7 flex flex-col justify-between cursor-pointer transition-all duration-300 hover:border-red-400/70 hover:-translate-y-0.5 hover:shadow-lg animate-slide-up delay-200">
                <div class="text-[0.7rem] uppercase tracking-[0.18em] opacity-70 mb-3 text-gray-600">Belum Bayar</div>
                <div class="text-2xl md:text-3xl font-bold leading-none mb-1 text-[#0F172A]">{{ $totalSiswaBelumBayar }}
                    Siswa</div>
                <div class="flex items-center gap-1.5 text-[0.75rem] font-medium opacity-80 text-gray-600">
                    {{ $persentaseSiswaBelumBayar }}% siswa masih memiliki tunggakan SPP
                </div>
            </div>
        </div>

        <!-- Progress & Ringkasan Bulan Ini -->
        <div class="grid grid-cols-1 lg:grid-cols-[1.8fr_1.2fr] gap-5 mb-8">
            <div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <h3 class="text-base font-semibold text-[#0F172A]">Grafik Pembayaran Tahunan</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Total nominal pembayaran SPP per bulan.</p>
                    </div>
                    <div class="hidden md:flex items-center gap-3 text-[0.7rem] text-gray-500">
                        <div class="flex items-center gap-1.5">
                            <span
                                class="inline-block w-3 h-3 rounded-full bg-gradient-to-t from-[#047857] to-[#10B981]"></span>
                            <span>Total Pembayaran</span>
                        </div>
                    </div>
                </div>

                <div class="h-[220px]">
                    <canvas id="yearlyChart" class="w-full h-full"></canvas>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col justify-between">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-base font-semibold text-[#0F172A]">Distribusi Siswa Bulan Ini</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Perbandingan siswa yang sudah bayar dan belum
                            bayar<br>{{ now()->translatedFormat('F Y') }}</p>
                    </div>
                    <div class="text-right text-xs text-gray-500">
                        <div>Total Siswa</div>
                        <div class="text-sm font-semibold text-[#0F172A]">{{ $totalSiswa }}</div>
                    </div>
                </div>

                <div class="flex flex-col items-center gap-4 mb-4">
                    <div class="relative flex items-center justify-center w-40 h-40 sm:w-44 sm:h-44">
                        <canvas id="monthlyPie" class="w-full h-full"></canvas>
                    </div>

                    <div class="w-full space-y-2 text-xs">
                        <div class="flex items-center justify-center gap-3">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                <span class="text-gray-600">Siswa Sudah Bayar</span>
                            </div>
                            <span class="font-semibold text-emerald-600">{{ $totalSiswaSudahBayar }} siswa
                                ({{ $persentaseSiswaSudahBayar }}%)</span>
                        </div>

                        <div class="flex items-center justify-center gap-3">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-2.5 h-2.5 rounded-full bg-red-500"></span>
                                <span class="text-gray-600">Siswa Belum Bayar</span>
                            </div>
                            <span class="font-semibold text-red-500">{{ $totalSiswaBelumBayar }} siswa
                                ({{ $persentaseSiswaBelumBayar }}%)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Pembayaran Terbaru -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-semibold text-[#0F172A]">Pembayaran Terbaru</h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $latestPembayaran->count() }} transaksi berhasil diselesaikan
                        terbaru.</p>
                </div>
                <a href="#"
                    class="text-[0.8rem] font-semibold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                    Lihat semua pembayaran
                    <i class="bi bi-arrow-right-short text-lg"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr
                            class="text-left text-[0.72rem] uppercase tracking-[0.16em] text-gray-500 border-b border-gray-100">
                            <th class="py-3 pr-4">Nama Siswa</th>
                            <th class="py-3 px-4">Kelas</th>
                            <th class="py-3 px-4">Bulan</th>
                            <th class="py-3 px-4">Jumlah</th>
                            <th class="py-3 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($latestPembayaran as $payment)
                            <tr class="hover:bg-gray-50/60">
                                <td class="py-3 pr-4">
                                    <div class="flex items-center gap-3">
                                        @php
                                            $namaSiswa = optional($payment->siswa)->nama ?? '-';
                                            $inisial = collect(explode(' ', $namaSiswa))->filter()->map(fn($part) => mb_substr($part, 0, 1))->take(2)->implode('');
                                        @endphp
                                        <div
                                            class="w-9 h-9 rounded-full bg-emerald-500/10 text-emerald-700 flex items-center justify-center text-xs font-semibold">
                                            {{ $inisial ?: '??' }}
                                        </div>
                                        <div>
                                            <div class="text-[0.9rem] font-medium text-[#0F172A]">{{ $namaSiswa }}</div>
                                            <div class="text-[0.7rem] text-gray-500">NISN:
                                                {{ optional($payment->siswa)->nisn ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-[0.85rem] text-gray-600">
                                    @php
                                        $kelas = optional($payment->siswa)->kelas;
                                    @endphp
                                    @if($kelas)
                                        {{ $kelas->nama_kelas }}
                                        @if(optional($kelas->kompetensi)->kode_kompetensi)
                                            - {{ $kelas->kompetensi->kode_kompetensi }}
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-[0.85rem] text-gray-600">
                                    {{ $payment->bulan_dibayar }} {{ $payment->tahun_dibayar }}
                                </td>
                                <td class="py-3 px-4 text-[0.85rem] text-gray-900 font-semibold">Rp
                                    {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</td>
                                <td class="py-3 px-4">
                                    <span
                                        class="inline-flex items-center justify-center px-3 py-1 rounded-full text-[0.7rem] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">Lunas</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-sm text-gray-500">Belum ada pembayaran terbaru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const script = document.createElement('script');
                script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
                script.onload = function () {
                    // Global Defaults
                    Chart.defaults.font.family = "'Inter', 'sans-serif'";
                    Chart.defaults.color = '#64748B';
                    Chart.defaults.scale.grid.color = '#e2e8f0';
                    Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(15, 23, 42, 0.9)';
                    Chart.defaults.plugins.tooltip.padding = 12;
                    Chart.defaults.plugins.tooltip.cornerRadius = 8;

                    const ctxBar = document.getElementById('yearlyChart');
                    const ctxPie = document.getElementById('monthlyPie');

                    // Setup Gradient
                    function createGradient(ctx, colorStart, colorEnd) {
                        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                        gradient.addColorStop(0, colorStart);
                        gradient.addColorStop(1, colorEnd);
                        return gradient;
                    }

                    if (ctxBar) {
                        const labels = @json($chartLabels ?? []);
                        const dataUang = @json($chartUang ?? []);
                        const barCtx = ctxBar.getContext('2d');

                        // Varied Green Shades
                        const greenPalette = [
                            '#10B981', '#059669', '#34D399', '#047857', '#6EE7B7',
                            '#065F46', '#A7F3D0', '#064E3B', '#2DD4BF', '#14B8A6',
                            '#0F766E', '#99F6E4'
                        ];
                        // Ensure we have enough colors or cycle them
                        const bgColors = labels.map((_, i) => greenPalette[i % greenPalette.length]);

                        new Chart(ctxBar, {
                            type: 'bar',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Total Pembayaran',
                                    data: dataUang,
                                    backgroundColor: bgColors,
                                    borderRadius: 6,
                                    borderSkipped: false,
                                    barThickness: 24,
                                    hoverBackgroundColor: '#059669',
                                }],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                animation: { duration: 1000, easing: 'easeOutQuart' },
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        displayColors: false,
                                        titleFont: { size: 13, weight: '600' },
                                        bodyFont: { size: 13 },
                                        callbacks: {
                                            label: function (context) {
                                                const value = context.parsed.y || 0;
                                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        grid: { display: false },
                                        ticks: { font: { size: 11 }, color: '#94a3b8' }
                                    },
                                    y: {
                                        border: { display: false },
                                        grid: { color: '#f1f5f9', borderDash: [5, 5] },
                                        ticks: {
                                            callback: function (value) {
                                                if (value >= 1000000) return (value / 1000000) + 'jt';
                                                if (value >= 1000) return (value / 1000) + 'rb';
                                                return value;
                                            },
                                            color: '#94a3b8',
                                            font: { size: 11 },
                                            padding: 10
                                        }
                                    }
                                }
                            }
                        });
                    }

                    if (ctxPie) {
                        const sudahBayar = {{ $totalSiswaSudahBayar }};
                        const belumBayar = {{ $totalSiswaBelumBayar }};

                        const centerTextPlugin = {
                            id: 'centerText',
                            beforeDraw: function (chart) {
                                if (chart.config.type !== 'doughnut') return;
                                var width = chart.width, height = chart.height, ctx = chart.ctx;
                                ctx.restore();
                                var fontSize = (height / 114).toFixed(2);
                                ctx.font = "bold " + fontSize + "em sans-serif";
                                ctx.textBaseline = "middle";
                                ctx.fillStyle = "#0F172A";

                                var text = "{{ round($persentaseSiswaSudahBayar) }}%",
                                    textX = Math.round((width - ctx.measureText(text).width) / 2),
                                    textY = height / 2;
                                ctx.fillText(text, textX, textY);

                                ctx.font = "normal " + (fontSize * 0.4).toFixed(2) + "em sans-serif";
                                ctx.fillStyle = "#64748B";
                                var subtext = "Lunas",
                                    subtextX = Math.round((width - ctx.measureText(subtext).width) / 2),
                                    subtextY = height / 2 + 15;
                                ctx.fillText(subtext, subtextX, subtextY);
                                ctx.save();
                            }
                        };

                        new Chart(ctxPie, {
                            type: 'doughnut',
                            data: {
                                labels: ['Sudah Bayar', 'Belum Bayar'],
                                datasets: [{
                                    data: [sudahBayar, belumBayar],
                                    backgroundColor: ['#10B981', '#F43F5E'],
                                    borderWidth: 0,
                                    hoverOffset: 4,
                                    borderRadius: 20,
                                    spacing: 5,
                                }],
                            },
                            plugins: [centerTextPlugin],
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                cutout: '75%',
                                layout: {
                                    padding: 10
                                },
                                animation: { animateScale: true, animateRotate: true, duration: 1200, easing: 'easeOutQuart' },
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        enabled: true,
                                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                                        titleColor: '#fff',
                                        bodyColor: '#fff',
                                        padding: 12,
                                        cornerRadius: 8,
                                        displayColors: true,
                                        callbacks: {
                                            label: function (context) {
                                                return ' ' + context.label + ': ' + context.parsed + ' Siswa';
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    }
                };
                document.head.appendChild(script);
            });
        </script>
    @endpush

@endsection
