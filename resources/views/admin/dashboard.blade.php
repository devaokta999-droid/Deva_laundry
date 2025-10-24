<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Deva Laundry</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- 🌊 Navbar --}}
    <nav class="bg-blue-600 text-white p-4 flex justify-between items-center shadow-md">
        <h1 class="text-xl font-bold flex items-center gap-2">
            🧺 Deva Laundry Admin
        </h1>

        <div class="flex items-center gap-3">
            {{-- 🔙 Tombol Kembali ke Home --}}
            <a href="{{ route('home') }}" 
               class="flex items-center gap-2 bg-gradient-to-r from-blue-500 to-blue-400 hover:from-blue-600 hover:to-blue-500 text-white px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-300">
                Kembali <span class="hidden sm:inline">Kembali ke Home</span>
            </a>

            {{-- 🚪 Tombol Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-gray-100 transition font-semibold shadow-sm">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    {{-- 🧾 Konten utama --}}
    <main class="max-w-6xl mx-auto mt-10">
        <h2 class="text-3xl font-semibold text-gray-800 mb-6">
            Selamat Datang, Admin 👋
        </h2>

        <div class="grid md:grid-cols-3 gap-6">
            <a href="{{ route('admin.services.index') }}" 
               class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl hover:scale-[1.02] transition-all duration-300 border border-transparent hover:border-blue-200">
                <h3 class="text-xl font-bold text-blue-600 mb-2">🧴 Kelola Layanan</h3>
                <p class="text-gray-600">Tambah, edit, atau hapus layanan laundry kamu.</p>
            </a>

            <!--
            <a href="{{ route('admin.blog.create') }}" class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition">
                <h3 class="text-xl font-bold text-blue-600 mb-2">📰 Tambah Blog</h3>
                <p class="text-gray-600">Bagikan artikel atau berita tentang Deva Laundry.</p>
            </a>

            <a href="{{ route('admin.testimonial.create') }}" class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition">
                <h3 class="text-xl font-bold text-blue-600 mb-2">💬 Tambah Testimoni</h3>
                <p class="text-gray-600">Masukkan testimoni pelanggan yang puas.</p>
            </a>
            -->
        </div>
    </main>

</body>
</html>
