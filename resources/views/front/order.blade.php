@extends('layouts.app')

@section('title', 'Pesan Laundry - Deva Laundry')

@section('content')
<!-- AOS -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<section id="order-section"
    class="min-h-screen flex items-center justify-center bg-gradient-to-b from-blue-950 via-blue-900 to-blue-950 py-20 px-4 relative overflow-hidden">

    <!-- 🔵 Parallax Glow -->
    <div id="glow1" class="absolute top-1/4 left-1/3 w-80 h-80 bg-blue-300/10 rounded-full blur-3xl"></div>
    <div id="glow2" class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-cyan-300/10 rounded-full blur-3xl"></div>

    <!-- ✨ Partikel Bokeh -->
    <canvas id="bokehCanvas" class="absolute inset-0 w-full h-full"></canvas>

    <!-- 🧺 Form -->
    <div id="form-container"
        class="relative z-10 max-w-2xl w-full bg-white/15 backdrop-blur-2xl border border-white/20 rounded-3xl shadow-2xl p-8 md:p-10 text-white opacity-0 translate-y-12 transition-all duration-1000 ease-out">

        <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-8 tracking-tight text-white drop-shadow-lg">
            Form Pemesanan Laundry
        </h2>

        <form id="orderForm" action="{{ route('order.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block mb-2 font-semibold text-gray-200">Nama Lengkap</label>
                <input type="text" name="name" required
                    class="w-full rounded-lg bg-white/20 border border-white/30 p-3 text-white placeholder-gray-300 focus:ring-2 focus:ring-blue-400 transition"
                    placeholder="Masukkan nama Anda">
            </div>

            <div>
                <label class="block mb-2 font-semibold text-gray-200">Nomor Telepon / WhatsApp</label>
                <input type="text" name="phone" required
                    class="w-full rounded-lg bg-white/20 border border-white/30 p-3 text-white placeholder-gray-300 focus:ring-2 focus:ring-blue-400 transition"
                    placeholder="0812xxxxxxx">
            </div>

            <div>
                <label class="block mb-2 font-semibold text-gray-200">Email (Opsional)</label>
                <input type="email" name="email"
                    class="w-full rounded-lg bg-white/20 border border-white/30 p-3 text-white placeholder-gray-300 focus:ring-2 focus:ring-blue-400 transition"
                    placeholder="Email aktif (opsional)">
            </div>

            <div>
                <label class="block mb-2 font-semibold text-gray-200">Alamat Lengkap</label>
                <textarea name="address" rows="3" required
                    class="w-full rounded-lg bg-white/20 border border-white/30 p-3 text-white placeholder-gray-300 focus:ring-2 focus:ring-blue-400 transition"
                    placeholder="Masukkan alamat lengkap Anda"></textarea>
            </div>

            <div>
                <label class="block mb-2 font-semibold text-gray-200">Pilih Layanan</label>
                <select name="service_id" required
                    class="w-full rounded-lg bg-white/20 border border-white/30 p-3 text-white focus:ring-2 focus:ring-blue-400 transition">
                    @foreach($services as $s)
                        <option value="{{ $s->id }}" class="text-gray-900">
                            {{ $s->title }} — Rp {{ number_format($s->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-2 font-semibold text-gray-200">Jadwal Penjemputan</label>
                <input type="datetime-local" name="pickup_at"
                    class="w-full rounded-lg bg-white/20 border border-white/30 p-3 text-white focus:ring-2 focus:ring-blue-400 transition">
            </div>

            <div>
                <label class="block mb-2 font-semibold text-gray-200">Catatan Tambahan</label>
                <textarea name="notes" rows="3"
                    class="w-full rounded-lg bg-white/20 border border-white/30 p-3 text-white placeholder-gray-300 focus:ring-2 focus:ring-blue-400 transition"
                    placeholder="Catatan khusus (opsional)"></textarea>
            </div>

            <!-- Tombol Submit -->
            <div class="text-center pt-4">
                <button id="submitBtn" type="submit"
                    class="w-full py-3 bg-gradient-to-r from-blue-400 to-cyan-500 text-white font-bold rounded-full shadow-lg hover:shadow-[0_0_25px_#3b82f6] transition-all duration-500">
                    Kirim Pesanan 
                </button>
            </div>
        </form>

        <p class="mt-8 text-center text-gray-200">
            Atau hubungi kami via <a href="https://wa.me/6285333634884"
                class="text-blue-300 font-semibold hover:text-blue-200 transition">WhatsApp</a>
        </p>
    </div>
</section>

<style>
/* Animasi parallax glow */
#glow1, #glow2 {
    transition: transform 0.4s ease-out;
}

/* Animasi form slide-in */
#form-container.visible {
    opacity: 1;
    transform: translateY(0);
}

/* Bokeh Particles */
#bokehCanvas {
    pointer-events: none;
    z-index: 1;
}
</style>

<script>
AOS.init({ duration: 1000, once: true });

// 🎞️ Form slide-in saat halaman dibuka
window.addEventListener('load', () => {
    document.getElementById('form-container').classList.add('visible');
});

// 💫 Parallax glow mengikuti mouse
document.addEventListener('mousemove', (e) => {
    const glow1 = document.getElementById('glow1');
    const glow2 = document.getElementById('glow2');
    const x = (e.clientX / window.innerWidth - 0.5) * 30;
    const y = (e.clientY / window.innerHeight - 0.5) * 30;
    glow1.style.transform = `translate(${x}px, ${y}px)`;
    glow2.style.transform = `translate(${-x}px, ${-y}px)`;
});

// ✨ Partikel lembut (bokeh effect)
const canvas = document.getElementById('bokehCanvas');
const ctx = canvas.getContext('2d');
let particles = [];
function resizeCanvas() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener('resize', resizeCanvas);

for (let i = 0; i < 40; i++) {
    particles.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        r: Math.random() * 2 + 1,
        dx: (Math.random() - 0.5) * 0.3,
        dy: (Math.random() - 0.5) * 0.3
    });
}
function animate() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = 'rgba(255, 255, 255, 0.12)';
    particles.forEach(p => {
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fill();
        p.x += p.dx;
        p.y += p.dy;
        if (p.x < 0 || p.x > canvas.width) p.dx *= -1;
        if (p.y < 0 || p.y > canvas.height) p.dy *= -1;
    });
    requestAnimationFrame(animate);
}
animate();

// ⏳ Tombol loading + popup sukses
document.getElementById('orderForm').addEventListener('submit', function (e) {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '⏳ Mengirim...';
    setTimeout(() => {
        Swal.fire({
            icon: 'success',
            title: 'Pesanan Dikirim!',
            text: 'Terima kasih! Kami akan segera menghubungi Anda.',
            background: '#0f172a',
            color: '#fff',
            confirmButtonColor: '#3b82f6'
        });
        btn.innerHTML = 'Kirim Pesanan ';
        btn.disabled = false;
    }, 1500);
});
</script>
@endsection
