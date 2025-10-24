@extends('layouts.app')

@section('title', 'Deva Laundry — Cuci Bersih, Wangi, dan Tepat Waktu!')

@section('content')
<!-- ✅ AOS & Animate CSS -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<style>
    :root {
        --navy: #0b1d3a;
        --navy-light: #132c57;
        --gold: #f5c542;
        --white: #ffffff;
        --gray: #e5e7eb;
        --transition: 0.6s ease;
    }

    body {
        background: linear-gradient(180deg, var(--white), #f8fafc);
        color: var(--navy);
        transition: background var(--transition), color var(--transition);
    }

    /* === Hero === */
    .hero {
        background: radial-gradient(circle at center, var(--navy-light), var(--navy));
        color: var(--white);
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: '';
        position: absolute;
        top: -200px;
        left: -200px;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(245, 197, 66, 0.15), transparent 70%);
        border-radius: 50%;
        filter: blur(100px);
        animation: moveGlow 10s ease-in-out infinite alternate;
    }

    @keyframes moveGlow {
        from { transform: translate(0, 0); }
        to { transform: translate(80px, 60px); }
    }

    /* === Cards === */
    .service-card {
        background: var(--white);
        border-radius: 1.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        overflow: hidden;
    }

    .service-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 12px 35px rgba(0,0,0,0.1);
    }

    .service-card img {
        transition: transform 0.5s ease;
    }

    .service-card:hover img {
        transform: scale(1.05);
    }

    /* === Buttons === */
    .btn-gold {
        background: linear-gradient(to right, #f9d976, #f39f23);
        color: var(--navy);
        font-weight: 700;
        border-radius: 9999px;
        padding: 0.75rem 1.75rem;
        transition: all 0.4s ease;
        box-shadow: 0 0 20px rgba(243, 159, 35, 0.3);
    }

    .btn-gold:hover {
        transform: scale(1.05);
        box-shadow: 0 0 30px rgba(243, 159, 35, 0.6);
    }

    /* === Testimonials === */
    .testimonial {
        background: var(--white);
        border-radius: 1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
    }

    .testimonial:hover {
        transform: scale(1.02);
    }
</style>

{{-- === HERO SECTION === --}}
<section class="hero min-h-[70vh] flex flex-col justify-center items-center text-center px-4 relative overflow-hidden">
    <h1 class="text-4xl md:text-6xl font-extrabold mb-4 drop-shadow-lg" data-aos="fade-up">
        Cuci Bersih, Wangi, & Tepat Waktu 
    </h1>
    <p class="text-lg md:text-xl mb-8 text-gray-200 max-w-2xl" data-aos="fade-up" data-aos-delay="150">
        Layanan laundry cepat, profesional, dan terpercaya. Bersih maksimal, harga terjangkau.
    </p>
    <div class="flex justify-center gap-4" data-aos="fade-up" data-aos-delay="300">
        <a href="{{ route('order.create') }}" class="btn-gold">
            Pesan Sekarang
        </a>
        <a href="https://wa.me/6285333634884?text=Halo%20Deva%20Laundry%20Saya%20ingin%20pesan"
           class="bg-green-500 text-white px-6 py-3 rounded-full font-semibold hover:bg-green-600 transition shadow-lg">
           Hubungi Kami
        </a>
    </div>
</section>

{{-- === SERVICES SECTION === --}}
<section class="py-20 bg-white text-center">
    <h2 class="text-3xl font-extrabold text-navy mb-10" data-aos="fade-up">Layanan Kami</h2>
    <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto px-6">
        @foreach($services as $service)
        <div class="service-card" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 150 }}">
            <img src="{{ $service->image ? asset('storage/'.$service->image) : asset('images/no-image.png') }}" alt="{{ $service->title }}" class="w-full h-52 object-cover">
            <div class="p-5 text-left">
                <h4 class="font-bold text-lg mb-1">{{ $service->title }}</h4>
                <p class="text-gray-600 mb-3">{{ Str::limit($service->description, 100) }}</p>
                <p class="text-blue-700 font-semibold text-lg">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-500">Estimasi: {{ $service->estimate_hours ?? '-' }} jam</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- === TESTIMONIALS === --}}
<section class="py-20 bg-gradient-to-b from-blue-50 to-white">
    <h3 class="text-3xl font-bold text-center mb-8" data-aos="fade-up">Testimoni Pelanggan</h3>
    <div class="grid md:grid-cols-2 gap-6 max-w-5xl mx-auto px-6">
        @forelse($testimonials as $t)
            <div class="testimonial p-6" data-aos="fade-right">
                <p class="italic text-gray-700 mb-3">“{{ $t->content }}”</p>
                <p class="font-semibold text-gray-900">— {{ $t->name }}</p>
            </div>
        @empty
            <p class="text-center text-gray-500 col-span-2">Belum ada testimoni pelanggan.</p>
        @endforelse
    </div>
</section>

{{-- === PROMO === --}}
<section class="py-16 bg-gradient-to-r from-yellow-100 via-yellow-50 to-yellow-100 text-center">
    <h3 class="text-2xl font-bold mb-2" data-aos="zoom-in">🎉 Promo Spesial Bulan Ini</h3>
    <p class="text-lg text-gray-700" data-aos="fade-up">Nikmati <strong>Diskon 15%</strong> untuk pelanggan baru!</p>
</section>

<script>
    AOS.init({ duration: 1000, once: true });
</script>
@endsection
