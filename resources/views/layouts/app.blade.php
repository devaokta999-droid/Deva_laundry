<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Deva Laundry')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">
    {{-- ===========================
         🌐 HEADER / NAVBAR
    ============================ --}}
    <header class="bg-blue-700 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">
                <a href="{{ route('home') }}" class="hover:text-yellow-300 transition">
                    Deva Laundry
                </a>
            </h1>

            {{-- ===========================
                 📍 NAVIGATION LINKS
            ============================ --}}
            <nav class="space-x-4 text-sm md:text-base flex items-center">
                <a href="{{ route('home') }}" class="hover:underline">Home</a>
                <a href="{{ route('about') }}" class="hover:underline">Tentang</a>
                <a href="{{ route('services') }}" class="hover:underline">Layanan</a>
                <a href="{{ route('order.create') }}" class="hover:underline">Pesan</a>
                <a href="{{ route('contact') }}" class="hover:underline">Kontak</a>

                {{-- ===========================
                     🔐 LOGIN / LOGOUT BUTTON
                ============================ --}}
                @php
                    $isAdmin = session('is_admin');
                @endphp

                @if($isAdmin)
                    <form action="{{ route('logout') }}" method="POST" class="inline ml-4">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="ml-4 bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
                        Login
                    </a>
                @endif
            </nav>
        </div>
    </header>

    {{-- ===========================
         📄 MAIN CONTENT
    ============================ --}}
    <main class="container mx-auto py-10 flex-1 px-4">
        @yield('content')
    </main>

    {{-- ===========================
         ⚡ FOOTER
    ============================ --}}
    <footer class="bg-blue-900 text-white text-center p-4 mt-auto">
        <p>© {{ date('Y') }} Deva Laundry — Cuci Bersih, Wangi, dan Tepat Waktu!</p>
        <p class="text-sm opacity-75">Gratis antar jemput • Pembayaran Cash & Transfer</p>
    </footer>
</body>
</html>
