<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // ✅ Kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'title',
        'category', // ✅ Tambah kategori
        'description',
        'estimate_hours',
        'price',
        'image',
    ];

    // ✅ Relasi ke tabel orders
    public function orders()
    {
        return $this->hasMany(Order::class, 'service_id');
    }
}
