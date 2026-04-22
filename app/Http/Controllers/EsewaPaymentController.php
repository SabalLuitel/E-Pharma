<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Xentixar\EsewaSdk\Esewa;

class EsewaPaymentController extends Controller
{
    public function pay(Request $request)
    {
        $carts = Cart::query()->where('user_id', '=', Auth::id())->get();
        $sum = 0;
        foreach ($carts as $cart) {
            $sum += $cart->quantity * $cart->medicine->unitprice;
        }
        if ($sum > 0) {
            $esewa = new Esewa();
            $esewa->config(route('esewa.check'), route('esewa.check'), $sum);
            $esewa->init();
        }
    }

    public function check(Request $request)
    {
        $esewa = new Esewa();
        $data =  $esewa->decode();
        if ($data) {
            if ($data["status"] === 'COMPLETE') {
                $carts = Cart::query()->where('user_id', '=', Auth::id())->get();
                $msg = 'Payment succesful';
                foreach ($carts as $cart) {
                    Order::query()->create([
                        'user_id' => Auth::id(),
                        'medicine_id' => $cart->medicine_id,
                        'quantity' => $cart->quantity,
                        'esewa_status' => 'Payed',
                        'price_per_item' => $cart->medicine->unitprice,
                        'total_amount' => $data['total_amount'],
                        'medicine_status' => 'ordered'
                    ]);
                    Payment::query()->create([
                        'user_id' => Auth::id(),
                        'transaction_code' => $data['transaction_code'],
                        'amount' => $cart->medicine->unitprice,
                        'quantity' => $cart->quantity,
                        'medicine_id' => $cart->medicine_id,
                    ]);
                    // Deduct inventory
                    Medicine::where('id', $cart->medicine_id)
                        ->decrement('quantity', $cart->quantity);
                    $cart->delete();
                }
                return redirect()->route('payment-success')->with('success', 'Payment success');
            }
        }
        return redirect()->route('payment-failed')->with('message', 'Ordered failed');
    }
    public function paySuccess()
    {
        $id = Auth()->id();
        $order = Order::where('user_id', $id)->first();
        $totalAmount = $order->total_amount;
        $datas = Payment::query()->where('user_id', '=', Auth::id())->get();
        return view('frontend.payment-success', compact('datas', 'totalAmount'));
    }
    public function payfailed()
    {
        $id = auth()->id();
        $datas = Cart::query()->where('id', $id)->get();
        return view('frontend.payment-failed', compact('datas'));
    }
}
