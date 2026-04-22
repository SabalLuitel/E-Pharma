<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class CheckIfAppointmentIsReserved extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $userDateTime = strtotime($request->input('appointmentTime'));
        $doctorId = $request->input('doctorId'); // Retrieve doctor's ID from the request

        // Fetch all appointments for the doctor
        $doctorAppointments = Appointment::where('doctor_id', $doctorId)->get();

        // Check if the doctor's appointment overlaps with the user's requested time (+1 hour)
        $isDoctorAvailable = true;
        foreach ($doctorAppointments as $appointment) {
            // Retrieve the start time and end time of the doctor's appointment
            $start_time = strtotime($appointment->scheduled_date);
            $end_time = $start_time + 3600; // Assuming each appointment lasts for 1.5 hours (5400 seconds)

            // Calculate the end time of the user's requested appointment (userDateTime + 1 hour)
            $user_end_time = $userDateTime + 3600; // 1 hour = 3600 seconds

            // Check if there is an overlap between the user's requested time and the doctor's appointment
            if (
                // Check if user's requested time falls within the doctor's appointment time range
                ($userDateTime >= $start_time && $userDateTime < $end_time) ||
                // Check if user's requested time plus 1 hour overlaps with the doctor's appointment time range
                ($user_end_time > $start_time && $user_end_time <= $end_time) ||
                // Check if user's appointment spans the entire doctor's appointment
                ($userDateTime < $start_time && $user_end_time > $end_time)
            ) {
                // Check if the appointment status is 'booked' or 'pending'
                if ($appointment->status == 'booked' || $appointment->status == 'pending') {
                    $isDoctorAvailable = false; // Doctor is not available at the requested time
                    break; // Exit the loop since we found a conflicting appointment
                }
            }
        }

        // Return appropriate response based on doctor's availability
        if ($isDoctorAvailable) {
            return response()->json(['message' => 'Doctor is available.'], 200);
        } else {
            return response()->json(['message' => 'Doctor is booked at that time.'], 200);
        }
    }
}
