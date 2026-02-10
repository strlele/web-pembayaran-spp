<!DOCTYPE html>
<html lang="id">
@include('partials.head')

<body class="bg-gray-50" x-data="{ sidebarOpen: window.innerWidth >= 768 }">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar Component -->
        @include('partials.sidebar')

        <!-- Off-canvas backdrop -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-900/80 z-20 md:hidden"></div>

        <!-- Main Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto relative">
            @include('partials.topbar')

            @include('partials.alert-toast')

            <div class="bg-gray-100 ">
                <div class="container px-6 py-8 mx-auto">
                @yield('content')
            </div>
            </div>
        </main>
    </div>
    @stack('scripts')
</body>

</html>
