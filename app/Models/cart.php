<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cart extends Model
{
    use HasFactory;
    protected $fillable=[
        'user_id',
        'quantity',
        'medicine_id'
    ];
    public function user(){
        return $this->belongsTo(User::class,"user_id");
    }
    public function medicine(){
        return $this->belongsTo(Medicine::class,"medicine_id");
    }
}
