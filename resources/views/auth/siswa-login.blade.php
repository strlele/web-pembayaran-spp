<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa | SPP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="h-full">
    <div class="flex min-h-full flex-1">
        <!-- Login Form Section -->
        <div class="flex flex-1 flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                <div>
                    <div class="flex items-center gap-2 text-emerald-600">
                        <i class="bi bi-mortarboard-fill text-3xl"></i>
                        <span class="text-2xl font-bold tracking-tight text-slate-900">SPP App</span>
                    </div>
                    <h2 class="mt-8 text-2xl font-bold leading-9 tracking-tight text-slate-900">
                        Masuk sebagai Siswa
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Cek tagihan dan riwayat pembayaran SPP Anda.
                    </p>
                </div>

                <div class="mt-10">
                    <form action="{{ route('siswa.login.perform') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label for="nama" class="block text-sm font-medium leading-6 text-slate-900">Nama Lengkap</label>
                            <div class="mt-2 relative">
                                <input id="nama" name="nama" type="text" autocomplete="name" required autofocus value="{{ old('nama') }}"
                                    placeholder="Masukkan nama lengkap"
                                    class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-emerald-600 sm:text-sm sm:leading-6">
                                @error('nama')
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <i class="bi bi-exclamation-circle text-rose-500"></i>
                                </div>
                                @enderror
                            </div>
                            @error('nama')
                            <p class="mt-2 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="nisn" class="block text-sm font-medium leading-6 text-slate-900">NISN</label>
                            <div class="mt-2 relative">
                                <input id="nisn" name="nisn" type="text" inputmode="numeric" required value="{{ old('nisn') }}"
                                    placeholder="Nomor Induk Siswa Nasional"
                                    class="block w-full rounded-md border-0 py-1.5 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-emerald-600 sm:text-sm sm:leading-6">
                                @error('nisn')
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <i class="bi bi-exclamation-circle text-rose-500"></i>
                                </div>
                                @enderror
                            </div>
                            @error('nisn')
                            <p class="mt-2 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input id="remember-me" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                                <label for="remember-me" class="ml-2 block text-sm leading-6 text-slate-700">Ingat saya</label>
                            </div>

                            {{-- Role Switch Button --}}
                            <div class="text-sm leading-6">
                                <a href="{{ route('login') }}" class="font-semibold text-emerald-600 hover:text-emerald-500 transition-colors">
                                    Masuk sebagai Petugas &rarr;
                                </a>
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="flex w-full justify-center rounded-md bg-emerald-600 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-emerald-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 transition-all">
                                Masuk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Decorative Image Section -->
        <div class="relative hidden w-0 flex-1 lg:block">
            <div class="absolute inset-0 h-full w-full bg-slate-900">
                <div class="absolute inset-0 bg-gradient-to-bl from-emerald-600 to-slate-900 opacity-90 mix-blend-multiply"></div>
                <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=3540&q=80')] bg-cover bg-center mix-blend-overlay"></div>
                
                <div class="absolute inset-0 flex flex-col justify-center items-center text-white p-12">
                    <h1 class="text-4xl font-bold tracking-tight mb-4 text-center">Portal Siswa</h1>
                    <p class="text-lg text-emerald-100 text-center max-w-xl">
                        Pantau status pembayaran dan administrasi sekolah Anda di satu tempat.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
