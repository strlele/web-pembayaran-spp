<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPESA - Sistem Informasi Pembayasan SPP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="antialiased bg-white text-zinc-900 selection:bg-emerald-500 selection:text-white">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 top-0 start-0 border-b border-gray-100 bg-white/80 backdrop-blur-md">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between px-6 py-4">
            <a href="#" class="flex items-center gap-2 group">
                <img src="{{ asset('img/logo/sipesa_2.png') }}" class="w-30 object-contain" alt="sipesa Logo">
                <!-- <span class="self-center text-xl font-bold whitespace-nowrap tracking-tight">SPPay</span> -->
            </a>
            <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}"
                        class="text-white bg-emerald-600 hover:bg-emerald-700 focus:ring-4 focus:outline-none focus:ring-emerald-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-all shadow-lg shadow-emerald-600/20">
                        Masuk Dasbor
                    </a>
                @endif
                <button data-collapse-toggle="navbar-sticky" type="button"
                    class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200"
                    aria-controls="navbar-sticky" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 17 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M1 1h15M1 7h15M1 13h15" />
                    </svg>
                </button>
            </div>
            <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-sticky">
                <ul
                    class="flex flex-col p-4 md:p-0 mt-4 font-medium border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-transparent">
                    <li>
                        <a href="#"
                            class="block py-2 px-3 text-white bg-emerald-600 rounded md:bg-transparent md:text-emerald-600 md:p-0"
                            aria-current="page">Beranda</a>
                    </li>
                    <li>
                        <a href="#fitur"
                            class="block py-2 px-3 text-zinc-600 rounded hover:bg-gray-100 md:hover:bg-transparent md:hover:text-emerald-600 md:p-0 transition-colors">Fitur</a>
                    </li>
                    <li>
                        <a href="#cara-kerja"
                            class="block py-2 px-3 text-zinc-600 rounded hover:bg-gray-100 md:hover:bg-transparent md:hover:text-emerald-600 md:p-0 transition-colors">Cara
                            Kerja</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-16 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="px-6 h-full mx-auto max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-8 items-center">
                <div class="max-w-2xl">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-sm font-semibold mb-6 border border-emerald-100">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Solusi Sekolah Modern
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-bold tracking-tight text-zinc-900 leading-[1.1] mb-6">
                        Cek Status SPP <br>
                        <span class="relative inline-block text-emerald-600">
                            Tanpa Ribet.
                            <svg class="absolute w-full h-3 -bottom-1 left-0 text-emerald-200 -z-10"
                                viewBox="0 0 100 10" preserveAspectRatio="none">
                                <path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="8" fill="none" />
                            </svg>
                        </span>
                    </h1>
                    <p class="text-lg text-zinc-600 mb-8 leading-relaxed max-w-lg">
                        Platform monitoring pembayaran sekolah yang transparan, aman, dan terintegrasi langsung dengan
                        sistem akademik. Cek tagihan dan riwayat pembayaran siswa dalam hitungan detik.
                    </p>

                    <!-- Search Widget -->
                    <div
                        class="w-full max-w-md bg-white p-2 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.08)] border border-gray-100 flex items-center">
                        <div class="pl-4 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                        <input type="text"
                            class="w-full bg-transparent border-0 focus:ring-0 text-zinc-900 placeholder:text-gray-400"
                            placeholder="Masukkan NISN Siswa...">
                        <button
                            class="bg-zinc-900 hover:bg-zinc-800 text-white px-6 py-3 rounded-xl font-medium transition-colors">
                            Cek
                        </button>
                    </div>

                    <div class="mt-8 flex items-center gap-4 text-sm text-zinc-500">
                        <div class="flex -space-x-2">
                            <div class="w-8 h-8 rounded-full bg-gray-200 border-2 border-white"></div>
                            <div class="w-8 h-8 rounded-full bg-gray-300 border-2 border-white"></div>
                            <div class="w-8 h-8 rounded-full bg-gray-400 border-2 border-white"></div>
                        </div>
                        <p>Platform Resmi <span class="font-bold text-zinc-900">Pembayaran Sekolah</span></p>
                    </div>
                </div>

                <div class="relative lg:h-[600px] w-full flex items-center justify-center lg:justify-end">
                    <!-- Abstract Composition -->
                    <div class="relative w-full max-w-lg aspect-square">
                        <div
                            class="absolute inset-0 bg-gradient-to-tr from-emerald-100/50 to-transparent rounded-full blur-3xl opacity-50">
                        </div>

                        <!-- Main Card -->
                        <div
                            class="absolute top-10 left-0 right-10 bottom-20 bg-zinc-900 rounded-3xl p-6 shadow-2xl rotate-[-2deg] border border-zinc-800 z-10 text-white">
                            <div class="flex justify-between items-center mb-6">
                                <div>
                                    <p class="text-zinc-400 text-xs uppercase tracking-wider">Total Tagihan</p>
                                    <h3 class="text-2xl font-bold">Rp 450.000</h3>
                                </div>
                                <div
                                    class="bg-emerald-500/20 text-emerald-400 px-3 py-1 rounded-full text-xs font-medium">
                                    Belum Lunas</div>
                            </div>
                            <div class="space-y-4">
                                <div class="bg-zinc-800/50 p-4 rounded-xl flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                            <line x1="2" y1="10" x2="22" y2="10"></line>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm">SPP Februari 2024</p>
                                        <p class="text-zinc-500 text-xs">Jatuh tempo 10 Feb</p>
                                    </div>
                                </div>
                                <div class="bg-zinc-800/50 p-4 rounded-xl flex items-center gap-3 opacity-60">
                                    <div
                                        class="w-10 h-10 rounded-full bg-zinc-700 flex items-center justify-center text-zinc-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-sm">SPP Januari 2024</p>
                                        <p class="text-zinc-500 text-xs">Lunas pada 05 Jan</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Card -->
                        <div class="absolute -bottom-4 -right-4 bg-white p-5 rounded-2xl shadow-xl border border-gray-100 z-20 w-64 animate-bounce hover:animate-none transition-all duration-300"
                            style="animation-duration: 3s;">
                            <div class="flex items-center gap-3">
                                <span class="flex h-3 w-3 relative">
                                    <span
                                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                                </span>
                                <p class="text-sm font-semibold text-zinc-900">Data Terverifikasi!</p>
                            </div>
                            <p class="text-xs text-zinc-500 mt-1 pl-6">Histori pembayaran tersimpan rapi & aman.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bento Grid Features -->
    <section id="fitur" class="py-24 bg-zinc-50">
        <div class="px-6 mx-auto max-w-7xl">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl font-bold tracking-tight text-zinc-900 sm:text-4xl mb-4">Fitur Pintar untuk Sekolah
                </h2>
                <p class="text-lg text-zinc-600">Kami merancang setiap detail untuk memudahkan staff tata usaha dan
                    orang tua siswa.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-[300px]">
                <!-- Item 1: Large -->
                <div
                    class="md:col-span-2 row-span-1 bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="relative z-10 max-w-sm">
                        <div
                            class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                </path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-zinc-900 mb-3">Notifikasi Otomatis</h3>
                        <p class="text-zinc-600">Sistem mengirim pengingat pembayaran ke WhatsApp wali murid secara
                            otomatis sebelum jatuh tempo, mengurangi tunggakan hingga 40%.</p>
                    </div>
                    <div
                        class="absolute right-0 bottom-0 md:w-1/2 h-full bg-gradient-to-l from-emerald-50 to-transparent">
                    </div>
                    <!-- Decorative Circle -->
                    <div
                        class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-500/5 rounded-full blur-3xl group-hover:bg-emerald-500/10 transition-colors">
                    </div>
                </div>

                <!-- Item 2 -->
                <div
                    class="bg-zinc-900 rounded-3xl p-8 shadow-sm hover:shadow-md transition-shadow text-white relative overflow-hidden">
                    <div class="relative z-10">
                        <div
                            class="w-12 h-12 rounded-xl bg-zinc-800 text-white flex items-center justify-center mb-6 border border-zinc-700">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Laporan Realtime</h3>
                        <p class="text-zinc-400 text-sm leading-relaxed">Pantau arus kas masuk harian, mingguan, hingga
                            bulanan dengan visualisasi grafik yang mudah dipahami.</p>
                    </div>
                </div>

                <!-- Item 3 -->
                <div
                    class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div
                        class="w-12 h-12 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-3">Keamanan Data</h3>
                    <p class="text-zinc-600 text-sm leading-relaxed">Data siswa dan transaksi dilindungi enkripsi
                        standar industri. Kami menjaga privasi sekolah Anda.</p>
                </div>

                <!-- Item 4: Large Wide -->
                <div
                    class="md:col-span-2 bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow flex flex-col md:flex-row items-center gap-8 group">
                    <div class="flex-1">
                        <div
                            class="w-12 h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-zinc-900 mb-3">Transparansi Data</h3>
                        <p class="text-zinc-600 mb-6">Orang tua dapat memantau rincian pembayaran secara detail dan
                            transparan. Lihat histori pembayaran dari bulan ke bulan tanpa perlu datang ke sekolah.</p>
                        <a href="#"
                            class="text-emerald-600 font-semibold hover:text-emerald-700 inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            Cek histori pembayaran
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                    <div class="w-full md:w-1/3">
                        <div class="bg-gray-50 rounded-2xl p-4 border border-gray-200">
                            <div class="flex items-center justify-between py-2 border-b border-gray-200">
                                <span class="text-xs font-bold text-zinc-500">Januari 2024</span>
                                <span
                                    class="text-xs font-medium text-emerald-600 bg-emerald-100 px-2 py-0.5 rounded-full">Lunas</span>
                            </div>
                            <div class="flex items-center justify-between py-2 border-b border-gray-200">
                                <span class="text-xs font-bold text-zinc-500">Februari 2024</span>
                                <span
                                    class="text-xs font-medium text-emerald-600 bg-emerald-100 px-2 py-0.5 rounded-full">Lunas</span>
                            </div>
                            <div class="flex items-center justify-between py-2 border-b border-gray-200">
                                <span class="text-xs font-bold text-zinc-500">Maret 2024</span>
                                <span
                                    class="text-xs font-medium text-red-600 bg-red-100 px-2 py-0.5 rounded-full">Belum</span>
                            </div>
                            <div class="flex items-center justify-between py-2">
                                <span class="text-xs font-bold text-zinc-500">April 2024</span>
                                <span
                                    class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">Coming
                                    Soon</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-zinc-900 text-white relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full">
            <div class="absolute top-0 right-0 w-1/2 h-full bg-zinc-800/30 skew-x-12"></div>
        </div>
        <div class="px-6 mx-auto max-w-4xl text-center relative z-10">
            <h2 class="text-3xl md:text-5xl font-bold mb-6 tracking-tight">Kemudahan Administrasi Sekolah</h2>
            <p class="text-zinc-400 text-lg mb-10 max-w-2xl mx-auto">Sistem pembayaran digital yang terintegrasi untuk
                mendukung operasional sekolah yang lebih efisien.</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('login') }}"
                    class="w-full sm:w-auto px-8 py-4 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl font-bold transition-all transform hover:-translate-y-1 shadow-lg shadow-emerald-900/50">
                    Mulai Sekarang
                </a>
                <a href="#"
                    class="w-full sm:w-auto px-8 py-4 bg-transparent border border-zinc-700 hover:bg-zinc-800 text-white rounded-xl font-bold transition-all">
                    Hubungi Sales
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-4">
        <div class="px-6 mx-auto max-w-7xl flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <img src="{{ asset('img/logo/sipesa_2.png') }}" class="w-30 object-contain" alt="Sipeesa Logo">
            </div>
            <p class="text-zinc-500 text-sm">© {{ date('Y') }} SIPESA | Siste Informasi Pembayaran SPP Sekolah. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="text-zinc-400 hover:text-emerald-600 transition-colors">
                    <span class="sr-only">Instagram</span>
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772 4.902 4.902 0 011.772-1.153c.636-.247 1.363-.416 2.427-.465 1.067-.047 1.407-.06 4.123-.06h.08zm-1.634 5.992a2.338 2.338 0 00-1.745 1.745 6.02 6.02 0 00-.07 1.258c0 .247.012.493.023.738a2.338 2.338 0 001.745 1.745 6.02 6.02 0 001.258.07c.247 0 .493-.012.738-.023a2.338 2.338 0 001.745-1.745 6.02 6.02 0 00.07-1.258c0-.247-.012-.493-.023-.738zM12 7c-2.761 0-5 2.239-5 5s2.239 5 5 5 5-2.239 5-5-2.239-5-5-5zM17 6a1 1 0 110 2 1 1 0 010-2z"
                            clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="#" class="text-zinc-400 hover:text-emerald-600 transition-colors">
                    <span class="sr-only">Twitter</span>
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                    </svg>
                </a>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
</body>

</html>
