@extends('layouts.admin')

@section('title', 'Data Petugas')

@section('content')
    <div class="bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-6 py-4 lg:py-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Petugas</h1>
                        <nav class="flex mt-2 text-sm text-gray-500">
                            <span>Data Petugas</span>
                            <span class="mx-2">/</span>
                            <span>Petugas</span>
                            <span class="mx-2">/</span>
                            <span class="text-gray-900 font-medium">Data Petugas</span>
                        </nav>
                    </div>

                    <!-- Modal Konfirmasi Hapus -->
                    <div id="deleteConfirmModal" class="fixed inset-0 z-50 hidden">
                        <div id="deleteConfirmOverlay" class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
                        <div class="relative mx-auto mt-32 w-full max-w-sm px-4">
                            <div class="rounded-2xl bg-white shadow-2xl ring-1 ring-gray-200 overflow-hidden">
                                <div class="px-6 pt-6 pb-4 text-center">
                                    <div
                                        class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-50">
                                        <i class="bi bi-trash3 text-red-600 text-xl"></i>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Hapus Data Petugas?</h3>
                                    <p id="deleteConfirmText" class="text-sm text-gray-500">Data yang dihapus tidak dapat
                                        dikembalikan.</p>
                                </div>
                                <div
                                    class="flex items-center justify-end gap-3 border-t border-gray-100 px-6 py-4 bg-gray-50">
                                    <button type="button" id="btnDeleteCancel"
                                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 transition-colors">Batal</button>
                                    <button type="button" id="btnDeleteConfirm"
                                        class="rounded-lg bg-red-600 text-white px-4 py-2 text-sm font-medium hover:bg-red-700 transition-colors shadow-sm">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('admin.petugas.create') }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-emerald-500 via-emerald-600 to-emerald-700 text-white px-6 py-3 font-medium hover:from-emerald-600 hover:via-emerald-700 hover:to-emerald-800 transition-all shadow-lg">
                        <i class="bi bi-plus-square text-white"></i>
                        Tambah Data
                    </a>
                </div>
            </div>

            <!-- Toast Success -->
            @if(session('success') || session('success_add') || session('success_delete'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                    x-transition.opacity.duration.200ms class="fixed top-4 right-4 z-50 max-w-sm w-full px-4">
                    <div
                        class="relative rounded-2xl bg-emerald-50 text-emerald-800 shadow-xl ring-1 ring-emerald-100 px-4 py-3 flex items-start gap-3">
                        <div class="mt-0.5 flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100">
                            <i class="bi bi-check-lg text-emerald-600 text-lg"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold leading-snug">Berhasil</p>
                            <p class="text-xs text-emerald-700 mt-0.5">
                                {{ session('success_add') ?? session('success_delete') ?? session('success') }}
                            </p>
                        </div>
                        <button type="button" @click="show = false"
                            class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full hover:bg-emerald-100 text-emerald-500">
                            <i class="bi bi-x-lg text-[0.7rem]"></i>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Card Container -->
            <div class="bg-white rounded-lg shadow-sm">

                <!-- Table -->
                <div class="overflow-hidden rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">
                                        <div class="flex items-center gap-1">
                                            No
                                            <i class="bi bi-arrow-down-up text-gray-400"></i>
                                        </div>
                                    </th>
                                    <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">
                                        <div class="flex items-center gap-1">
                                            Username
                                            <i class="bi bi-arrow-down-up text-gray-400"></i>
                                        </div>
                                    </th>
                                    <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">
                                        <div class="flex items-center gap-1">
                                            Nama Petugas
                                            <i class="bi bi-arrow-down-up text-gray-400"></i>
                                        </div>
                                    </th>
                                    <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">
                                        <div class="flex items-center gap-1">
                                            Level
                                            <i class="bi bi-arrow-down-up text-gray-400"></i>
                                        </div>
                                    </th>
                                    <th class="text-left py-3.5 px-6 text-sm font-semibold text-gray-900">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($items as $index => $row)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="py-4 px-6 text-sm text-gray-900">{{ $items->firstItem() + $index }}</td>
                                        <td class="py-4 px-6 text-sm font-medium text-gray-900">{{ $row->username }}</td>
                                        <td class="py-4 px-6 text-sm text-gray-600">{{ $row->nama_petugas }}</td>
                                        <td class="py-4 px-6 text-sm text-gray-600">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-emerald-100 text-emerald-800">
                                                {{ strtoupper($row->level) }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('admin.petugas.edit', $row) }}"
                                                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors"
                                                    title="Edit">
                                                    <i class="bi bi-pencil-square text-gray-600"></i>
                                                </a>
                                                <form action="{{ route('admin.petugas.destroy', $row) }}" method="POST"
                                                    class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="button"
                                                        class="btn-delete inline-flex items-center justify-center w-9 h-9 rounded-lg border border-red-300 hover:bg-red-50 transition-colors"
                                                        data-entity-name="{{ $row->nama_petugas }}" title="Hapus">
                                                        <i class="bi bi-trash3 text-red-600"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-12 px-6 text-center text-gray-500">
                                            <i class="bi bi-inbox text-gray-400" style="font-size: 3rem;"></i>
                                            <p class="text-sm font-medium mt-3">Belum ada data petugas</p>
                                            <p class="text-xs mt-1">Klik tombol "Tambah Data" untuk menambahkan data baru</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between text-sm text-gray-600">
                    <!-- Left: per-page selector -->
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

    @push('scripts')
        <script>
            (function () {
                // Elements for delete confirmation modal
                const deleteModal = document.getElementById('deleteConfirmModal');
                const deleteOverlay = document.getElementById('deleteConfirmOverlay');
                const deleteText = document.getElementById('deleteConfirmText');
                const btnDeleteCancel = document.getElementById('btnDeleteCancel');
                const btnDeleteConfirm = document.getElementById('btnDeleteConfirm');
                let formToSubmit = null;

                function openDeleteModal(entityName) {
                    if (deleteText && entityName) {
                        deleteText.textContent = `Yakin ingin menghapus petugas "${entityName}"? Tindakan ini tidak dapat dibatalkan.`;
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

                // Hook delete buttons to confirmation modal
                document.querySelectorAll('.btn-delete').forEach(function (btn) {
                    btn.addEventListener('click', function (e) {
                        e.preventDefault();
                        formToSubmit = this.closest('form');
                        const name = this.dataset.entityName || '';
                        openDeleteModal(name);
                    });
                });

                btnDeleteCancel?.addEventListener('click', closeDeleteModal);
                deleteOverlay?.addEventListener('click', closeDeleteModal);
                btnDeleteConfirm?.addEventListener('click', function () {
                    if (formToSubmit) {
                        formToSubmit.submit();
                    }
                    closeDeleteModal();
                });

                // Close modal on Escape key
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        if (deleteModal && !deleteModal.classList.contains('hidden')) {
                            closeDeleteModal();
                        }
                    }
                });
            })();
        </script>
    @endpush
@endsection