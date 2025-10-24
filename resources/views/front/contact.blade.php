@extends('layouts.app')

@section('title', 'Hubungi Kami - Deva Laundry')

@section('content')
<!-- AOS Animations -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<style>
    :root {
        --blue-light: #f2f8ff;
        --blue-soft: #bde0fe;
        --blue-main: #3b82f6;
        --blue-dark: #1e40af;
        --gray-text: #475569;
        --white: #ffffff;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: url('https://i.pinimg.com/736x/2d/55/68/2d55680a93a1f551e9b52bedf09fb352.jpg') no-repeat center center fixed;
        background-size: cover;
        animation: bgFade 20s ease-in-out infinite alternate;
        overflow-x: hidden;
    }

    @keyframes bgFade {
        0% { filter: brightness(1); }
        50% { filter: brightness(1.1); }
        100% { filter: brightness(1); }
    }

    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    @keyframes iconPulse {
        0% { transform: scale(1); filter: drop-shadow(0 0 0 rgba(59, 130, 246, 0)); }
        50% { transform: scale(1.15); filter: drop-shadow(0 0 10px rgba(59, 130, 246, 0.4)); }
        100% { transform: scale(1); filter: drop-shadow(0 0 0 rgba(59, 130, 246, 0)); }
    }

    .icon-animate {
        animation: iconPulse 2.8s ease-in-out infinite;
        transition: transform 0.3s ease;
    }

    .icon-animate:hover {
        transform: scale(1.2) rotate(5deg);
    }

    .contact-section {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(8px);
        position: relative;
        z-index: 1;
    }

    .contact-card {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 1.25rem;
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 25px rgba(59, 130, 246, 0.12);
        border: 1px solid rgba(59, 130, 246, 0.1);
        transition: all 0.4s ease;
        transform-style: preserve-3d;
    }

    .contact-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 35px rgba(59, 130, 246, 0.25);
    }

    h1, h2 {
        font-weight: 700;
    }

    .highlight {
        color: var(--blue-main);
    }

    iframe {
        border-radius: 1rem;
        transition: all 0.5s ease;
        box-shadow: 0px 4px 20px rgba(59, 130, 246, 0.25);
        border: 2px solid rgba(59, 130, 246, 0.1);
    }

    iframe:hover {
        box-shadow: 0px 0px 25px rgba(59, 130, 246, 0.45);
        transform: scale(1.02);
    }

    /* 🔵 Semua tombol biru-main */
    .btn-primary {
        background: var(--blue-main);
        color: white;
        padding: 0.8rem 1.7rem;
        border-radius: 9999px;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-primary:hover {
        background: var(--blue-dark);
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(30, 64, 175, 0.4);
    }

    .btn-icon {
        width: 26px;
        height: 26px;
        animation: iconPulse 3s infinite ease-in-out;
    }

    .social-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        color: var(--blue-main);
        transition: all 0.3s ease;
        background: rgba(59, 130, 246, 0.05);
        padding: 0.7rem 1.2rem;
        border-radius: 0.75rem;
    }

    .social-link:hover {
        background: var(--blue-main);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    }

    .btn-group {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .location-wrapper {
        background: linear-gradient(145deg, rgba(240, 248, 255, 0.95), rgba(255, 255, 255, 0.9));
        border-radius: 1.25rem;
        padding: 1.5rem;
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.25);
        transition: all 0.4s ease;
    }

    .location-wrapper:hover {
        box-shadow: 0 15px 35px rgba(59, 130, 246, 0.45);
        transform: translateY(-5px);
    }
</style>

<section class="py-20 contact-section text-center">
    <div data-aos="fade-up" data-aos-delay="100">
        <h1 class="text-4xl md:text-5xl font-extrabold text-[var(--blue-dark)] mb-4">
            Hubungi <span class="highlight">Deva Laundry</span>
        </h1>
        <p class="text-[var(--gray-text)] mb-12 text-lg max-w-2xl mx-auto">
            Cepat, bersih, dan wangi segar — kami siap membantu kebutuhan laundry Anda setiap hari!
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 max-w-6xl mx-auto px-6">
        <!-- Info Kontak -->
        <div class="contact-card p-8 text-left" data-aos="fade-right">
            <h2 class="text-2xl font-bold text-[var(--blue-dark)] mb-6 border-b-2 border-[var(--blue-soft)] pb-2">
                📞 Kontak Kami
            </h2>

            <div class="space-y-4 text-[var(--gray-text)]">
                <p><strong>Alamat:</strong> Jl. Wisnu Marga No.Belayu, Peken, Kec. Marga, Kabupaten Tabanan, Bali 82181, Indonesia di barat SMK Negeri 2 Tabanan</p>
                <p><strong>Telepon:</strong> <a href="tel:6285333634884" class="text-[var(--blue-dark)] hover:underline">0853-33363-4884</a></p>
                <p><strong>Email:</strong> <a href="mailto:devalaundry@gmail.com" class="text-[var(--blue-dark)] hover:underline">devalaundry@gmail.com</a></p>
                <p><strong>Nomor Rekening:</strong><br><span class="text-[var(--blue-dark)] font-medium">BCA - 1234567890 (a.n. Deva Laundry)</span></p>
            </div>

            <h2 class="text-2xl font-bold text-[var(--blue-dark)] mt-10 mb-4 border-b-2 border-[var(--blue-soft)] pb-2">
                🌐 Media Sosial
            </h2>

            <div class="flex flex-col sm:flex-row sm:space-x-6 space-y-4 sm:space-y-0 mt-4">
                <a href="https://www.instagram.com/devasptr_?igsh=OWl5d28xbm11N3dn" target="_blank" class="social-link">
                    Instagram
                </a>
                <a href="https://www.tiktok.com/@devaja._?is_from_webapp=1&sender_device=pc" target="_blank" class="social-link">
                    TikTok
                </a>
            </div>

            <div class="mt-10 btn-group" data-aos="fade-up" data-aos-delay="200">
                <a href="https://wa.me/6285333634884" target="_blank" class="btn-primary">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" class="btn-icon icon-animate">
                    Chat via WhatsApp
                </a>

                <a href="mailto:devalaundry@gmail.com" target="_blank" class="btn-primary">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/4/4e/Mail_%28iOS%29.svg" alt="Email" class="btn-icon icon-animate">
                    Chat via Email
                </a>
            </div>
        </div>

        <!-- Lokasi Kami -->
        <div class="contact-card overflow-hidden" data-aos="fade-left">
            <div class="location-wrapper">
                <h2 class="text-2xl font-bold text-[var(--blue-dark)] mb-4 border-b-2 border-[var(--blue-soft)] pb-2">
                    📍 Lokasi Kami
                </h2>

                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d218.03684068961985!2d115.16735683126687!3d-8.513291447735934!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd23b6ad9306f77%3A0x864fe1c076fac689!2sDeva%20Laundry!5e1!3m2!1sid!2sus!4v1761221266624!5m2!1sid!2sus" 
                    width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy"></iframe>

                <div class="mt-6 text-center">
                    <a href="https://maps.app.goo.gl/YXzfPgULZowAzn3f8" target="_blank" class="btn-primary">
                        <img src="https://i.pinimg.com/1200x/a9/f0/c4/a9f0c4487850f2bb9b0a8f86fcc96dfd.jpg" alt="Google Maps" class="btn-icon icon-animate">
                        Buka di Google Maps
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
AOS.init({
    duration: 1000,
    once: true,
    easing: 'ease-in-out',
});
</script>
@endsection
