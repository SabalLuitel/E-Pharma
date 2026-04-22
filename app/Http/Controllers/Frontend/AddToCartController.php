<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\cart;
use App\Models\Medicine;
use Illuminate\Http\Request;

class AddToCartController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            $user_id = auth()->user()->id;
            $cart = cart::where('user_id', $user_id)->with('medicine')->get();
            $medicines = Medicine::where('quantity', '>', 0)->paginate(8);

            return view('frontend.cart', compact('cart', 'medicines', 'user_id'));
        } else {
            return redirect('/login')->with('error', 'Please log in to view your cart.');
        }
    }
}
