@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Layanan</h2>

    <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Judul layanan --}}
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

        {{-- Estimasi Waktu --}}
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
                <div class="mt-2">
                    <p>Gambar Saat Ini:</p>
                    <img src="{{ asset('storage/' . $service->image) }}" alt="Gambar Layanan" width="150" class="rounded shadow">
                </div>
            @endif
        </div>

        {{-- Tombol --}}
        <button type="submit" class="btn btn-success">💾 Perbarui</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">⬅️ Kembali</a>
    </form>
</div>
@endsection
