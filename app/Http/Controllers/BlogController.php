<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Menampilkan daftar semua blog.
     */
    public function index()
    {
        $blogs = Blog::latest()->paginate(5);
        return view('blog', compact('blogs'));
    }

    /**
     * Menampilkan detail artikel blog.
     */
    public function show($id)
    {
        $blog = Blog::findOrFail($id);
        return view('blog-detail', compact('blog'));
    }

    /**
     * Menampilkan form tambah blog (halaman admin).
     */
    public function create()
    {
        return view('admin.blog-create');
    }

    /**
     * Menyimpan artikel blog baru.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload gambar jika ada
        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('blogs', 'public');
        }

        // Simpan data ke database
        Blog::create([
            'title'   => $validated['title'],
            'slug'    => Str::slug($validated['title']),
            'content' => $validated['content'],
            'image'   => $path,
        ]);

        return redirect()
            ->route('blog.index')
            ->with('success', 'Blog berhasil ditambahkan!');
    }
}
