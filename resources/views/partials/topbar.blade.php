<div class="sticky top-0 z-10 py-2.5 bg-gray-50/80 backdrop-blur border-b border-gray-200/70">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-3">
        @php
            $user = auth()->user();
            $displayName = $user ? ($user->nama_petugas ?? $user->username ?? 'User') : 'User';
            $displayRole = $user && !empty($user->level) ? ucfirst($user->level) : 'Role';
        @endphp
        <!-- Mobile & tablet top row: menu + title + avatar -->
        <div class="flex items-center justify-between lg:hidden">
            <button @click="sidebarOpen = !sidebarOpen" type="button"
                class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white shadow-sm ring-1 ring-gray-200 text-gray-600 hover:text-emerald-600 hover:ring-emerald-200 transition">
                <i class="bi bi-list text-lg"></i>
            </button>

            <h1 class="text-base font-semibold text-slate-900">Dashboard</h1>

            <div
                class="h-9 w-9 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-700 flex items-center justify-center text-sm font-semibold text-white shadow-sm ring-1 ring-emerald-300/70">
                <i class="bi bi-person-fill"></i>
            </div>
        </div>

        <!-- Mobile & tablet search bar -->
        <div class="lg:hidden">
            <div
                class="flex items-center gap-3 rounded-full bg-white px-4 py-2 shadow-sm ring-1 ring-gray-200 focus-within:ring-2 focus-within:ring-emerald-500/50">
                <i class="bi bi-search text-gray-400 text-sm"></i>
                <input type="text" placeholder="Search task"
                    class="flex-1 bg-transparent text-sm text-gray-800 placeholder:text-gray-400 border-0 focus:ring-0 focus:outline-none" />
            </div>
        </div>

        <!-- Desktop (lg+) row: hamburger + search + icons + profile -->
        <div class="hidden lg:flex items-center justify-between gap-4">
            <!-- Desktop hamburger to toggle sidebar -->
            <button @click="sidebarOpen = !sidebarOpen" type="button"
                class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white shadow-sm ring-1 ring-gray-200 text-gray-600 hover:text-emerald-600 hover:ring-emerald-200 transition">
                <i class="bi bi-list text-lg"></i>
            </button>

            <!-- Right: search + icons + profile (desktop) -->
            <div class="flex items-center gap-3 sm:gap-4" x-data="{ openUser: false }"
                @click.away="openUser = false">
                <div class="flex-1 max-w-xl">
                    <div
                        class="flex items-center gap-3 rounded-full bg-white px-4 py-2 shadow-sm ring-1 ring-gray-200 focus-within:ring-2 focus-within:ring-emerald-500/50">
                        <i class="bi bi-search text-gray-400 text-sm"></i>
                        <input type="text" placeholder="Search task"
                            class="flex-1 bg-transparent text-sm text-gray-800 placeholder:text-gray-400 border-0 focus:ring-0 focus:outline-none" />
                        <div
                            class="hidden sm:inline-flex items-center gap-1 rounded-full bg-gray-50 px-2.5 py-1 text-[11px] font-semibold text-gray-500 ring-1 ring-gray-200">
                            <span class="text-xs">⌘</span>
                            <span>F</span>
                        </div>
                    </div>
                </div>
                <button type="button"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white shadow-sm ring-1 ring-gray-200 text-gray-500 hover:text-emerald-600 hover:ring-emerald-200 transition-colors">
                    <i class="bi bi-bell text-sm"></i>
                </button>

                <div class="relative">
                    <button type="button" @click="openUser = !openUser"
                        class="flex items-center gap-2 rounded-full px-1 py-0.5 hover:bg-white/60 transition-colors">
                        <div
                            class="h-9 w-9 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-700 flex items-center justify-center text-sm font-semibold text-white shadow-sm ring-1 ring-emerald-300/70">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div class="hidden sm:block leading-tight text-left mr-1">
                            <p class="text-sm font-semibold text-gray-900">{{ $displayName }}</p>
                            <p class="text-xs text-emerald-600">{{ $displayRole }}</p>
                        </div>
                        <i class="bi bi-chevron-down text-[10px] text-gray-400 hidden sm:inline"></i>
                    </button>

                    <!-- Dropdown -->
                    <div x-show="openUser" x-transition.origin.top.right
                        class="absolute right-0 mt-2 w-44 rounded-md bg-white shadow-lg ring-1 ring-gray-200 overflow-hidden z-20">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex w-full items-center gap-2 px-3 py-2.5 text-sm text-red-600 hover:bg-red-50">
                                <i class="bi bi-box-arrow-right text-xs"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
