@extends('layouts.app')
@section('content')
<div class="container mx-auto p-8">
<h1 class="text-2xl font-bold mb-4">Tambah Artikel Blog</h1>
<form method="POST" action="{{ route('blog.store') }}" enctype="multipart/form-data" class="space-y-4">
@csrf
<div>
<label class="block font-semibold">Judul</label>
<input type="text" name="title" class="w-full border p-2 rounded" required>
</div>
<div>
<label class="block font-semibold">Konten</label>
<textarea name="content" rows="5" class="w-full border p-2 rounded" required></textarea>
</div>
<div>
<label class="block font-semibold">Gambar (opsional)</label>
<input type="file" name="image" class="border p-2 w-full">
</div>
<button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
</form>
</div>
@endsection