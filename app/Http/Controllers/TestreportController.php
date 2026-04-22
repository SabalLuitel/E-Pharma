<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Labtechnician;
use App\Models\Testreport;

use Illuminate\Http\Request;

class TestreportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $date = Carbon::now('Asia/Kathmandu');
        $appointments = Appointment::where('status', 'approved')->where('scheduled_date', '>', $date)->paginate(10);
        return view('admin.testreport.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $appointments = Appointment::all();
        $labtechnicians = Labtechnician::all();
        return view('admin.testreport.create', compact('appointments', 'labtechnicians'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $testreports = new Testreport;
        $request->validate([
            'appointment_id' => 'required',
            'labtechnician_id' => 'required',
            'test_date' => 'required',
            'test' => 'required',
            'result' => 'required',
            'ref_range' => 'required',
        ]);
        $testreports->test_date = $request->test_date;
        $testreports->test = $request->test;
        $testreports->result = $request->result;
        $testreports->ref_range = $request->ref_range;
        $testreports->appointment_id = $request->appointment_id;
        $testreports->labtechnician_id = $request->labtechnician_id;
        $testreports->save();
        return redirect()->route('testreport.index')->with('success', 'Testreport has been added');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $testreports = Testreport::findOrFail($id);
        $appointments = Appointment::all();
        $appointments = $testreports->appointment; // Fetch related appointment details
        $labtechnicians = Labtechnician::all();
        return view('admin.testreport.view', compact('testreports', 'appointments', 'labtechnicians'));


        // $testreports = new Testreport;
        // $testreports = $testreports->where('id', $id)->first();
        // $appointments = Appointment::all();
        // $labtechnicians = Labtechnician::all();
        // return view('admin.testreport.view', compact('testreports','appointments','labtechnicians'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $appointment = Appointment::find($id);
        $testreport = $appointment->testreport;
        return view('admin.testreport.edit', compact('appointment', 'testreport'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $appointment = Appointment::where('id', $id)->first();
            // dd($appointment);
            $testreport = $appointment->testreport;
            $labtechnician = Labtechnician::where('user_id', Auth::user()->id)->first();
            if ($testreport) {
                $testreport->test_date = $request->test_date;
                $testreport->test = $request->test;
                $testreport->result = $request->result;
                $testreport->ref_range = $request->ref_range;
                $testreport->update();
                toastr()->success('Testreport has been updated');
                return redirect()->route('testreport.index');
            } else {
                $testreports = new Testreport;
                $testreports->test_date = $request->test_date;
                $testreports->test = $request->test;
                $testreports->result = $request->result;
                $testreports->ref_range = $request->ref_range;
                $testreports->appointment_id = $appointment->id;
                $testreports->labtechnician_id = $labtechnician->id;
                $testreports->save();
                toastr()->success('Testreport has been added');
                return redirect()->route('testreport.index');
            }
        } catch (\Exception $e) {
            dd($e);
            toastr()->error('Something went wrong!');
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $testreports = new Testreport;
        $testreports = $testreports->where('id', $id)->first();

        $testreports->delete();
        return redirect()->route('testreport.index')->with('success', 'Testreport has been deleted');
    }
}
