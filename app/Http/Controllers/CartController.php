<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index(Request $request)
    {
        // dd($request);
        if (Auth::check()) {
            $validate_data = $request->validate([
                'user_id' => 'required',
                'quantity' => 'required',
                'medicine_id' => 'required',
            ]);

            // Check if the combination of user_id and medicine_id already exists in the cart
            $existingCartItem = Cart::where('user_id', $validate_data['user_id'])
                ->where('medicine_id', $validate_data['medicine_id'])
                ->first();

            if ($existingCartItem) {
                // If the combination exists, update the quantity
                $existingCartItem->quantity += $validate_data['quantity'];
                $existingCartItem->save();
            } else {
                // If the combination doesn't exist, create a new record
                $newCartItem = new Cart;
                $newCartItem->user_id = $validate_data['user_id'];
                $newCartItem->quantity = $validate_data['quantity'];
                $newCartItem->medicine_id = $validate_data['medicine_id'];
                $newCartItem->save();
            }

            // Redirect to the menu with a success message
            return redirect('shop')->with('success', 'Your order has been added to the cart');
        } else {
            // User is not logged in, redirect to the login page
            return redirect('login')->with('error', 'Please log in to add items to the cart');
        }
    }
    public function destroy($id)
    {
        $cart = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();
        if ($cart) {
            $cart->delete();
        }
        return redirect('/cart')->with('success', 'Item removed from cart');
    }
}
