<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Prescription;
use App\Models\Testreport;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::paginate(10);
        return view('admin.patient.index', compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $appointments = Appointment::all();
        $doctors = Doctor::all();
        $prescriptions = Prescription::all();
        $testreports = Testreport::all();
        return view('admin.patient.create', compact('appointments','doctors','prescriptions','testreports'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $patients = new Patient;
        $request->validate([
            'appointment_id' => 'required',
            'doctor_id' => 'required',
            'prescription_id' => 'required',
            'testreport_id' => 'required',
             
        ]);

       

        $patients->prescription_id = $request->prescription_id;
        $patients->testreport_id = $request->testreport_id;
       
       
        $patients->appointment_id = $request->appointment_id;
        $patients->doctor_id = $request->doctor_id;
       
         $patients->save();
        return redirect()->route('patient.index')->with('success', 'Patient has been added'); 
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $patients = new Patient;
        $patients = $patients->where('id', $id)->first();
        $appointments = Appointment::all();
        $doctors = Doctor::all();
        $prescriptions = Prescription::all();
        $testreports = Testreport::all();
        return view('admin.patient.view', compact('patients','appointments','doctors','prescriptions','testreports')); 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $patients = new Patient;
        $patients = $patients->where('id', $id)->first();
        $appointments = Appointment::all();
        $doctors = Doctor::all();
        $prescriptions = Prescription::all();
        $testreports = Testreport::all();
        return view('admin.patient.edit', compact('patients','appointments','doctors','prescriptions','testreports'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $patients = new Patient;
        $patients = $patients->where('id', $id)->first();
        $patients->prescription_id = $request->prescription_id;
        $patients->testreport_id = $request->testreport_id;
       
      
       $patients->appointment_id = $request->appointment_id;
       $patients->doctor_id = $request->doctor_id;
      
        $patients->update();
        return redirect()->route('patient.index')->with('success', 'Patient has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $patients = new Patient;
        $patients = $patients->where('id', $id)->first();
       
        $patients->delete();
        return redirect()->route('patient.index')->with('success', 'Patient has been deleted');
    }
}
