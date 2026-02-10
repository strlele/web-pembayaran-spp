@extends('layouts.admin')

@section('title', 'Edit Petugas')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-lg ring-1 ring-gray-200 shadow p-6">
  <h1 class="text-2xl font-semibold mb-4">Edit Petugas</h1>
  <form action="{{ route('admin.petugas.update', $petugas) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')
    <div>
      <label class="block text-sm font-medium text-gray-700">Username</label>
      <input type="text" name="username" value="{{ old('username', $petugas->username) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900" required>
      @error('username')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Password (kosongkan jika tidak diubah)</label>
      <input type="password" name="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900">
      @error('password')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Nama Petugas</label>
      <input type="text" name="nama_petugas" value="{{ old('nama_petugas', $petugas->nama_petugas) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900" required>
      @error('nama_petugas')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Level</label>
      <select name="level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900" required>
        <option value="admin" {{ old('level', $petugas->level)==='admin'?'selected':'' }}>Admin</option>
        <option value="petugas" {{ old('level', $petugas->level)==='petugas'?'selected':'' }}>Petugas</option>
      </select>
      @error('level')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <div class="flex items-center justify-end gap-2 pt-2">
      <a href="{{ route('admin.petugas.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">Batal</a>
      <button type="submit" class="rounded-md bg-gray-900 text-white px-4 py-2 hover:bg-gray-800">Simpan Perubahan</button>
    </div>
  </form>
</div>
@endsection
