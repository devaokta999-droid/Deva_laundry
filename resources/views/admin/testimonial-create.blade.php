@extends('layouts.app')
@section('content')
<div class="container mx-auto p-8">
<h1 class="text-2xl font-bold mb-4">Tambah Testimonial Pelanggan</h1>
<form method="POST" action="{{ route('testimonial.store') }}" enctype="multipart/form-data" class="space-y-4">
@csrf
<div>
<label class="block font-semibold">Nama</label>
<input type="text" name="name" class="w-full border p-2 rounded" required>
</div>
<div>
<label class="block font-semibold">Review</label>
<textarea name="review" rows="4" class="w-full border p-2 rounded" required></textarea>
</div>
<div>
<label class="block font-semibold">Rating (1-5)</label>
<input type="number" name="rating" min="1" max="5" class="w-full border p-2 rounded" required>
</div>
<div>
<label class="block font-semibold">Foto (opsional)</label>
<input type="file" name="photo" class="border p-2 w-full">
</div>
<button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Simpan</button>
</form>
</div>
@endsection