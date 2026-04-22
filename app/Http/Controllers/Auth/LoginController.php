<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function authenticated(Request $request, $user)
    {
        if ($user->role == 'admin') {
            return redirect()->route('admin.dashboard.index');
        } elseif ($user->role == 'doctor') {
            return redirect()->route('doctor.dashboard');
        } 
         elseif ($user->role == 'labtechnician') {
            return redirect()->route('labtechnician.dashboard');
        } 
         elseif ($user->role == 'medic') {
            return redirect()->route('medic.dashboard');
        } 
        else {
            return redirect()->intended('/');
        }
    }

    public function showLoginForm()
    {
        session(['url.intended' => url()->previous()]);
        return view('auth.login');
    }

}
