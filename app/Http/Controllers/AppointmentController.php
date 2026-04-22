<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->role == 'admin') {
            $appointments = Appointment::paginate(10);
            return view('admin.appointment.index', compact('appointments'));
        } elseif (Auth::user()->role == 'doctor') {
            $date = Carbon::now('Asia/Kathmandu');
            $appointments = Appointment::where('doctor_id', Auth::user()->doctor->id)->where('status', 'approved')->where('scheduled_date', '>', $date)->paginate(10);
            return view('admin.appointment.index', compact('appointments'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $appointments = new Appointment;
        $appointments = $appointments->where('id', $id)->first();
        $departments = Department::all();
        $doctors = Doctor::all();
        return view('admin.appointment.view', compact('appointments', 'departments', 'doctors'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $appointments = new Appointment;
        $appointments = $appointments->where('id', $id)->first();

        $appointments->delete();
        return redirect()->route('admin.appointment.index')->with('success', 'Appointment has been deleted');
    }

    public function approve($id)
    {
        $appointment = Appointment::find($id);
        $appointment->status = 'approved';
        $appointment->save();
        toastr()->success('Appointment Approved');
        return redirect()->back();
    }

    public function reject($id)
    {
        $appointment = Appointment::find($id);
        $appointment->status = 'rejected';
        $appointment->save();
        toastr()->success('Appointment Rejected');
        return redirect()->back();
    }
}
