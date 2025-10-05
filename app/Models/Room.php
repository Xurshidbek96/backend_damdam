<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $guarded = [] ;

    public function product(){return $this->belongsTo(Product::class);}

    public function roomImages() { return $this->hasMany(RoomImage::class) ; }
    public function roomOrders() { return $this->hasMany(RoomOrder::class) ; }
}
