<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'quantity',
        'price_per_item',
        'medicine_id',
        'total_amount',
        'esewa_status',
        'medicine_status'
    ];

    public function medicine()
    {
        return $this->belongsTo(medicine::class, "medicine_id");
    }
    public function user()
    {
        return $this->belongsTo(User::class, "user_id");
    }
}
