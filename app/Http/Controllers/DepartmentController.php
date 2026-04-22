<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Files;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::paginate(10);
        return view('admin.department.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $role = auth()->user()->role;
        $files = Files::whereHas('user', function ($query) use ($role) {
            $query->where('role', $role);
        })->paginate('8');
        return view('admin.department.create', compact('files'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        $departments = new Department;
        $request->validate([
            'img' => 'required | string',
            'about' => 'required | string',
            'description' => 'required | string',
            'depart_name' => 'required | string |max:100',
        ]);

        $departments->img = $request->img;
        $departments->description = $request->description;
        $departments->about = $request->about;
        $departments->depart_name = $request->depart_name;
        $departments->save();
        return redirect()->route('department.index')->with('success', 'Department has been added');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $departments = new Department;
        $departments = $departments->where('id', $id)->first();
        $role = auth()->user()->role;
        $files = Files::whereHas('user', function ($query) use ($role) {
            $query->where('role', $role);
        })->paginate('8');
        return view('admin.department.view', compact('departments', 'files'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $role = auth()->user()->role;
        $files = Files::whereHas('user', function ($query) use ($role) {
            $query->where('role', $role);
        })->paginate('8');
        $departments = new Department;
        $departments = $departments->where('id', $id)->first();
        return view('admin.department.edit', compact('departments', 'files'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $departments = new Department;
        $departments = $departments->where('id', $id)->first();
        $request->validate([
            'img' => 'required | string',
            'about' => 'required | string',
            'description' => 'required | string',
            'depart_name' => 'required | string |max:100',
        ]);
        $departments->description = $request->description;
        $departments->about = $request->about;
        $departments->depart_name = $request->depart_name;
        $departments->img = $request->img;

        $departments->update();
        return redirect()->route('department.index')->with('success', 'Department has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $departments = new Department;
        $departments = $departments->where('id', $id)->first();
        $departments->delete();
        return redirect()->route('department.index')->with('success', 'Department has been deleted');
    }
}
