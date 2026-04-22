<?php

namespace App\Http\Controllers;

use App\Models\Files;
use App\Models\Medicine;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicines = Medicine::paginate(10);
        return view('admin.Medicine.index', compact('medicines'));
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
        return view('admin.Medicine.create', compact('files'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $medicine = new Medicine;
        $request->validate([
            'name' => 'required|max:100',
            'img' => 'required',
            'dose' => 'required|max:5|regex:/^[0-9]+$/',
            'description' => 'required',
            'quantity' => 'required|max:5|regex:/^[0-9]+$/',
            'unitprice' => 'required|max:5|regex:/^[0-9]+$/'
        ]);
        $medicine->name = $request->name;
        $medicine->img = $request->img;
        $medicine->dose = $request->dose;
        $medicine->description = $request->description;
        $medicine->quantity = $request->quantity;
        $medicine->unitprice = $request->unitprice;
        $medicine->save();
        return redirect()->route('medicine.index')->with('success', 'Medicine has been added w');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $medicine = new Medicine;
        $medicine = $medicine->where('id', $id)->first();
        $files = Files::paginate(9);

        return view('admin.Medicine.view', compact('medicine', 'files'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $medicine = new Medicine;
        $medicine = $medicine->where('id', $id)->first();
        $role = auth()->user()->role;
        $files = Files::whereHas('user', function ($query) use ($role) {
            $query->where('role', $role);
        })->paginate('8');
        return view('admin.Medicine.edit', compact('medicine', 'files'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $medicine = Medicine::query()->findOrFail($id);
        $request->validate([
            'name' => 'required|max:100',
            'img' => 'required',
            'dose' => 'required|max:5',
            'description' => 'required',
            'quantity' => 'required|max:4',
            'unitprice' => 'required|max:5'
        ]);
        $medicine->name = $request->name;
        $medicine->img = $request->img;
        $medicine->dose = $request->dose;
        $medicine->description = $request->description;
        $medicine->quantity = $request->quantity;
        $medicine->unitprice = $request->unitprice;
        $medicine->update();
        return redirect()->route('medicine.index')->with('success', 'Medicine has been Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $medicine = new Medicine;
        $medicine = $medicine->where('id', $id)->first();
        $medicine->delete();
        return redirect()->route('medicine.index')->with('success', 'medicine has been removed');
    }
    public function viewDashboard()
    {
        $currentDate = Carbon::now()->toDateString();
        if (Auth::user()->role == 'medic') {
            $user = Auth::user();
            $date = Carbon::now('Asia/Kathmandu');
            $medicine = medicine::query()->where('quantity', '<', 50)->paginate(16);
            $undeliveredOrder = Order::query()->where('medicine_status', '!=', 'delivered')->count();
            $newOrder = Order::query()
                ->where('medicine_status', '!=', 'delivered')
                ->whereDate('created_at', $currentDate)
                ->count();
            return view('backend.dashboard', compact('medicine', 'undeliveredOrder', 'newOrder'));
        } else {
            return redirect()->route('login');
        }
    }
    public function StockLowindex()
    {
        $medicines = medicine::query()->where('quantity', '<', 50)->paginate(16);
        return view('admin.Medicine.lowstock', compact('medicines'));
    }
}
