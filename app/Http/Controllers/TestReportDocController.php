<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Appointment;
use App\Models\Labtechnician;
use App\Models\Testreport;

class TestReportDocController extends Controller
{
    public function index()
    {
        $date = Carbon::now('Asia/Kathmandu');
        $appointments = Appointment::where('status', 'approved')->where('scheduled_date', '>', $date)->paginate(10);
        return view('admin.testreportdoctor.index', compact('appointments'));
    }
    public function show($id)
    {
        $testreports = Testreport::findOrFail($id);
        $appointments = Appointment::all();
        $appointments = $testreports->appointment; // Fetch related appointment details
        $labtechnicians = Labtechnician::all();
        return view('admin.testreportdoctor.view', compact('testreports', 'appointments', 'labtechnicians'));
    }
}
