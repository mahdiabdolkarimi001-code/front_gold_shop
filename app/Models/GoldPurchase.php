<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoldPurchase extends Model
{
    protected $fillable = ['user_id', 'weight', 'price_per_gram'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}