<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Invoice extends Model
{
    const STATUS_DRAFT = 'draft';
    const STATUS_PENDING = 'pending';
    const STATUS_INPROCESS = 'inprocess';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELED = 'canceled';

    protected $fillable = [
        'user_id',
        'order_id',
        'product_id',
        'trans_id',
        'status',
        'total_amount',
        'organization_fee',
        'service_charge',
        'phone',
        'sms',
    ];

    public function user() { return $this->belongsTo(User::class,'user_id') ;  }
    public function order() { return $this->belongsTo(Order::class) ;  }
    public function product() { return $this->belongsTo(Product::class) ;  }

    // public function getTotalAmountAttribute($value)
    // {
    //     return number_format($value,0);
    // }
}
