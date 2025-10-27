@extends('layouts.admin')

@section('content')
<style>
    /* 🌈 Tema MacOS Modern */
    body {
        background: linear-gradient(145deg, #f6f7fb, #e9ebf1);
        font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "Inter", sans-serif;
        color: #2e2e2e;
    }

    .mac-card {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(20px);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        padding: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
    }

    .mac-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.1);
    }

    h2 {
        font-weight: 700;
        color: #1d1d1f;
        font-size: 1.8rem;
        margin-bottom: 1.5rem;
        letter-spacing: -0.5px;
    }

    label {
        font-weight: 500;
        color: #333;
    }

    .form-control, .form-select {
        border-radius: 12px;
        border: 1px solid #dcdce0;
        background: rgba(255, 255, 255, 0.8);
        transition: 0.25s ease;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.04);
    }

    .form-control:focus, .form-select:focus {
        border-color: #007aff;
        box-shadow: 0 0 0 3px rgba(0,122,255,0.2);
        background: #fff;
    }

    /* Tombol */
    .btn-mac {
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        letter-spacing: -0.3px;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: linear-gradient(135deg, #007aff, #0051d4);
        border: none;
        color: #fff;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #005de7, #0041b3);
        transform: translateY(-1px);
    }

    .btn-secondary {
        background: linear-gradient(135deg, #e0e0e0, #cfcfcf);
        color: #333;
        border: none;
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #c8c8c8, #b5b5b5);
        transform: translateY(-1px);
    }

    .preview-img {
        border-radius: 12px;
        border: 1px solid rgba(0,0,0,0.1);
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .preview-img:hover {
        transform: scale(1.03);
    }

    .divider {
        height: 1px;
        background: rgba(0,0,0,0.08);
        margin: 1.5rem 0;
    }
</style>

<div class="container mt-5 mb-5">
    <div class="mac-card">
        <h2>Edit Layanan</h2>
        <div class="divider"></div>

        <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div class="mb-3">
                <label class="form-label">Judul Layanan</label>
                <input type="text" name="title" value="{{ old('title', $service->title) }}" class="form-control" required>
            </div>

            {{-- Kategori --}}
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" {{ $service->category == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $service->description) }}</textarea>
            </div>

            {{-- Estimasi --}}
            <div class="mb-3">
                <label class="form-label">Estimasi Waktu (Jam)</label>
                <input type="number" name="estimate_hours" value="{{ old('estimate_hours', $service->estimate_hours) }}" class="form-control" min="0">
            </div>

            {{-- Harga --}}
            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $service->price) }}" class="form-control" min="0">
            </div>

            {{-- Gambar --}}
            <div class="mb-3">
                <label class="form-label">Gambar (Opsional)</label>
                <input type="file" name="image" class="form-control">
                
                @if ($service->image)
                    <div class="mt-3">
                        <p class="mb-2 fw-semibold">Gambar Saat Ini:</p>
                        <img src="{{ asset('storage/' . $service->image) }}" alt="Gambar Layanan" width="180" class="preview-img">
                    </div>
                @endif
            </div>

            {{-- Tombol --}}
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-mac">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary btn-mac">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
