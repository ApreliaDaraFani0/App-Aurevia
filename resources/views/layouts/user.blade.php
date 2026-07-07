<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aurevia Mille Crepe</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-[#f8f4ef]">

    <!-- Navbar -->
    <nav class="bg-[#d9c8b4] shadow">

        <div class="max-w-7xl mx-auto flex justify-between items-center py-5 px-8">

            <div class="flex items-center gap-10">

                <h1 class="text-2xl font-bold text-[#6b4f3b]">
                    AUREVIA
                </h1>

                <div class="flex gap-8">

                    <a href="{{ route('home') }}">Beranda</a>

                    <a href="{{ route('menu') }}">Menu</a>

                    <a href="{{ route('keranjang.index') }}">Keranjang</a>

                    <a href="{{ route('pesanan.saya') }}">Pesanan Saya</a>

                </div>

            </div>

            <div>

                @auth
                    {{ Auth::user()->name }}
                @else
                    <a href="/login">Login</a>
                @endauth

            </div>

        </div>

    </nav>

    <main class="max-w-7xl mx-auto py-10">

        @yield('content')

    </main>

</body>
</html>