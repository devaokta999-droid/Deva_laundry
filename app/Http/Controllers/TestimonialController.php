<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Testimonial;


class TestimonialController extends Controller
{
public function index()
{
$testimonials = Testimonial::all();
return view('testimonials', compact('testimonials'));
}


public function create()
{
return view('admin.testimonial-create');
}


public function store(Request $request)
{
$request->validate([
'name' => 'required|string|max:255',
'review' => 'required|string',
'rating' => 'required|integer|min:1|max:5',
'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
]);


$path = null;
if ($request->hasFile('photo')) {
$path = $request->file('photo')->store('testimonials', 'public');
}


Testimonial::create([
'name' => $request->name,
'review' => $request->review,
'rating' => $request->rating,
'photo' => $path,
]);


return redirect()->route('testimonials.index')->with('success', 'Testimonial berhasil ditambahkan!');
}
}