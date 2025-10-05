<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [] ;

    public function product() { return $this->belongsTo(Product::class) ; }
    public  function user() { return $this->belongsTo(User::class) ; }

    public function days() { return $this->hasMany(Day::class) ; }
    public function roomOrders() { return $this->hasMany(RoomOrder::class) ; }
    public  function invoice() { return $this->hasOne(Invoice::class) ; }
    public  function cancel_order() { return $this->hasOne(CancelOrder::class) ; }

    public static function updateStatusForAllOrdersAtEndOfDay()
    {
        // Kuning oxirgi minutini olish
        $endOfDay = Carbon::now()->endOfDay();

        // Barcha orderlarni olish
        $orders = self::all();

        foreach ($orders as $order) {
            // Orderga tegishli barcha kunlarni olish
            $days = $order->days;

            // Agar kunlar mavjud bo'lsa
            if ($days->isNotEmpty()) {
                // Eng oxirgi kunni topish
                $lastDay = $days->sortByDesc('date')->first();

                // Agar oxirgi kun topilsa va kunning oxirgi minutida bo'lsa
                if ($lastDay && Carbon::parse($lastDay->date)->endOfDay()->eq($endOfDay)) {
                    // Order statusini 1 ga o'zgartirish
                    $order->update(['status' => 'closed']);
                }
            }
        }
    }
}
