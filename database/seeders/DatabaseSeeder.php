<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\Testimonial;
use App\Models\GalleryItem;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================
        // 📰 BLOG SAMPLE DATA
        // ==========================
        Blog::create([
            'title' => 'Tips Mencuci Pakaian Putih Agar Tetap Cerah',
            'slug' => 'tips-mencuci-pakaian-putih',
            'content' => 'Gunakan air dingin dan deterjen lembut agar warna putih tetap bersih dan cerah.',
            'image' => 'blog1.jpg',
        ]);

        Blog::create([
            'title' => 'Cara Merawat Pakaian Sutra',
            'slug' => 'cara-merawat-pakaian-sutra',
            'content' => 'Pakaian berbahan sutra sebaiknya dicuci kering (dry clean) untuk menjaga kehalusannya.',
            'image' => 'blog2.jpg',
        ]);

        // ==========================
        // 💬 TESTIMONIAL SAMPLE DATA
        // ==========================
        Testimonial::insert([
            [
                'name' => 'Dewi Anggraini',
                'review' => 'Pelayanan cepat dan hasil cucian wangi sekali! Sangat puas.',
                'rating' => 5,
                'photo' => 'customer1.jpg',
            ],
            [
                'name' => 'Rama Pratama',
                'review' => 'Laundry terpercaya. Antar-jemputnya gratis dan tepat waktu.',
                'rating' => 5,
                'photo' => 'customer2.jpg',
            ],
            [
                'name' => 'Lina Setiawan',
                'review' => 'Harga terjangkau dengan kualitas premium. Pasti langganan!',
                'rating' => 4,
                'photo' => 'customer3.jpg',
            ],
        ]);

        // ==========================
        // 🖼️ GALLERY SAMPLE DATA
        // ==========================
        GalleryItem::create([
            'title' => 'Cucian Rapi dan Wangi',
            'image' => 'sample1.jpg',
            'description' => 'Pakaian pelanggan yang telah dicuci dengan bersih dan disetrika rapi.',
        ]);
    }
}
