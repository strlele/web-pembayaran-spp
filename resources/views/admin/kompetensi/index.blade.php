@extends('layouts.admin')

@section('title', 'Data Kompetensi')

@section('content')
    <div class="bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-6 py-4 lg:py-8">
            <!-- Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Kompetensi</h1>
                    <nav class="flex mt-2 text-sm text-gray-500">
                        <span>Data Kompetensi</span>
                        <span class="mx-2">/</span>
                        <span class="text-gray-900 font-medium">Kompetensi Keahlian</span>
                    </nav>
                </div>

                <button type="button" id="btnOpenCreateKom" data-create-url="{{ route('admin.kompetensi.store') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-emerald-500 via-emerald-600 to-emerald-700 text-white px-6 py-3 font-medium hover:from-emerald-600 hover:via-emerald-700 hover:to-emerald-800 transition-all shadow-lg">
                    <i class="bi bi-plus-square text-white"></i>
                    Tambah Data
                </button>
            </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteConfirmModal" class="fixed inset-0 z-50 hidden">
        <div id="deleteConfirmOverlay" class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
        <div class="relative mx-auto mt-32 w-full max-w-sm px-4">
            <div class="rounded-2xl bg-white shadow-2xl ring-1 ring-gray-200 overflow-hidden">
                <div class="px-6 pt-6 pb-4 text-center">
                    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-50">
                        <i class="bi bi-trash3 text-red-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Hapus Data Kompetensi?</h3>
                    <p id="deleteConfirmText" class="text-sm text-gray-500">Data yang dihapus tidak dapat dikembalikan.</p>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-gray-100 px-6 py-4 bg-gray-50">
                    <button type="button" id="btnDeleteCancel"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 transition-colors">Batal</button>
                    <button type="button" id="btnDeleteConfirm"
                        class="rounded-lg bg-red-600 text-white px-4 py-2 text-sm font-medium hover:bg-red-700 transition-colors shadow-sm">Hapus</button>
                </div>
            </div>
        </div>
    </div>

            <!-- Card Container -->
            <div class="bg-white rounded-lg shadow-sm mt-6">
                <div class="overflow-hidden rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50 border-b border-gray-200 text-gray-600">
                                <tr>
                                    <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">No</th>
                                    <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">Nama Kompetensi</th>
                                    <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">Kode</th>
                                    <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900 w-40">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($items as $index => $row)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="py-4 px-6 text-sm text-gray-900">{{ $items->firstItem() + $index }}</td>
                                        <td class="py-4 px-6 text-sm font-medium text-gray-900">{{ $row->nama_kompetensi }}</td>
                                        <td class="py-4 px-6 text-sm text-gray-600">{{ $row->kode_kompetensi }}</td>
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-2">
                                                <button type="button"
                                                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors btn-edit-kom"
                                                    data-update-url="{{ route('admin.kompetensi.update', $row) }}"
                                                    data-nama="{{ $row->nama_kompetensi }}" data-kode="{{ $row->kode_kompetensi }}"
                                                    title="Edit">
                                                    <i class="bi bi-pencil-square text-gray-600"></i>
                                                </button>
                                                <form action="{{ route('admin.kompetensi.destroy', $row) }}" method="POST" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="button"
                                                        class="btn-delete inline-flex items-center justify-center w-9 h-9 rounded-lg border border-red-300 hover:bg-red-50 transition-colors"
                                                        data-entity-name="{{ $row->nama_kompetensi }}" title="Hapus">
                                                        <i class="bi bi-trash3 text-red-600"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-12 px-6 text-center text-gray-500">
                                            <i class="bi bi-inbox text-gray-400" style="font-size: 3rem;"></i>
                                            <p class="text-sm font-medium mt-3">Belum ada data kompetensi</p>
                                            <p class="text-xs mt-1">Klik tombol "Tambah Data" untuk menambahkan kompetensi baru
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between text-sm text-gray-600">
                    <!-- Left: per-page selector (statis 5 untuk sekarang) -->
                    <div class="flex items-center gap-2">
                        <span>Menampilkan</span>
                        <select
                            class="rounded-md border border-gray-300 text-sm py-1 px-2 focus:border-gray-900 focus:ring-gray-900 bg-white">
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
                            Menampilkan {{ $items->firstItem() ?? 0 }} hingga {{ $items->lastItem() ?? 0 }} dari
                            {{ $items->total() }} entri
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
    <!-- Modal Create/Edit Kompetensi -->
    <div id="kompetensiModal" class="fixed inset-0 z-50 hidden">
        <div id="kompetensiOverlay" class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
        <div class="relative mx-auto mt-24 w-full max-w-md px-4">
            <div class="rounded-xl bg-white shadow-2xl ring-1 ring-gray-200">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <h2 id="komModalTitle" class="text-lg font-semibold text-gray-900">Tambah Kompetensi</h2>
                    <button type="button" id="btnCloseKomModal"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg hover:bg-gray-100 transition-colors">
                        <i class="bi bi-x-lg text-gray-500"></i>
                    </button>
                </div>
                <form id="kompetensiForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="_method" id="kom__method" value="">
                    <div class="px-6 py-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kompetensi</label>
                            <input type="text" name="nama_kompetensi" id="nama_kompetensi"
                                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition-colors"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Kompetensi</label>
                            <input type="text" name="kode_kompetensi" id="kode_kompetensi"
                                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition-colors"
                                required>
                        </div>
                    </div>
                    <div
                        class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 bg-gray-50 rounded-b-xl">
                        <button type="button" id="btnCancelKomModal"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            Batal
                        </button>
                        <button type="submit" id="btnSubmitKomModal"
                            class="rounded-lg bg-gradient-to-r from-emerald-500 via-emerald-600 to-emerald-700 text-white px-5 py-2.5 text-sm font-medium hover:from-emerald-600 hover:via-emerald-700 hover:to-emerald-800 transition-all shadow-lg">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (function () {
                const modal = document.getElementById('kompetensiModal');
                const overlay = document.getElementById('kompetensiOverlay');
                const btnOpenCreate = document.getElementById('btnOpenCreateKom');
                const btnCloseModal = document.getElementById('btnCloseKomModal');
                const btnCancelModal = document.getElementById('btnCancelKomModal');
                const title = document.getElementById('komModalTitle');
                const form = document.getElementById('kompetensiForm');
                const methodInput = document.getElementById('kom__method');
                const namaInput = document.getElementById('nama_kompetensi');
                const kodeInput = document.getElementById('kode_kompetensi');

                // Elements for delete confirmation modal
                const deleteModal = document.getElementById('deleteConfirmModal');
                const deleteOverlay = document.getElementById('deleteConfirmOverlay');
                const deleteText = document.getElementById('deleteConfirmText');
                const btnDeleteCancel = document.getElementById('btnDeleteCancel');
                const btnDeleteConfirm = document.getElementById('btnDeleteConfirm');
                let formToSubmit = null;

                function openModal() { modal.classList.remove('hidden'); }
                function closeModal() { modal.classList.add('hidden'); form.reset(); methodInput.value = ''; }

                function openDeleteModal(entityName) {
                    if (deleteText && entityName) {
                        deleteText.textContent = `Yakin ingin menghapus kompetensi "${entityName}"? Tindakan ini tidak dapat dibatalkan.`;
                    }
                    if (deleteModal) {
                        deleteModal.classList.remove('hidden');
                        document.body.style.overflow = 'hidden';
                    }
                }

                function closeDeleteModal() {
                    if (deleteModal) {
                        deleteModal.classList.add('hidden');
                        document.body.style.overflow = 'auto';
                    }
                    formToSubmit = null;
                }

                btnOpenCreate?.addEventListener('click', function () {
                    title.textContent = 'Tambah Kompetensi';
                    form.action = this.dataset.createUrl;
                    methodInput.value = '';
                    namaInput.value = '';
                    kodeInput.value = '';
                    openModal();
                });

                document.querySelectorAll('.btn-edit-kom').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        title.textContent = 'Edit Kompetensi';
                        form.action = this.dataset.updateUrl;
                        methodInput.value = 'PUT';
                        namaInput.value = this.dataset.nama || '';
                        kodeInput.value = this.dataset.kode || '';
                        openModal();
                    });
                });

                // Hook delete buttons to confirmation modal
                document.querySelectorAll('.btn-delete').forEach(function (btn) {
                    btn.addEventListener('click', function (e) {
                        e.preventDefault();
                        formToSubmit = this.closest('form');
                        const name = this.dataset.entityName || '';
                        openDeleteModal(name);
                    });
                });

                btnCloseModal?.addEventListener('click', closeModal);
                btnCancelModal?.addEventListener('click', closeModal);
                overlay?.addEventListener('click', closeModal);

                btnDeleteCancel?.addEventListener('click', closeDeleteModal);
                deleteOverlay?.addEventListener('click', closeDeleteModal);
                btnDeleteConfirm?.addEventListener('click', function () {
                    if (formToSubmit) {
                        formToSubmit.submit();
                    }
                    closeDeleteModal();
                });

                // AJAX submit via fetch
                form.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    const action = form.action;
                    const fd = new FormData(form);
                    const token = fd.get('_token');
                    try {
                        const res = await fetch(action, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                            body: fd,
                            credentials: 'same-origin',
                        });
                        if (res.ok) {
                            closeModal();
                            window.location.reload();
                        } else {
                            let msg = 'Terjadi kesalahan. Mohon periksa input Anda.';
                            try { const data = await res.json(); if (data?.message) msg = data.message; } catch (_) { }
                            alert(msg);
                        }
                    } catch (err) {
                        alert('Gagal mengirim data. Periksa koneksi Anda.');
                    }
                });
            })();
        </script>
    @endpush
@endsection
