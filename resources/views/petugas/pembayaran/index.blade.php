@extends('layouts.petugas')

@section('title', 'Petugas | Entri Pembayaran')

@section('content')
<div class="bg-gray-100 min-h-screen">
  <div class="max-w-5xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-2">
      <h1 class="text-3xl font-bold text-gray-900">Entri Pembayaran</h1>
      <a href="{{ route('petugas.pembayaran.history') }}"
        class="inline-flex items-center gap-2 rounded-lg border border-emerald-300 text-emerald-700 px-4 py-2.5 text-sm font-medium bg-white hover:bg-emerald-50 transition-colors shadow-sm">
        <i class="bi bi-clock-history"></i>
        History Pembayaran
      </a>
    </div>

    @if(session('success'))
      <div class="mt-4 rounded-md bg-green-50 text-green-700 px-4 py-2 ring-1 ring-green-200">{{ session('success') }}</div>
    @endif

    <div class="mt-6 bg-white rounded-lg ring-1 ring-gray-200 shadow p-6">
      @include('components.pembayaran-form', [
        'action' => route('petugas.pembayaran.store'),
        'sppOptions' => $sppOptions,
        'siswaOptions' => $siswaOptions,
        'idPrefix' => 'ptg',
        'paidMonthsRoute' => route('petugas.pembayaran.paid_months'),
        'siswaSearchRoute' => route('petugas.pembayaran.siswa_search'),
        'previewDiskonRoute' => route('petugas.pembayaran.preview_diskon'),
        'redirectAfterSubmit' => route('petugas.pembayaran.history'),
      ])
    </div>
  </div>
</div>
@endsection
