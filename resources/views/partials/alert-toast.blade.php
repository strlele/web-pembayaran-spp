@php
    $successMessage = session('success_add')
        ?? session('success_update')
        ?? session('success_delete')
        ?? session('success');

    $errorMessage = session('error')
        ?? session('error_store')
        ?? session('error_update')
        ?? session('error_delete');
@endphp

@if($successMessage || $errorMessage)
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
        x-transition.opacity.duration.200ms
        class="fixed top-4 right-4 z-50 max-w-sm w-full px-4">
        @if($successMessage)
            <div
                class="relative rounded-2xl bg-emerald-50 text-emerald-800 shadow-xl ring-1 ring-emerald-100 px-4 py-3 flex items-start gap-3">
                <div class="mt-0.5 flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100">
                    <i class="bi bi-check-lg text-emerald-600 text-lg"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold leading-snug">Berhasil</p>
                    <p class="text-xs text-emerald-700 mt-0.5">{{ $successMessage }}</p>
                </div>
                <button type="button" @click="show = false"
                    class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full hover:bg-emerald-100 text-emerald-500">
                    <i class="bi bi-x-lg text-[0.7rem]"></i>
                </button>
            </div>
        @elseif($errorMessage)
            <div
                class="relative rounded-2xl bg-red-50 text-red-800 shadow-xl ring-1 ring-red-100 px-4 py-3 flex items-start gap-3">
                <div class="mt-0.5 flex h-8 w-8 items-center justify-center rounded-full bg-red-100">
                    <i class="bi bi-exclamation-lg text-red-600 text-lg"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold leading-snug">Maaf, permintaan gagal</p>
                    <p class="text-xs text-red-700 mt-0.5">{{ $errorMessage }}</p>
                </div>
                <button type="button" @click="show = false"
                    class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full hover:bg-red-100 text-red-500">
                    <i class="bi bi-x-lg text-[0.7rem]"></i>
                </button>
            </div>
        @endif
    </div>
@endif
