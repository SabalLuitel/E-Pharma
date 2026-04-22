<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DepartAndDoctor extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($id)
    {
        $departmentId = $id;
        // Fetch doctors based on the provided department ID
        $doctors = Doctor::where('department_id', $departmentId)->get();

        return response()->json($doctors);
    }
}
