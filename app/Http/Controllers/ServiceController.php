<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    /**
     * 🧾 Tampilkan daftar layanan.
     */
    public function index()
    {
        $services = Service::latest()->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    /**
     * ➕ Form tambah layanan baru.
     */
    public function create()
    {
        // Ambil kategori unik dari tabel services
        $categories = Service::select('category')->distinct()->pluck('category');
        return view('admin.services.create', compact('categories'));
    }

    /**
     * 💾 Simpan layanan baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'category'       => 'nullable|string|max:100',
            'description'    => 'nullable|string',
            'estimate_hours' => 'nullable|numeric|min:0',
            'price'          => 'nullable|numeric|min:0',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // 📸 Upload gambar jika ada
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('services', 'public');
        }

        // 💾 Simpan ke database
        Service::create($validated);

        return redirect()
            ->route('admin.services.index')
            ->with('success', '✅ Layanan berhasil ditambahkan!');
    }

    /**
     * 📝 Form edit layanan.
     */
    public function edit($id)
    {
        $service = Service::findOrFail($id);

        // 🔄 Ambil semua kategori unik untuk dropdown
        $categories = Service::select('category')->distinct()->pluck('category');

        return view('admin.services.edit', compact('service', 'categories'));
    }

    /**
     * 🔄 Update data layanan.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'category'       => 'nullable|string|max:100',
            'description'    => 'nullable|string',
            'estimate_hours' => 'nullable|numeric|min:0',
            'price'          => 'nullable|numeric|min:0',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $service = Service::findOrFail($id);

        // 📸 Jika upload gambar baru, hapus yang lama
        if ($request->hasFile('image')) {
            if ($service->image && Storage::disk('public')->exists($service->image)) {
                Storage::disk('public')->delete($service->image);
            }
            $validated['image'] = $request->file('image')->store('services', 'public');
        }

        // 🔁 Update data
        $service->update($validated);

        return redirect()
            ->route('admin.services.index')
            ->with('success', '✅ Layanan berhasil diperbarui!');
    }

    /**
     * ❌ Hapus layanan.
     */
    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        // 🚫 Cegah hapus jika masih digunakan di order
        if ($service->orders()->exists()) {
            return redirect()
                ->route('admin.services.index')
                ->with('error', '❌ Layanan tidak dapat dihapus karena masih digunakan di pesanan!');
        }

        // 🗑️ Hapus gambar jika ada
        if ($service->image && Storage::disk('public')->exists($service->image)) {
            Storage::disk('public')->delete($service->image);
        }

        // 🧹 Hapus data
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', '✅ Layanan berhasil dihapus!');
    }
}
