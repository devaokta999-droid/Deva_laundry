<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Support\Facades\Mail;


class OrderController extends Controller
{
public function create()
{
$services = Service::all();
return view('front.order', compact('services'));
}


public function store(Request $request)
{
$data = $request->validate([
'name' => 'required|string',
'phone' => 'required|string',
'email' => 'nullable|email',
'address' => 'required|string',
'service_id' => 'required|exists:services,id',
'pickup_at' => 'nullable|date',
'notes' => 'nullable|string',
]);


$service = Service::find($data['service_id']);
$data['price'] = $service? $service->price : 0;


$order = Order::create($data);


// Kirim notifikasi ke email (opsional)
// Mail::to(config('mail.from.address'))->send(new \App\Mail\NewOrderMail($order));


// Redirect ke WhatsApp dengan pesan prefilled (opsional)
$message = urlencode("Halo Deva Laundry, saya ingin memesan layanan: {$service->title}. Nama: {$order->name}, Telp: {$order->phone}, Alamat: {$order->address}.");
$whatsUrl = "https://wa.me/6285333634884?text={$message}";


return redirect($whatsUrl);
}
}

