@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Tambah Layanan Baru</h2>

    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- 🏷️ Judul Layanan --}}
        <div class="mb-3">
            <label class="form-label">Judul Layanan</label>
            <input type="text" name="title" class="form-control" placeholder="Contoh: Laundry Kiloan" required>
        </div>

        {{-- 🧩 Kategori Baru --}}
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="category" class="form-control" placeholder="Contoh: Laundry, Sepatu, Setrika" required>
            <small class="text-muted">Isi kategori baru sesuai jenis layanan.</small>
        </div>

        {{-- 🕒 Estimasi Waktu --}}
        <div class="mb-3">
            <label class="form-label">Estimasi Waktu (Jam)</label>
            <input type="number" name="estimate_hours" class="form-control" min="1" placeholder="Contoh: 24">
        </div>

        {{-- 📝 Deskripsi --}}
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Tuliskan detail layanan..." required></textarea>
        </div>

        {{-- 💰 Harga --}}
        <div class="mb-3">
            <label class="form-label">Harga (Rp)</label>
            <input type="number" name="price" class="form-control" min="0" placeholder="Contoh: 10000" required>
        </div>

        {{-- 🖼️ Gambar --}}
        <div class="mb-3">
            <label class="form-label">Gambar (opsional)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <small class="text-muted">Format: JPG, PNG, atau JPEG — Maksimal 2MB</small>
        </div>

        {{-- 🔘 Tombol Aksi --}}
        <button type="submit" class="btn btn-primary">💾 Simpan</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">↩️ Kembali</a>
    </form>
</div>
@endsection
