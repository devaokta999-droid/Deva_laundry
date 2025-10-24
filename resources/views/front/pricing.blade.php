@extends('layouts.app')
@section('title', 'Harga Laundry - Deva Laundry')
@section('content')


<h2 class="text-2xl font-bold mb-4">Daftar Harga Layanan</h2>
<table class="table-auto w-full bg-white shadow rounded">
<thead class="bg-blue-600 text-white">
<tr>
<th class="p-3 text-left">Layanan</th>
<th class="p-3 text-left">Deskripsi</th>
<th class="p-3 text-right">Harga</th>
</tr>
</thead>
<tbody>
@foreach($services as $s)
<tr class="border-b">
<td class="p-3">{{ $s->title }}</td>
<td class="p-3">{{ $s->description }}</td>
<td class="p-3 text-right">Rp {{ number_format($s->price, 0, ',', '.') }}</td>
</tr>
@endforeach
</tbody>
</table>


<div class="mt-8 p-4 bg-green-50 rounded">
<h3 class="font-bold text-lg mb-2">Promo Bulan Ini</h3>
<p>Diskon 10% untuk pelanggan baru! Gunakan kode: <strong>DEVANEW10</strong></p>
</div>
@endsection