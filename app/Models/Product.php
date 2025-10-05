<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $guarded = [] ;

    public function district(){ return $this->belongsTo(District::class); }
    public function region(){ return $this->belongsTo(Region::class); }
    public function category(){ return $this->belongsTo(Category::class); }
    public function owner(){ return $this->belongsTo(Owner::class); }
    public function user(){ return $this->belongsTo(User::class); }

    public function images() { return $this->hasMany(Image::class) ; }
    public function orders() { return $this->hasMany(Order::class) ; }
    public function days() { return $this->hasMany(Day::class) ; }
    public function rooms() { return $this->hasMany(Room::class) ; }
    public function invoices() { return $this->hasMany(Invoice::class) ; }
    public function reviews() { return $this->hasMany(Review::class) ; }
    public function cancel_orders() { return $this->hasMany(CancelOrder::class) ; }

    public function offers(){ return $this->belongsToMany(Offer::class); }
    public function services(){ return $this->belongsToMany(Service::class); }
    public function conditions(){ return $this->belongsToMany(Condition::class); }
}
