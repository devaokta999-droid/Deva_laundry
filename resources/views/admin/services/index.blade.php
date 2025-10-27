@extends('layouts.admin')

@section('title', 'Daftar Layanan - Deva Laundry')

@section('content')
<style>
    /* 🌈 Tema Premium iOS */
    :root {
        --primary: #007aff;
        --primary-light: #eaf2ff;
        --accent: #2563eb;
        --bg-glass: rgba(255, 255, 255, 0.65);
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --shadow: 0 8px 30px rgba(0, 122, 255, 0.15);
        --radius: 1.25rem;
    }

    body {
        background: linear-gradient(145deg, #f6faff, #e3f2ff);
        font-family: 'SF Pro Display', 'Poppins', sans-serif;
        min-height: 100vh;
        color: var(--text-dark);
    }

    h2 {
        font-weight: 700;
        background: linear-gradient(90deg, #007aff, #1e40af);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: -0.5px;
    }

    /* 🔹 Kartu iOS-style */
    .card {
        background: var(--bg-glass);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        backdrop-filter: blur(12px);
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 12px 40px rgba(0, 122, 255, 0.25);
        transform: translateY(-3px);
    }

    /* 🧊 Tombol iOS */
    .btn {
        border-radius: 9999px !important;
        font-weight: 500;
        transition: all 0.25s ease;
        box-shadow: 0 4px 14px rgba(0, 122, 255, 0.25);
        position: relative;
        overflow: hidden;
    }

    .btn-primary {
        background: var(--primary);
        border: none;
        color: white;
    }

    .btn-primary:hover {
        background: var(--accent);
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(37, 99, 235, 0.3);
    }

    .btn-secondary {
        background: #f1f5f9;
        color: var(--text-dark);
        border: none;
    }

    .btn-secondary:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
    }

    /* ✨ Efek Lampu Denyut Premium */
    @keyframes pulseGlow {
        0% {
            box-shadow: 0 0 0 rgba(0, 122, 255, 0);
        }
        50% {
            box-shadow: 0 0 25px rgba(0, 122, 255, 0.45), 0 0 50px rgba(0, 122, 255, 0.25);
        }
        100% {
            box-shadow: 0 0 0 rgba(0, 122, 255, 0);
        }
    }

    .btn-glow {
        animation: pulseGlow 2.8s ease-in-out infinite;
    }

    .table {
        border-radius: var(--radius);
        overflow: hidden;
    }

    .table thead {
        background: linear-gradient(90deg, #007aff, #2563eb);
        color: white;
        font-weight: 600;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: rgba(0, 122, 255, 0.05);
        transform: scale(1.005);
    }

    .alert {
        border-radius: var(--radius);
        font-weight: 500;
    }

    .pagination .page-item.active .page-link {
        background: var(--primary);
        border-color: var(--primary);
    }

    .pagination .page-link {
        border-radius: 50% !important;
        color: var(--text-dark);
    }

    /* ✨ Animasi halus muncul */
    @keyframes fadeSlide {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-slide {
        animation: fadeSlide 0.6s ease forwards;
    }

    /* 📱 Responsif */
    @media (max-width: 768px) {
        h2 {
            font-size: 1.5rem;
        }
        .btn {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }
    }
</style>

<div class="container py-5 animate-fade-slide">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 Daftar Layanan</h2>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary me-2">
                <i class="bi bi-arrow-left-circle me-1"></i> Kembali
            </a>
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-glow">
                <i class="bi bi-plus-circle me-1"></i> Tambah Layanan
            </a>
        </div>
    </div>

    {{-- ✅ Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success shadow-sm animate-fade-slide">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger shadow-sm animate-fade-slide">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        </div>
    @endif

    {{-- 📦 Tabel --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle text-center mb-0">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Layanan</th>
                            <th>Kategori</th>
                            <th>Estimasi (Jam)</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $service)
                            <tr>
                                <td>
                                    @if ($service->image)
                                        <img src="{{ asset('storage/' . $service->image) }}" 
                                            class="rounded shadow-sm" width="70" height="70"
                                            style="object-fit: cover;">
                                    @else
                                        <span class="text-muted fst-italic">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $service->title }}</td>
                                <td>{{ $service->category ?? '-' }}</td>
                                <td>{{ $service->estimate_hours ?? '-' }}</td>
                                <td class="text-start">{{ Str::limit($service->description, 60) }}</td>
                                <td class="fw-semibold text-primary">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('admin.services.edit', $service->id) }}" 
                                       class="btn btn-sm btn-warning btn-glow me-1">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.services.destroy', $service->id) }}" 
                                          method="POST" class="d-inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus layanan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger btn-glow">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-muted py-4">Belum ada layanan tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3 d-flex justify-content-center">
                {{ $services->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
