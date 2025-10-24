@extends('layouts.app')

@section('title', 'Login Admin - Deva Laundry')

@section('content')
<!-- AOS untuk animasi scroll -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<style>
    :root {
        --navy: #0b1d3a;
        --navy-light: #102a54;
        --white: #ffffff;
        --gold: #f5c542;
        --gray: #f3f4f6;
    }

    body {
        background: linear-gradient(135deg, var(--navy), var(--navy-light));
        font-family: 'Poppins', sans-serif;
        color: var(--navy);
    }

    /* === Animasi Glow Parallax === */
    .glow-bg {
        position: absolute;
        width: 800px;
        height: 800px;
        top: -150px;
        right: -150px;
        background: radial-gradient(circle, rgba(245,197,66,0.15), transparent 70%);
        border-radius: 50%;
        filter: blur(80px);
        animation: moveGlow 12s ease-in-out infinite alternate;
    }
    @keyframes moveGlow {
        from { transform: translate(0, 0); }
        to { transform: translate(-80px, 60px); }
    }

    /* === Card Login === */
    .login-card {
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(10px);
        border-radius: 1.5rem;
        box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        transition: all 0.5s ease;
        overflow: hidden;
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 60px rgba(0,0,0,0.2);
    }

    /* === Tombol === */
    .btn-navy {
        background: linear-gradient(to right, var(--navy), var(--navy-light));
        color: var(--white);
        font-weight: 600;
        border-radius: 9999px;
        padding: 0.75rem 1.5rem;
        transition: all 0.4s ease;
        box-shadow: 0 0 15px rgba(11,29,58,0.3);
    }

    .btn-navy:hover {
        background: linear-gradient(to right, #132d5b, #1e3a8a);
        transform: scale(1.05);
        box-shadow: 0 0 25px rgba(11,29,58,0.5);
    }

    /* === Label dan Input === */
    label {
        font-weight: 600;
        color: var(--navy);
    }

    input {
        transition: all 0.3s ease;
    }

    input:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(245,197,66,0.2);
    }

    /* === Link === */
    a {
        transition: color 0.3s ease;
    }

    a:hover {
        color: var(--gold);
    }
</style>

<div class="relative flex justify-center items-center min-h-screen overflow-hidden">
    <div class="glow-bg"></div>

    <div class="login-card w-full max-w-md p-8" data-aos="zoom-in">
        <h2 class="text-3xl font-bold text-center text-[var(--navy)] mb-6">
            🔐 Login Admin <span class="text-[var(--gold)]">Deva Laundry</span>
        </h2>

        {{-- Pesan sukses / error --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4" data-aos="fade-right">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4" data-aos="fade-right">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" data-aos="fade-up" data-aos-delay="150">
            @csrf
            <div class="mb-4">
                <label for="email" class="block mb-1">Email</label>
                <input type="email" name="email" id="email"
                       class="w-full border border-gray-300 rounded-lg p-3 focus:ring focus:ring-yellow-300"
                       required autofocus placeholder="Masukkan email Anda">
            </div>

            <div class="mb-6">
                <label for="password" class="block mb-1">Password</label>
                <input type="password" name="password" id="password"
                       class="w-full border border-gray-300 rounded-lg p-3 focus:ring focus:ring-yellow-300"
                       required placeholder="Masukkan password Anda">
            </div>

            <button type="submit" class="w-full btn-navy py-3">
                Masuk Sekarang 
            </button>
        </form>

        <p class="text-center mt-6 text-[var(--navy-light)]">
            <a href="{{ route('home') }}" class="hover:text-[var(--gold)] transition">← Kembali ke Beranda</a>
        </p>
    </div>
</div>

<script>
    AOS.init({ duration: 1000, once: true });
</script>
@endsection
