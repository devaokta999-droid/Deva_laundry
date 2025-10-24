@extends('layouts.app')
@section('title', 'Blog Laundry - Deva Laundry')

@section('content')
<div class="container mx-auto px-4 py-6">
  <h2 class="text-2xl font-bold mb-6 text-center text-blue-700">Artikel & Tips Laundry</h2>

  <div class="grid md:grid-cols-2 gap-6">
    @forelse($posts as $p)
      <article class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition">
        {{-- Tampilkan gambar jika ada --}}
        @if($p->image)
          <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->title }}" class="rounded-lg mb-3 w-full h-48 object-cover">
        @endif

        <h3 class="text-xl font-semibold mb-2">
          <a href="{{ route('blog.show', $p->slug) }}" class="text-blue-700 hover:underline">
            {{ $p->title }}
          </a>
        </h3>

        <p class="text-gray-700 mb-3">{{ Str::limit(strip_tags($p->content), 150) }}</p>
        <a href="{{ route('blog.show', $p->slug) }}" class="text-blue-600 font-medium hover:underline">
          Baca Selengkapnya →
        </a>
      </article>
    @empty
      <p class="text-gray-600 text-center col-span-2">Belum ada artikel yang tersedia.</p>
    @endforelse
  </div>
</div>
@endsection
