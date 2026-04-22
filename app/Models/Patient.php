<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;
    protected $fillable=['appointment_id','prescription_id','testreport_id','doctor_id'];


    public function appointment(){
        return $this-> belongsTo(Appointment::class,'id');
    }
    public function doctor(){
        return $this-> belongsTo(Doctor::class,'id');
    }
    public function testreport(){
        return $this-> belongsTo(Testreport::class,'id');
    }
    public function prescription(){
        return $this-> belongsTo(Prescription::class,'id');
    }
}
