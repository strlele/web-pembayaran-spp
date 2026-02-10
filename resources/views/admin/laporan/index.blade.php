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
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="tgl_awal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Awal</label>
                            <input type="date" name="tgl_awal" id="tgl_awal" value="{{ request('tgl_awal', date('Y-m-01')) }}"
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                        </div>
                        <div>
                            <label for="tgl_akhir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                            <input type="date" name="tgl_akhir" id="tgl_akhir" value="{{ request('tgl_akhir', date('Y-m-d')) }}"
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                        </div>
                        <div>
                            <label for="id_kelas" class="block text-sm font-medium text-gray-700 mb-1">Kelas (Opsional)</label>
                            <select name="id_kelas" id="id_kelas"
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                                <option value="">Semua Kelas</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id_kelas }}" {{ request('id_kelas') == $k->id_kelas ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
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

            <!-- Preview / Information -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="bi bi-info-circle text-blue-500"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-blue-700">
                            Silakan pilih rentang tanggal dan filter lainnya, lalu klik tombol export sesuai format yang
                            diinginkan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection