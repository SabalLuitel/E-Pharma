<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testreport extends Model
{
    use HasFactory;
    protected $fillable=['appointment_id','labtechnician_id','test_date','test','result','ref_range'];

    public function appointment(){
        return $this-> belongsTo(Appointment::class,'id');
    }
    public function labtechnician(){
        return $this-> belongsTo(Labtechnician::class,'id');
    }
    public function patient(){
        return $this-> belongsTo(Patient::class);
    }
}
