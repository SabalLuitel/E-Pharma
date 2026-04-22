<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Prescription;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $date = Carbon::now('Asia/Kathmandu');
        $user = Auth::user();
        $doctor = Doctor::where('user_id', $user->id)->first();
        // $appointments = Appointment::where('doctor_id', $doctor->id)->where('status', 'approved')->where('scheduled_date', '>', $date)->paginate(10);  //where('scheduled_date', '<', $date) yo herne
        $appointments = Appointment::query()->where('status', 'approved')->where('scheduled_date', '>', $date)->paginate(10);  //where('scheduled_date', '<', $date) yo herne

        return view('admin.prescription.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $appointments = Appointment::all();
        $doctors = Doctor::all();

        return view('admin.prescription.create', compact('appointments', 'doctors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $appointment_id = $request->appointment_id;
            $prescription = Prescription::where('appointment_id', $appointment_id)->first();
            if ($prescription) {
                $request->validate([
                    'appointment_id' => 'required',
                    'doctor_id' => 'required',
                    'diagnosis' => 'required',
                    'medications' => 'required',
                    'instructions' => 'required',
                ]);
                $prescription->diagnosis = $request->diagnosis;
                $prescription->medications = $request->medications;
                $prescription->instructions = $request->instructions;
                $prescription->update();
                return redirect()->route('prescription.index')->with('success', 'Prescription has been updated');
            } else {
                $prescriptions = new Prescription;
                $request->validate([
                    'appointment_id' => 'required',
                    'doctor_id' => 'required',
                    'diagnosis' => 'required',
                    'medications' => 'required',
                    'instructions' => 'required',
                ]);

                $prescriptions->diagnosis = $request->diagnosis;
                $prescriptions->medications = $request->medications;
                $prescriptions->instructions = $request->instructions;

                $prescriptions->appointment_id = $request->appointment_id;
                $prescriptions->doctor_id = $request->doctor_id;

                $prescriptions->save();
                return redirect()->route('prescription.index')->with('success', 'Prescription has been added');
            }
        } catch (\Exception $e) {
            toastr()->error($e->getMessage(), 'Error');
            return redirect()->back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $prescriptions = new Prescription;
        $prescriptions = $prescriptions->where('id', $id)->first();
        $appointments = Appointment::all();

        // Assuming $id represents the appointment ID
        $appointment = Appointment::findOrFail($id);
        $prescription = $appointment->prescription;
        $doctors = Doctor::all();
        return view('admin.prescription.view', compact('prescriptions', 'appointments', 'doctors'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $prescriptions = new Prescription;
        $prescriptions = $prescriptions->where('id', $id)->first();
        $appointments = Appointment::all();
        $doctors = Doctor::all();
        return view('admin.prescription.edit', compact('prescriptions', 'appointments', 'doctors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $prescriptions = new Prescription;
        $prescriptions = $prescriptions->where('id', $id)->first();
        $prescriptions->diagnosis = $request->diagnosis;
        $prescriptions->medications = $request->medications;
        $prescriptions->instructions = $request->instructions;

        $prescriptions->appointment_id = $request->appointment_id;
        $prescriptions->doctor_id = $request->doctor_id;

        $prescriptions->update();
        return redirect()->route('prescription.index')->with('success', 'Prescription has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $prescriptions = new Prescription;
        $prescriptions = $prescriptions->where('id', $id)->first();

        $prescriptions->delete();
        return redirect()->route('prescription.index')->with('success', 'Prescription has been deleted');
    }
    public function manage($id)
    {
        $prescription = Prescription::where('appointment_id', $id)->first();
        $appointment = Appointment::where('id', $id)->first();
        return view('admin.prescription.create', compact('appointment', 'prescription'));
    }
}
