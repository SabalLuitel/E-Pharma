<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\User;
use App\Models\labtechnician;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        if (auth()->user()->role == 'admin') {
            $adminCount = User::where('role', 'admin')->count();
            $userCount = User::count();
            $departmentCount = Department::count();
            $doctorCount = Doctor::count();
            $labtechnicianCount = Labtechnician::count();
            $users = User::all();
            $pendigAppointment = Appointment::query()->where('status', 'pending')->count();
            return view('backend.dashboard', compact('users', 'userCount', 'departmentCount', 'adminCount', 'doctorCount', 'labtechnicianCount','pendigAppointment'));
        } else {
            return redirect()->route('login');
        }
    }
}
