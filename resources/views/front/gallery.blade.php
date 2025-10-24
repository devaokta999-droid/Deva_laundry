@extends('layouts.app')
@section('title', 'Galeri - Deva Laundry')
@section('content')

<h2 class="text-2xl font-bold mb-6">Galeri Deva Laundry</h2>
<div class="grid md:grid-cols-3 gap-6">
  @foreach($gallery as $g)
    <div>
      <img src="{{ asset('storage/'.$g->image) }}" alt="{{ $g->caption }}" class="rounded shadow">
      <p class="mt-2 text-center">{{ $g->caption }}</p>
    </div>
  @endforeach
</div>
@endsection