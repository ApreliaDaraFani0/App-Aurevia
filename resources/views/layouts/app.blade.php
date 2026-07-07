<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#eee4d7]">
        <div class="min-h-screen">

            <!-- ================= NAVBAR ================= -->
            <nav class="bg-[#b9aa98] shadow-md">
                <div class="max-w-7xl mx-auto px-6 h-24 flex items-center justify-between">

                    <!-- Logo & Menu -->
                    <div class="flex items-center gap-10">

                        <a href="{{ route('dashboard') }}">
                            <img src="{{ asset('images/logo.png') }}"
                                alt="Aurevia Logo"
                                class="w-28 object-contain">
                        </a>

                        <div class="flex gap-8 font-semibold text-[#5a1e1e]">

                            <a href="{{ route('dashboard') }}"
                                class="hover:text-black transition">
                                Dashboard
                            </a>

                            <a href="{{ route('users.index') }}"
                                class="hover:text-black transition">
                                Manajemen Pengguna
                            </a>

                            <a href="{{ route('produk.index') }}"
                                class="hover:text-black transition">
                                Produk
                            </a>

                            <a href="{{ route('pesanan.index') }}"
                                class="hover:text-black transition">
                                Pesanan
                            </a>

                        </div>

                    </div>

                    <!-- User -->
                    <div x-data="{ open:false }" class="relative">

                        <button
                            @click="open=!open"
                            class="bg-[#6b4f3b] text-white px-5 py-2 rounded-full shadow flex items-center gap-2">

                            {{ Auth::user()->name }}

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"/>
                            </svg>

                        </button>

                        <div
                            x-show="open"
                            @click.outside="open=false"
                            x-transition
                            class="absolute right-0 mt-3 w-44 bg-white rounded-lg shadow-lg overflow-hidden z-50">

                            <a
                                href="{{ route('profile.edit') }}"
                                class="block px-4 py-3 hover:bg-gray-100">

                                Profile

                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button
                                    class="w-full text-left px-4 py-3 text-red-600 hover:bg-gray-100">

                                    Logout

                                </button>

                            </form>

                        </div>

                    </div>

                </div>
            </nav>

           

            <!-- ================= CONTENT ================= -->

            <main class="max-w-7xl mx-auto p-6">

                <div class="bg-[#f5f5f5] rounded-2xl shadow-lg border border-gray-300 p-6 min-h-[600px]">

                    {{ $slot }}

                </div>

            </main>

        </div>

        </body>
        </html>