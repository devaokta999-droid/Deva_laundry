<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\GalleryItem;

class FrontController extends Controller
{
    /**
     * 🏠 Halaman Utama (Home)
     */
    public function index()
    {
        // Ambil data terbaru
        $services = Service::latest()->take(6)->get();
        $testimonials = Testimonial::latest()->take(3)->get();

        // Cek apakah model GalleryItem ada
        $gallery = class_exists(GalleryItem::class)
            ? GalleryItem::latest()->take(6)->get()
            : collect();

        return view('front.home', compact('services', 'testimonials', 'gallery'));
    }

    /**
     * ℹ️ Halaman Tentang Kami
     */
    public function about()
    {
        return view('front.about');
    }

    /**
     * 📞 Halaman Kontak Kami
     */
    public function contact()
    {
        $contact = [
            'address'   => 'Jl. Wisnu Peken, Belayu, Marga, Tabanan, Bali, depan SMK Negeri 2 Tabanan',
            'phone'     => '+62 853-3363-4884',
            'email'     => 'info@devalaundry.com',
            'instagram' => 'https://instagram.com/devalaundry',
            'tiktok'    => 'https://tiktok.com/@devalaundry',
            'maps'      => 'https://maps.app.goo.gl/fhsz48fdHACTrLQ2A',
        ];

        return view('front.contact', compact('contact'));
    }

    /**
     * 🧺 Halaman Layanan (Services)
     */
    public function services()
    {
        $services = Service::all();
        return view('front.services', compact('services'));
    }
}
