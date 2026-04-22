<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'img', 'dose', 'quantity', 'unitprice', 'description'];
    
    public function cart()
    {
        return $this->hasMany(Cart::class, 'medicine_id');
    }
}
