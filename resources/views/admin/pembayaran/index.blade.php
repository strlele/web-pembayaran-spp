@extends('layouts.admin')

@section('title', 'Entri Pembayaran')

@section('content')
<div class="bg-gray-100 min-h-screen">
  <div class="max-w-5xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-semibold">Entri Pembayaran</h1>
    </div>

    @if(session('success'))
      <div class="mt-4 rounded-md bg-green-50 text-green-700 px-4 py-2 ring-1 ring-green-200">{{ session('success') }}</div>
    @endif

    <div class="mt-6 bg-white rounded-lg ring-1 ring-gray-200 shadow p-6">
      <x-pembayaran-form
        :action="route('admin.pembayaran.store')"
        :sppOptions="$sppOptions"
        :siswaOptions="$siswaOptions"
        idPrefix="adm"
        :paidMonthsRoute="route('admin.pembayaran.paid_months')"
        :siswaSearchRoute="route('admin.pembayaran.siswa_search')"
        :previewDiskonRoute="route('admin.pembayaran.preview_diskon')"
      />
    </div>
  </div>
</div>
@endsection
