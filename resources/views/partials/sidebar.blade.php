<aside :class="sidebarOpen ? 'translate-x-0 md:w-56' : '-translate-x-full md:w-0'"
    class="fixed inset-y-0 left-0 z-30 bg-gradient-to-b from-slate-950 via-slate-950 to-emerald-950/95 text-white shadow-2xl shadow-black/30 ring-1 ring-white/10 transition-all duration-300 ease-in-out md:static md:inset-auto md:flex md:flex-col md:h-full font-sans">

    <!-- Logo Section -->
    <div class="border-b border-white/10 px-4 py-4 backdrop-blur-md bg-white/4">
        <a href="{{ route('admin.dashboard') }}" class="flex gap-2 transition-transform">
            <img src="{{ asset('img/logo/sipesa_3.png') }}" alt="SIPESA"
                class="h-10 w-auto object-contain drop-shadow-lg" />
        </a>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 overflow-y-auto p-4 space-y-1.5 no-scrollbar">

        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
            class="group relative flex items-center gap-2 text-sm font-medium px-4 py-3 rounded-md transition-all duration-200 overflow-hidden {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-500/15 text-white ring-1 ring-emerald-400/30 shadow-lg shadow-emerald-500/10' : 'text-slate-300 hover:bg-emerald-500/10 hover:text-white hover:ring-1 hover:ring-emerald-400/20' }}">
            <i
                class="bi bi-grid text-sm transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-200' }}"></i>
            <span>Dashboard</span>
        </a>

        <div class="pt-4 pb-1 px-4 text-[11px] font-semibold tracking-widest text-slate-400/80">
            MASTER DATA
        </div>

        {{-- Kelas Dropdown --}}
        <div x-data="{ open: @json(request()->routeIs('admin.kompetensi.*') || request()->routeIs('admin.kelas.*')) }">
            <button @click="open = !open"
                class="group relative w-full flex items-center justify-between gap-2 px-4 py-3 rounded-md transition-all duration-200 text-sm font-medium overflow-hidden {{ request()->routeIs('admin.kompetensi.*') || request()->routeIs('admin.kelas.*') ? 'bg-emerald-500/15 text-white ring-1 ring-emerald-400/30 shadow-lg shadow-emerald-500/10' : 'text-slate-300 hover:bg-emerald-500/10 hover:text-white hover:ring-1 hover:ring-emerald-400/20' }}">
                <div class="flex items-center gap-2">
                    <i
                        class="bi bi-collection text-sm transition-colors {{ request()->routeIs('admin.kompetensi.*') || request()->routeIs('admin.kelas.*') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-200' }}"></i>
                    <span>Data Kelas</span>
                </div>
                <i class="bi bi-chevron-down text-xs transition-transform duration-300"
                    :class="{ 'rotate-180': open }"></i>
            </button>

            <div x-show="open" x-collapse class="mt-1 space-y-1 pl-2">
                <a href="{{ route('admin.kompetensi.index') }}"
                    class="group relative flex items-center gap-2 ml-4 px-4 py-2.5 rounded-md text-sm transition-all duration-200 overflow-hidden {{ request()->routeIs('admin.kompetensi.*') ? 'text-white font-semibold bg-emerald-500/15 ring-1 ring-emerald-400/30' : 'text-slate-400 hover:text-white hover:bg-emerald-500/10 hover:ring-1 hover:ring-emerald-400/20' }}">
                    <span>Kompetensi Keahlian</span>
                </a>
                <a href="{{ route('admin.kelas.index') }}"
                    class="group relative flex items-center gap-2 ml-4 px-4 py-2.5 rounded-md text-sm transition-all duration-200 overflow-hidden {{ request()->routeIs('admin.kelas.*') ? 'text-white font-semibold bg-emerald-500/15 ring-1 ring-emerald-400/30' : 'text-slate-400 hover:text-white hover:bg-emerald-500/10 hover:ring-1 hover:ring-emerald-400/20' }}">
                    <span>Kelas</span>
                </a>
            </div>
        </div>

        {{-- SPP --}}
        <a href="{{ route('admin.spp.index') }}"
            class="group relative flex items-center gap-2 text-sm font-medium px-4 py-3 rounded-md transition-all duration-200 overflow-hidden {{ request()->routeIs('admin.spp.*') ? 'bg-emerald-500/15 text-white ring-1 ring-emerald-400/30 shadow-lg shadow-emerald-500/10' : 'text-slate-300 hover:bg-emerald-500/10 hover:text-white hover:ring-1 hover:ring-emerald-400/20' }}">
            <i
                class="bi bi-cash-stack text-sm transition-colors {{ request()->routeIs('admin.spp.*') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-200' }}"></i>
            <span>Data SPP</span>
        </a>

        <div class="pt-4 pb-1 px-4 text-[11px] font-semibold tracking-widest text-slate-400/80">
            TRANSAKSI
        </div>

        <a href="{{ route('admin.pembayaran.index') }}"
            class="group relative flex items-center gap-2 text-sm font-medium px-4 py-3 rounded-md transition-all duration-200 overflow-hidden {{ request()->routeIs('admin.pembayaran.index') ? 'bg-emerald-500/15 text-white ring-1 ring-emerald-400/30 shadow-lg shadow-emerald-500/10' : 'text-slate-300 hover:bg-emerald-500/10 hover:text-white hover:ring-1 hover:ring-emerald-400/20' }}">
            <i
                class="bi bi-wallet2 text-sm transition-colors {{ request()->routeIs('admin.pembayaran.index') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-200' }}"></i>
            <span>Pembayaran</span>
        </a>

        <a href="{{ route('admin.pembayaran.history') }}"
            class="group relative flex items-center gap-2 text-sm font-medium px-4 py-3 rounded-md transition-all duration-200 overflow-hidden {{ request()->routeIs('admin.pembayaran.history') ? 'bg-emerald-500/15 text-white ring-1 ring-emerald-400/30 shadow-lg shadow-emerald-500/10' : 'text-slate-300 hover:bg-emerald-500/10 hover:text-white hover:ring-1 hover:ring-emerald-400/20' }}">
            <i
                class="bi bi-clock-history text-sm transition-colors {{ request()->routeIs('admin.pembayaran.history') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-200' }}"></i>
            <span>History</span>
        </a>

        <div class="pt-4 pb-1 px-4 text-[11px] font-semibold tracking-widest text-slate-400/80">
            LAPORAN
        </div>

        <a href="{{ route('admin.laporan.index') }}"
            class="group relative flex items-center gap-2 text-sm font-medium px-4 py-3 rounded-md transition-all duration-200 overflow-hidden {{ request()->routeIs('admin.laporan.*') ? 'bg-emerald-500/15 text-white ring-1 ring-emerald-400/30 shadow-lg shadow-emerald-500/10' : 'text-slate-300 hover:bg-emerald-500/10 hover:text-white hover:ring-1 hover:ring-emerald-400/20' }}">
            <i
                class="bi bi-file-earmark-text text-sm transition-colors {{ request()->routeIs('admin.laporan.*') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-200' }}"></i>
            <span>Laporan</span>
        </a>

        <div class="pt-4 pb-1 px-4 text-[11px] font-semibold tracking-widest text-slate-400/80">
            PENGGUNA
        </div>

        <!-- Siswa -->
        <a href="{{ route('admin.siswa.index') }}"
            class="group relative flex items-center gap-2 text-sm font-medium px-4 py-3 rounded-md transition-all duration-200 overflow-hidden {{ request()->routeIs('admin.siswa.*') ? 'bg-emerald-500/15 text-white ring-1 ring-emerald-400/30 shadow-lg shadow-emerald-500/10' : 'text-slate-300 hover:bg-emerald-500/10 hover:text-white hover:ring-1 hover:ring-emerald-400/20' }}">
            <i
                class="bi bi-people text-sm transition-colors {{ request()->routeIs('admin.siswa.*') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-200' }}"></i>
            <span>Siswa</span>
        </a>

        {{-- Petugas --}}
        <a href="{{ route('admin.petugas.index') }}"
            class="group relative flex items-center gap-2 text-sm font-medium px-4 py-3 rounded-md transition-all duration-200 overflow-hidden {{ request()->routeIs('admin.petugas.*') ? 'bg-emerald-500/15 text-white ring-1 ring-emerald-400/30 shadow-lg shadow-emerald-500/10' : 'text-slate-300 hover:bg-emerald-500/10 hover:text-white hover:ring-1 hover:ring-emerald-400/20' }}">
            <i
                class="bi bi-shield-lock text-sm transition-colors {{ request()->routeIs('admin.petugas.*') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-200' }}"></i>
            <span>Petugas</span>
        </a>
    </nav>

    <!-- Footer (kosong, logout dipindah ke topbar) -->
</aside>

<style>
    /* Custom Scrollbar Hide */
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .no-scrollbar {
        -ms-overflow-style: none;
        /* IE and Edge */
        scrollbar-width: none;
        /* Firefox */
    }
</style>
