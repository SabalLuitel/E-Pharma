<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable=[
        'user_id',
        'transaction_code',
        'amount',
        'quantity',
        'medicine_id'
    ];
    public function medicine(){
        return $this->belongsTo(medicine::class,"medicine_id");
    }
    public function user(){
        return $this->belongsTo(User::class,"user_id");
    }
}
