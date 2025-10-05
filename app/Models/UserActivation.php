<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserActivation extends Model
{
    protected $fillable = ['user_id','code','exp_at','status','phone','type'];

    public function user()
    {
      return $this->belongsTo(\App\Models\User::class,'user_id');
    }
}
