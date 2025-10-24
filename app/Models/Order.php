<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Order extends Model
{
use HasFactory;


protected $fillable = ['name','phone','email','address','service_id','pickup_at','status','price','notes'];


public function service()
{
return $this->belongsTo(Service::class);
}
}