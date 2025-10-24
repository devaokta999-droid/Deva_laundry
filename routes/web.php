<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\TestimonialController;

// =====================================================
// 🌐 FRONTEND PAGES
// =====================================================
Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/about', fn() => view('front.about'))->name('about');
Route::get('/contact', fn() => view('front.contact'))->name('contact');
Route::get('/gallery', fn() => view('front.gallery'))->name('gallery');

// ✅ halaman layanan utama (frontend)
Route::get('/services', [FrontController::class, 'services'])->name('services');

// =====================================================
// 🧾 ORDER (PESAN LAYANAN)
// =====================================================
Route::get('/order', [OrderController::class, 'create'])->name('order.create');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');

// =====================================================
// 📰 BLOG & TESTIMONIAL (FRONTEND)
// =====================================================
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');

// =====================================================
// 🔐 LOGIN & LOGOUT ADMIN
// =====================================================
Route::get('/login', fn() => view('auth.login'))->name('login');

Route::post('/login', function (Request $request) {
    $email = 'admin@devalaundry.com';
    $password = '123456'; // 🔒 ganti sesuai keinginan

    if ($request->email === $email && $request->password === $password) {
        session(['is_admin' => true]);
        return redirect()->route('admin.dashboard')->with('success', 'Login berhasil sebagai admin!');
    }

    return back()->with('error', 'Email atau password salah!');
})->name('login.post');

Route::post('/logout', function () {
    session()->forget('is_admin');
    return redirect()->route('home')->with('success', 'Logout berhasil!');
})->name('logout');

// =====================================================
// 🛠️ ADMIN AREA
// =====================================================
Route::prefix('admin')->group(function () {

    // 🧭 Dashboard admin
    Route::get('/', function () {
        if (!session('is_admin')) {
            return redirect()->route('login')->with('error', 'Silakan login sebagai admin terlebih dahulu!');
        }
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // ⚙️ CRUD LAYANAN
    Route::get('/services', [ServiceController::class, 'index'])->name('admin.services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('admin.services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('admin.services.store');
    Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])->name('admin.services.edit');
    Route::put('/services/{id}', [ServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');

    // 📰 Tambah Blog (tanpa controller)
    Route::get('/blog/create', function () {
        if (!session('is_admin')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }
        return view('admin.services.blog-create');
    })->name('admin.blog.create');

    // 💬 Tambah Testimoni (tanpa controller)
    Route::get('/testimonial/create', function () {
        if (!session('is_admin')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }
        return view('admin.services.testimonial-create');
    })->name('admin.testimonial.create');
});
