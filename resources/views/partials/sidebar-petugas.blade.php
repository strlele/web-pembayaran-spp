<aside :class="sidebarOpen ? 'translate-x-0 md:w-56' : '-translate-x-full md:w-0'"
    class="fixed inset-y-0 left-0 z-30 bg-gradient-to-b from-slate-950 via-slate-950 to-emerald-950/95 text-white shadow-2xl shadow-black/30 ring-1 ring-white/10 transition-all duration-300 ease-in-out md:static md:inset-auto md:flex md:flex-col md:h-full font-sans">

    <!-- Logo Section -->
    <div class="border-b border-white/10 px-4 py-4 backdrop-blur-md bg-white/4">
        <a href="{{ route('petugas.dashboard') }}" class="flex gap-2 transition-transform">
            <img src="{{ asset('img/logo/sipesa_3.png') }}" alt="SIPESA"
                class="h-10 w-auto object-contain drop-shadow-lg" />
        </a>
    </div>

    <nav class="flex-1 overflow-y-auto p-4 space-y-1.5 no-scrollbar">
        <a href="{{ route('petugas.dashboard') }}"
            class="group relative flex items-center gap-2 text-sm font-medium px-4 py-3 rounded-md transition-all duration-200 overflow-hidden {{ request()->routeIs('petugas.dashboard') ? 'bg-emerald-500/15 text-white ring-1 ring-emerald-400/30 shadow-lg shadow-emerald-500/10' : 'text-slate-300 hover:bg-emerald-500/10 hover:text-white hover:ring-1 hover:ring-emerald-400/20' }}">
            <i
                class="bi bi-grid text-sm transition-colors {{ request()->routeIs('petugas.dashboard') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-200' }}"></i>
            <span>Dashboard</span>
        </a>

        <div class="pt-4 pb-1 px-4 text-[11px] font-semibold tracking-widest text-slate-400/80">
            TRANSAKSI
        </div>

        <a href="{{ route('petugas.pembayaran') }}"
            class="group relative flex items-center gap-2 text-sm font-medium px-4 py-3 rounded-md transition-all duration-200 overflow-hidden {{ request()->routeIs('petugas.pembayaran') ? 'bg-emerald-500/15 text-white ring-1 ring-emerald-400/30 shadow-lg shadow-emerald-500/10' : 'text-slate-300 hover:bg-emerald-500/10 hover:text-white hover:ring-1 hover:ring-emerald-400/20' }}">
            <i
                class="bi bi-wallet2 text-sm transition-colors {{ request()->routeIs('petugas.pembayaran') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-200' }}"></i>
            <span>Entri Pembayaran</span>
        </a>
        <a href="{{ route('petugas.pembayaran.history') }}"
            class="group relative flex items-center gap-2 text-sm font-medium px-4 py-3 rounded-md transition-all duration-200 overflow-hidden {{ request()->routeIs('petugas.pembayaran.history') ? 'bg-emerald-500/15 text-white ring-1 ring-emerald-400/30 shadow-lg shadow-emerald-500/10' : 'text-slate-300 hover:bg-emerald-500/10 hover:text-white hover:ring-1 hover:ring-emerald-400/20' }}">
            <i
                class="bi bi-clock-history text-sm transition-colors {{ request()->routeIs('petugas.pembayaran.history') ? 'text-emerald-200' : 'text-slate-400 group-hover:text-emerald-200' }}"></i>
            <span>History Pembayaran</span>
        </a>
    </nav>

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