<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;

class ShopController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index(Request $request)
    {
        // Retrieve all medicines from the Medicine model
        $medicines = Medicine::paginate(10);
        // Get medications from all appointments
        if (Auth()->check()) {
            $msg = 'Your prescribed medicine is given below';
            $user = Auth::user();
            $user_id = Auth::id();
            $userDetails = User::find($user->id);
            $appointments = Appointment::where('user_id', $user->id)->get();
            $medsList = [];

            foreach ($appointments as $appointment) {
                if ($appointment->prescription) {
                    $medications = $appointment->prescription->medications;
                    $medicationsArray = explode(',', $medications);
                    $medicationsArray = array_map('trim', $medicationsArray);
                    $medsList = array_merge($medsList, $medicationsArray);
                }
            }

            // Find matches and nearly matches
            $matchedMedicines = [];
            $unmatchedMedicines = [];

            foreach ($medicines as $medicine) {
                foreach ($medsList as $medication) {
                    if (Str::contains(Str::lower($medicine->name), Str::lower($medication))) {
                        $matchedMedicines[] = $medicine;
                    } elseif (similar_text(Str::lower($medicine->name), Str::lower($medication)) > 70) {
                        $unmatchedMedicines[] = $medicine;
                    }
                }
            }

            // Prioritize and combine matched and nearly matched medicines
            $finalMedicines = array_merge($matchedMedicines, $unmatchedMedicines);

            // Paginate the combined medicines (10 items per page)
            $perPage = 10;
            $page = $request->get('page', 1);
            $paginatedMedicines = collect($finalMedicines)->forPage($page, $perPage);

            // Get other medicines from the same model
            $otherMedicines = $medicines->diff($finalMedicines);

            // Combine both sets into a single collection
            $combinedMedicines = $paginatedMedicines->merge($otherMedicines);

            $paginator = new LengthAwarePaginator(
                $combinedMedicines,
                $combinedMedicines->count(),
                $perPage,
                $page,
                ['path' => url()->current()]
            );
            return view('frontend.shop', compact('combinedMedicines', 'paginator', 'medicines', 'user_id', 'msg', 'appointments'));
        } else {

            return view('frontend.shop', compact('medicines'));
        }

        // Pass the combined paginated data to the view
    }
}
