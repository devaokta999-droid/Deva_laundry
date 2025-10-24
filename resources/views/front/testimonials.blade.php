@extends('layouts.app')
@section('title', 'Testimoni Pelanggan - Deva Laundry')

@section('content')
<div class="container mx-auto px-4 py-6">
  <h2 class="text-2xl font-bold mb-6 text-center text-blue-700">Testimoni Pelanggan</h2>

  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($testimonials as $t)
      <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition text-center">
        {{-- Foto pelanggan (jika ada) --}}
        @if($t->photo)
          <img 
            src="{{ asset('storage/' . $t->photo) }}" 
            alt="{{ $t->name }}" 
            class="rounded-full w-20 h-20 object-cover mx-auto mb-4 border-2 border-blue-500">
        @endif

        <p class="italic text-gray-700">“{{ $t->content }}”</p>
        <p class="font-semibold mt-3 text-blue-600">— {{ $t->name }}</p>
      </div>
    @endforeach
  </div>
</div>
@endsection
