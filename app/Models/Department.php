<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;
    protected $fillable =['img','depart_name', 'about','description'];

    public function doctor(){
        return $this-> hasMany(Doctor::class,'department_id');
    }

    public function appointment(){
        return $this-> belongsTo(Appointment::class, 'department_id');
    }
}

