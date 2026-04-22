<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Doctor extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'img', 'department_id', 'specialization'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function appointment()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }
    public function prescription()
    {
        return $this->hasMany(Prescription::class,'doctor_id');
    }
    public function testreport()
    {
        return $this->belongsTo(Testreport::class);
    }
    public function patient()
    {
        return $this->hasMany(Patient::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
