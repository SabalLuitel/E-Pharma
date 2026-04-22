<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Files;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $abouts = About::paginate(10);
        return view('admin.about.index', compact('abouts'));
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
        return view('admin.about.create', compact('files'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $abouts = new About;
        $request->validate([
            'img' => 'required',
            'sub_title' => 'required',
            'sub_desc' => 'required',
        ]);
        $abouts->sub_title = $request->sub_title;
        $abouts->sub_desc = $request->sub_desc;
        $abouts->img = $request->img;
        $abouts->save();
        return redirect()->route('about.index')->with('success', 'About has been added');
    }



    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $role = auth()->user()->role;
        $files = Files::whereHas('user', function ($query) use ($role) {
            $query->where('role', $role);
        })->paginate('8');
        $abouts = new About;
        $abouts = $abouts->where('id', $id)->first();
        return view('admin.about.view', compact('abouts', 'files'));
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
        $abouts = new About;
        $abouts = $abouts->where('id', $id)->first();
        return view('admin.about.edit', compact('abouts', 'files'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $abouts = new About;
        $abouts = $abouts->where('id', $id)->first();
        $request->validate([
            'img' => 'required',
            'sub_title' => 'required',
            'sub_desc' => 'required',
        ]);
        $abouts->sub_title = $request->sub_title;
        $abouts->sub_desc = $request->sub_desc;
        $abouts->img = $request->img;
        $abouts->update();
        return redirect()->route('about.index')->with('success', 'About has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $abouts = new About;
        $abouts = $abouts->where('id', $id)->first();
        $abouts->delete();
        return redirect()->route('about.index')->with('success', 'About has been deleted');
    }
}
