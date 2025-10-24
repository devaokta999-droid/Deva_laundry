@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 fw-bold">Daftar Layanan</h2>

    {{-- 🔔 Notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 🔔 Notifikasi error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 🔘 Tombol aksi atas --}}
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            ⬅️ Kembali ke Dashboard
        </a>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Layanan
        </a>
    </div>

    {{-- 📋 Tabel data layanan --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Gambar</th>
                            <th>Judul Layanan</th>
                            <th>Kategori</th>
                            <th>Estimasi (Jam)</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $service)
                            <tr>
                                {{-- 🖼️ Gambar --}}
                                <td class="text-center" width="90">
                                    @if ($service->image)
                                        <img src="{{ asset('storage/' . $service->image) }}" 
                                             alt="Gambar {{ $service->title }}" 
                                             class="rounded" width="70" height="70" 
                                             style="object-fit: cover;">
                                    @else
                                        <span class="text-muted fst-italic">Tidak ada</span>
                                    @endif
                                </td>

                                {{-- Judul --}}
                                <td>{{ $service->title }}</td>

                                {{-- Kategori --}}
                                <td>{{ $service->category ?? '-' }}</td>

                                {{-- Estimasi --}}
                                <td class="text-center">{{ $service->estimate_hours ?? '-' }}</td>

                                {{-- Deskripsi --}}
                                <td>{{ Str::limit($service->description, 60) }}</td>

                                {{-- Harga --}}
                                <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>

                                {{-- Tombol Aksi --}}
                                <td class="text-center">
                                    <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.services.destroy', $service->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus layanan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada layanan yang tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 📄 Pagination --}}
            <div class="mt-3">
                {{ $services->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
