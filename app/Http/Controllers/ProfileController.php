<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\User;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    public function showAccountDetails()
    {

        $user = Auth::user();
        $userDetails = User::find($user->id);
        $appointments = Appointment::where('user_id', $user->id)->get();
        $orders = Order::query()->where('user_id', '=', Auth::id())->paginate(10);
        return view('frontend.profile.accountDetails', compact('user', 'appointments','orders'));
    }
}
