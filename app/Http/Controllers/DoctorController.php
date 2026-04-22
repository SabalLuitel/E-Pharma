<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Files;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
// use PHPUnit\TextUI\Configuration\Doctor;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctors = Doctor::paginate(10);
        return view('admin.doctor.index', compact('doctors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        $role = auth()->user()->role;
        $files = Files::whereHas('user', function ($query) use ($role) {
            $query->where('role', $role);
        })->paginate('8');
        return view('admin.doctor.create', compact('departments', 'files'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $doctor = new Doctor;
        $request->validate([
            'name' => 'required',
            'img' => 'required',
            'specialization' => 'required',
            'department_id' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'confirmPassword' => 'required|min:8|same:password',
        ]);

        try {
            try {

                $doctor->img = $request->img;
                $doctor->name = $request->name;
                $doctor->specialization = $request->specialization;
                $doctor->department_id = $request->department_id;
                $doctor->save();
            } catch (\Exception $e) {
                return redirect()->route('doctor.index')->with('error', $e->getMessage());
            }

            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->role = 'doctor';
            $user->password = $request->password;
            $user->save();

            if ($doctor->save() && $user->save()) {
                $doctor->user_id = $user->id;
                $doctor->save();
            }

            return redirect()->route('doctor.index')->with('success', 'Doctor has been added');
        } catch (\Exception $e) {
            return redirect()->route('doctor.index')->with('error', 'Something went wrong');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $doctors = new Doctor;
        $doctors = $doctors->where('id', $id)->first();
        $departments = Department::all();
        $role = auth()->user()->role;
        $files = Files::whereHas('user', function ($query) use ($role) {
            $query->where('role', $role);
        })->paginate('8');
        return view('admin.doctor.view', compact('doctors', 'departments', 'files'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $role = auth()->user()->role;
        $files = Files::whereHas('user', function ($query) use ($role) {
            $query->where('role', $role);
        })->paginate('8');
        $doctors = new Doctor;
        $doctors = $doctors->where('id', $id)->first();
        $departments = Department::all();
        return view('admin.doctor.edit', compact('doctors', 'departments', 'files'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $doctors = new Doctor;
        $doctors = $doctors->where('id', $id)->first();

        $doctors->name = $request->name;
        $doctors->img = $request->img;
        $doctors->specialization = $request->specialization;
        $doctors->department_id = $request->department_id;
        $doctors->update();
        return redirect()->route('doctor.index')->with('success', 'Doctor has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $doctors = new Doctor;
        $doctors = $doctors->where('id', $id)->first();
        File::delete(public_path('uploads/doctor/' . $doctors->img));
        $doctors->delete();
        return redirect()->route('doctor.index')->with('success', 'Doctor has been deleted');
    }

    //functions for doctor login
    public function viewDashboard()
    {
        if (Auth::user()->role == 'doctor') {
            $user = Auth::user();
            $date = Carbon::now('Asia/Kathmandu');
            $doctor = Doctor::where('user_id', $user->id)->first();

            $upcomingAppointmentsCount = Appointment::where('doctor_id', $doctor->id)->where('status', 'approved')->where('scheduled_date', '>', $date)->count();
            $completedAppointmentsCount = Appointment::where('doctor_id', $doctor->id)->where('status', 'approved')->where('scheduled_date', '<', $date)->count();

            return view('backend.dashboard', compact('upcomingAppointmentsCount', 'completedAppointmentsCount'));
        } else {
            return redirect()->route('login');
        }
    }
}
