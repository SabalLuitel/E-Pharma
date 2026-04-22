<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'email', 'phone_no', 'age', 'gender', 'department_id', 'doctor_id', 'scheduled_date','user_id'];


    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
    public function prescription()
    {
        return $this->hasOne(Prescription::class,'appointment_id');
    }
    public function testreport()
    {
        return $this->hasOne(Testreport::class);
    }
    public function patient()
    {
        return $this->hasMany(Patient::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class,'id');
    }
}
