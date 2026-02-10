@extends('layouts.admin')

@section('title', 'Edit Siswa')

@section('content')
  <div class="bg-gray-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 py-6">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Edit Siswa</h1>
        <a href="{{ route('admin.siswa.index') }}"
          class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">Kembali</a>
      </div>

      @if ($errors->any())
        <div class="mt-4 rounded-md bg-red-50 text-red-700 px-4 py-2 ring-1 ring-red-200">
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('admin.siswa.update', $siswa) }}" method="POST"
        class="mt-6 rounded-lg bg-white p-6 ring-1 ring-gray-200 shadow">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">NISN</label>
            <input type="text" name="nisn" maxlength="10" value="{{ old('nisn', $siswa->nisn) }}"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
              required>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">NIS</label>
            <input type="text" name="nis" maxlength="8" value="{{ old('nis', $siswa->nis) }}"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
              required>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Nama</label>
            <input type="text" name="nama" maxlength="35" value="{{ old('nama', $siswa->nama) }}"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
              required>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Kelas</label>
            <select name="id_kelas"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
              required>
              <option value="" disabled {{ old('id_kelas', $siswa->id_kelas) ? '' : 'selected' }}>Pilih kelas</option>
              @foreach($kelas as $k)
                <option value="{{ $k->id_kelas }}" {{ (string) old('id_kelas', $siswa->id_kelas) === (string) $k->id_kelas ? 'selected' : '' }}>
                  {{ $k->nama_kelas }} - {{ $k->kompetensi->kode_kompetensi ?? '-' }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">Alamat</label>
            <textarea name="alamat" rows="3"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900">{{ old('alamat', $siswa->alamat) }}</textarea>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">No. Telp</label>
            <input type="text" name="no_telp" maxlength="13" value="{{ old('no_telp', $siswa->no_telp) }}"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">SPP</label>
            <select name="id_spp"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
              required>
              <option value="" disabled {{ old('id_spp', $siswa->id_spp) ? '' : 'selected' }}>Pilih SPP (tahun - nominal)
              </option>
              @foreach($spp as $s)
                <option value="{{ $s->id_spp }}" {{ (string) old('id_spp', $siswa->id_spp) === (string) $s->id_spp ? 'selected' : '' }}>{{ $s->tahun }} - Rp {{ number_format($s->nominal, 0, ',', '.') }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Status Sosial</label>
            <select name="status_sosial" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900" required>
              <option value="normal" {{ old('status_sosial', $siswa->status_sosial ?? 'normal')==='normal' ? 'selected' : '' }}>Normal</option>
              <option value="kurang_mampu" {{ old('status_sosial', $siswa->status_sosial ?? '')==='kurang_mampu' ? 'selected' : '' }}>Kurang Mampu</option>
            </select>
          </div>

          @php($prestasiPeringkatOld = old('prestasi_peringkat', $prestasiAktif->peringkat ?? ''))
          @php($prestasiMulaiBulanOld = old('prestasi_mulai_bulan', $prestasiAktif->bulan ?? ''))
          @php($prestasiMulaiTahunOld = old('prestasi_mulai_tahun', $prestasiAktif->tahun ?? now()->year))
          <div>
            <label class="block text-sm font-medium text-gray-700">Prestasi (Peringkat)</label>
            <select name="prestasi_peringkat" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900">
              <option value="" {{ $prestasiPeringkatOld ? '' : 'selected' }}>Tidak ada</option>
              <option value="1" {{ (string)$prestasiPeringkatOld==='1' ? 'selected' : '' }}>Juara 1 (diskon 50% 3 bulan)</option>
              <option value="2" {{ (string)$prestasiPeringkatOld==='2' ? 'selected' : '' }}>Juara 2 (diskon 50% 2 bulan)</option>
              <option value="3" {{ (string)$prestasiPeringkatOld==='3' ? 'selected' : '' }}>Juara 3 (diskon 50% 1 bulan)</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Mulai Bulan Prestasi</label>
            @php($bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'])
            <select name="prestasi_mulai_bulan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900">
              <option value="" {{ $prestasiMulaiBulanOld ? '' : 'selected' }}>-</option>
              @foreach($bulanList as $b)
                <option value="{{ $b }}" {{ (string)$prestasiMulaiBulanOld===(string)$b ? 'selected' : '' }}>{{ $b }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Mulai Tahun Prestasi</label>
            <input type="text" name="prestasi_mulai_tahun" maxlength="4" value="{{ $prestasiMulaiTahunOld }}"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900" placeholder="cth: 2026">
          </div>
        </div>
        <div class="mt-6 flex items-center justify-end gap-2">
          <a href="{{ route('admin.siswa.index') }}"
            class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">Batal</a>
          <button type="submit" class="rounded-md bg-gray-900 text-white px-4 py-2 hover:bg-gray-800">Simpan
            Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endsection
