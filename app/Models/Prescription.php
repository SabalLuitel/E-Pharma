<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;
    protected $fillable=['appointment_id','doctor_id','diagnosis','medications','instructions'];

    public function appointment(){
        return $this-> belongsTo(Appointment::class,'id');
    }
    public function doctor(){
        return $this-> belongsTo(Doctor::class,'id');
    }
    public function patient(){
        return $this-> hasMany(Patient::class);
    }
}
