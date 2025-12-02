<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - SIPAKU</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">
    <div class="flex min-h-screen">
        <!-- Left Side - Branding -->
        <div
            class="relative hidden overflow-hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute bg-white rounded-full -top-40 -right-40 w-80 h-80"></div>
                <div class="absolute bg-white rounded-full top-1/2 -left-20 w-72 h-72"></div>
                <div class="absolute bg-white rounded-full bottom-20 right-1/3 w-60 h-60"></div>
            </div>

            <!-- Content -->
            <div class="relative z-10 flex flex-col justify-center px-16 text-white">
                <div class="mb-8">
                    <h1 class="mb-4 text-5xl font-bold">SIPAKU</h1>
                    <div class="w-20 h-1 mb-6 bg-white rounded-full"></div>
                    <p class="mb-2 text-xl font-light">Sistem Informasi Penentuan</p>
                    <p class="mb-2 text-xl font-light">Alternatif UKT</p>
                    <p class="text-xl font-light">Mahasiswa</p>
                </div>

                <div class="mt-8 space-y-4">
                    <div class="flex items-start space-x-3">
                        <svg class="flex-shrink-0 w-6 h-6 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <p class="text-lg">Metode AHP & SAW untuk seleksi akurat</p>
                    </div>
                    <div class="flex items-start space-x-3">
                        <svg class="flex-shrink-0 w-6 h-6 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <p class="text-lg">Pengelolaan data mahasiswa terintegrasi</p>
                    </div>
                    <div class="flex items-start space-x-3">
                        <svg class="flex-shrink-0 w-6 h-6 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <p class="text-lg">Laporan lengkap dan mudah diakses</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="flex items-center justify-center w-full p-8 lg:w-1/2 bg-gray-50">
            <div class="w-full max-w-md">
                <!-- Logo Mobile -->
                <div class="mb-8 text-center lg:hidden">
                    <h1 class="mb-2 text-4xl font-bold text-blue-600">SIPAKU</h1>
                    <p class="text-gray-600">Sistem Informasi Penentuan Alternatif UKT</p>
                </div>

                <!-- Login Card -->
                <div class="p-8 bg-white shadow-xl rounded-2xl">
                    <div class="mb-8 text-center">
                        <div class="flex justify-center mb-2">
                            <img src="{{ asset('logo.png') }}" alt="SIPAKU Logo" class="object-contain w-40 h-40 ">
                        </div>
                        <h2 class="mb-2 text-3xl font-bold text-gray-800">Selamat Datang!</h2>
                        <p class="text-gray-600">Silakan login untuk melanjutkan</p>
                    </div>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="p-4 mb-4 text-sm text-green-700 border border-green-200 rounded-lg bg-green-50">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="block mb-2 text-sm font-medium text-gray-700">
                                Email Address
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                    </svg>
                                </div>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                    autofocus autocomplete="username"
                                    class="block w-full py-3 pl-10 pr-3 transition duration-150 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="nama@email.com">
                            </div>
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block mb-2 text-sm font-medium text-gray-700">
                                Password
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <input id="password" type="password" name="password" required
                                    autocomplete="current-password"
                                    class="block w-full py-3 pl-10 pr-3 transition duration-150 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Masukkan password">
                            </div>
                            @error('password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <input type="checkbox" name="remember"
                                    class="text-blue-600 border-gray-300 rounded shadow-sm focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <!-- Login Button -->
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transform transition duration-150 hover:scale-[1.02]">
                            Masuk ke Dashboard
                        </button>
                    </form>

                    <!-- Footer -->
                    <div class="mt-6 text-sm text-center text-gray-600">
                        <p>&copy; {{ date('Y') }} SIPAKU. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
