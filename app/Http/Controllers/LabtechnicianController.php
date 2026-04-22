<?php

namespace App\Http\Controllers;

use App\Models\Labtechnician;
use App\Models\User;
use App\Models\Testreport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LabtechnicianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $labtechnicians = Labtechnician::paginate(10);
        return view('admin.labtechnician.index', compact('labtechnicians'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.labtechnician.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $labtechnician = new Labtechnician;
        $request->validate([
            'name' => 'required',
            'phone_no' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'confirmPassword' => 'required|min:8',

        ]);
        $labtechnician->name = $request->name;
        $labtechnician->email = $request->email;
        $labtechnician->phone_no = $request->phone_no;
        $labtechnician->save();

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = 'labtechnician';
        $user->password = bcrypt($request->password);
        $user->save();

        if ($labtechnician->save() && $user->save()) {
            $labtechnician->user_id = $user->id;
            $labtechnician->save();
        }

        return redirect()->route('labtechnician.index')->with('success', 'Labtechnician has been added');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $labtechnicians = new Labtechnician;
        $labtechnicians = $labtechnicians->where('id', $id)->first();
        return view('admin.labtechnician.view', compact('labtechnicians'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $labtechnicians = new Labtechnician;
        $labtechnicians = $labtechnicians->where('id', $id)->first();
        return view('admin.labtechnician.edit', compact('labtechnicians'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $labtechnicians = new Labtechnician;
        $labtechnicians = $labtechnicians->where('id', $id)->first();
        $labtechnicians->name = $request->name;
        $labtechnicians->email = $request->email;
        $labtechnicians->phone_no = $request->phone_no;
        $labtechnicians->update();
        return redirect()->route('labtechnician.index')->with('success', 'Labtechnician has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $labtechnicians = new Labtechnician;
        $labtechnicians = $labtechnicians->where('id', $id)->first();
        $labtechnicians->delete();
        return redirect()->route('labtechnician.index')->with('success', 'Labtechnician has been deleted');
    }

    public function viewDashboard()
    {
        if (Auth::user()->role == 'labtechnician') {

            $labtechnician = Auth::user();
            $userCount = User::count();
            $testreportCount = Testreport::count();
            return view('backend.dashboard', compact('testreportCount', 'userCount'));
        } else {
            return redirect()->route('login');
        }
    }
}
