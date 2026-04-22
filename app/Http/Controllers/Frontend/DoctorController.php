<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(){
$doctors=Doctor::all();
$doctors=Doctor::paginate(5);
        return view('frontend.doctor', compact('doctors'));
    }
}
