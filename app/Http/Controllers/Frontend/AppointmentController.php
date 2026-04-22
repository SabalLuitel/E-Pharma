<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (Auth::user() === null) {
            toastr()->error('You must be logged in to make an appointment');
            return redirect(url('/login'));
        }
        $departments = Department::all();
        $doctors = Doctor::all();
        return view('frontend.appointment', compact('user', 'departments', 'doctors'));
    }

    public function createAppointment(Request $request)
    {
        //check if user is logged in
        if (!Auth::user()) {
            return redirect(url('/appointment'))->with('error', 'You must be logged in to make an appointment');
        }
        $appointments = new Appointment;
        $request->validate([

            'name' => 'required|string|max:100',
            'email' => 'required',
            'phone_no' => 'required',
            'age' => 'required | regex:/^[0-9]+$/',
            'gender' => 'required',
            'department' => 'required',
            'doctor' => 'required',
            'scheduled_date' => 'required',
        ]);
        try {

            $appointments->name = $request->name;
            $appointments->email = $request->email;
            $appointments->phone_no = $request->phone_no;
            $appointments->age = $request->age;
            $appointments->gender = $request->gender;
            $appointments->department_id = $request->department;
            $appointments->doctor_id = $request->doctor;
            $appointments->scheduled_date = $request->scheduled_date;
            $appointments->user_id = Auth::id();

            $appointments->save();

            toastr()->success('Your appointment has been received. You will receive message after verification.');
            return redirect()->back();
        } catch (\Exception $e) {
            toastr()->error($e);
        }
    }

    public function cancel($id)
    {
        try {
            $appointment = Appointment::find($id);
            $user = Auth::user();
            if ($appointment->user_id != $user->id) {
                toastr()->error('You are not authorized to cancel this appointment');
                return redirect()->back();
            }
            if ($appointment->status != 'pending') {
                toastr()->error('You cannot cancel this appointment');
                return redirect()->back();
            }
            $appointment->delete();
            toastr()->success('Appointment has been cancelled');
            return redirect()->back();
        } catch (\Exception $e) {
            toastr()->error('Something went wrong');
            return redirect()->back();
        }
    }
}
