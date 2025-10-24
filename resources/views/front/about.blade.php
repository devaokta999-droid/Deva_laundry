@extends('layouts.app')

@section('title', 'Tentang Kami - Deva Laundry')

@section('content')
<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<section class="relative overflow-hidden bg-gradient-to-br from-blue-900 via-blue-950 to-gray-900 text-white py-20">
    <!-- Background Gradient Circles -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-yellow-500/10 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-0 right-0 w-[30rem] h-[30rem] bg-blue-700/20 rounded-full blur-3xl animate-pulse delay-2000"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 lg:px-12 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-6 tracking-tight" data-aos="fade-down">
            Tentang <span class="text-yellow-400">Deva Laundry</span>
        </h1>
        <p class="text-gray-300 max-w-2xl mx-auto text-lg leading-relaxed mb-12" data-aos="fade-up">
            Kami hadir sejak <strong>2014</strong> sebagai solusi modern untuk kebutuhan laundry harian Anda — 
            menghadirkan pengalaman <em>“Cuci Bersih, Wangi, dan Tepat Waktu!”</em> setiap saat.
        </p>

        <!-- Image Section -->
        <div class="relative mx-auto max-w-3xl group" data-aos="zoom-in">
            <div class="absolute inset-0 bg-yellow-400/20 rounded-2xl blur-2xl group-hover:blur-3xl transition-all duration-500"></div>
            <img src="{{ asset('images/devalaundry.jpg') }}" alt="Tentang Deva Laundry"
                class="relative rounded-2xl shadow-2xl w-full transform hover:scale-[1.02] transition duration-500">
        </div>

        <!-- Info Cards -->
        <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-blue-950/60 backdrop-blur-lg border border-yellow-400/30 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 p-8"
                data-aos="fade-up" data-aos-delay="100">
                <div class="text-yellow-400 text-4xl mb-4">🧺</div>
                <h3 class="text-xl font-semibold mb-2">Kualitas Premium</h3>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Menggunakan mesin cuci berteknologi modern dan detergen ramah lingkungan untuk hasil terbaik.
                </p>
            </div>

            <div class="bg-blue-950/60 backdrop-blur-lg border border-yellow-400/30 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 p-8"
                data-aos="fade-up" data-aos-delay="200">
                <div class="text-yellow-400 text-4xl mb-4">⏱️</div>
                <h3 class="text-xl font-semibold mb-2">Tepat Waktu</h3>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Kami menghargai waktu Anda dengan sistem penjadwalan dan pengantaran tepat waktu.
                </p>
            </div>

            <div class="bg-blue-950/60 backdrop-blur-lg border border-yellow-400/30 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 p-8"
                data-aos="fade-up" data-aos-delay="300">
                <div class="text-yellow-400 text-4xl mb-4">🤝</div>
                <h3 class="text-xl font-semibold mb-2">Pelayanan Ramah</h3>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Tim kami dilatih untuk memberikan layanan cepat, sopan, dan penuh perhatian kepada pelanggan.
                </p>
            </div>
        </div>

        <!-- Visi & Misi Section -->
        <div class="mt-24 bg-blue-950/70 backdrop-blur-xl rounded-2xl p-10 shadow-xl max-w-4xl mx-auto text-left border border-yellow-400/20"
            data-aos="fade-right">
            <h2 class="text-2xl font-bold text-yellow-400 mb-4">🌟 Visi & Misi</h2>
            <div class="text-gray-300 leading-relaxed space-y-4">
                <p><strong>Visi:</strong> Menjadi layanan laundry terbaik dan terpercaya di Bali.</p>
                <p><strong>Misi:</strong></p>
                <ul class="list-disc list-inside space-y-1">
                    <li>Memberikan kemudahan dan kenyamanan pelanggan.</li>
                    <li>Mengutamakan kebersihan dan kualitas hasil laundry.</li>
                    <li>Menjaga kecepatan serta ketepatan waktu layanan.</li>
                </ul>
            </div>
        </div>

        <!-- Google Maps -->
        <div class="mt-20 max-w-5xl mx-auto" data-aos="fade-up">
            <h2 class="text-2xl font-bold text-yellow-400 mb-4">📍 Lokasi Kami</h2>
            <p class="text-gray-300 mb-6">Kunjungi outlet Deva Laundry langsung di lokasi kami berikut:</p>
            <div class="w-full h-[400px] rounded-2xl overflow-hidden shadow-2xl border border-yellow-400/30">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d218.03684068961985!2d115.16735683126687!3d-8.513291447735934!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd23b6ad9306f77%3A0x864fe1c076fac689!2sDeva%20Laundry!5e1!3m2!1sid!2sus!4v1761221266624!5m2!1sid!2sus"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>

            <!-- Tombol Buka di Google Maps -->
            <div class="mt-8" data-aos="zoom-in">
                <a href="https://maps.app.goo.gl/fhsz48fdHACTrLQ2A" target="_blank"
                   class="inline-flex items-center gap-2 px-6 py-3 text-lg font-semibold text-white-300 border border-white-400/50 rounded-full
                          transition-all duration-500 hover:bg-white-400 hover:text-blue-900 hover:shadow-[0_0_25px_#facc15] focus:ring-2 focus:ring-white-400 focus:outline-none">
                    🧭 Buka di Google Maps
                </a>
            </div>
        </div>
    </div>
</section>

<script>
    AOS.init({
        duration: 1000,
        once: true,
        easing: 'ease-in-out'
    });
</script>
@endsection
