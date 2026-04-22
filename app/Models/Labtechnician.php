<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Labtechnician extends Model
{
    use HasFactory;
    protected $fillable=['name', 'email','phone_no'];

    public function testreport(){
        return $this-> hasMany(Testreport::class,'labtechnician_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class,'id');
    }
    public function appointment()
    {
        return $this->hasMany(Appointment::class, 'labtechnician_id');
    }
}
