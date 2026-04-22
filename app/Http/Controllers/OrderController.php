<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }
    public function edit(string $id)
    {
        $order = new order;
        $order = $order->where('id', $id)->First();
        return view('admin.orders.edit', compact('order'));
    }
    public function show(string $id)
    {
        $order = new order;
        $order = $order->where('id', $id)->First();
        return view('admin.orders.view', compact('order'));
    }

    public function update(Request $request, string $id)
    {
        $orders = new order;
        $orders = $orders->where('id', $id)->First();
        $validate_data = $request->validate([
            'medicine_status' => 'required',
        ]);
        $orders->medicine_status = $validate_data['medicine_status'];

        $orders->update();
        return redirect('medic/orders')->with('message', 'Your data have been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::where('id', $id)->first();

        if ($order) {
            if ($order->medicine_status == 'Delivered') {
                // Status is 'delivered', proceed with deletion
                $order->delete();
                return redirect('medic/orders')->with(['message' => 'Order deleted successfully']);
            } else {
                // Status is not 'delivered', send an error message
                return redirect('medic/orders')->with(['error' => 'medicine is not "delivered". Cannot delete.']);
            }
        }
    }
}
