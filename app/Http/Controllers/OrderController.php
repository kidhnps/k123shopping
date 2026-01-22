<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart');
        
        if(!$cart) {
            return redirect()->route('home')->with('error', '購物車是空的');
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'total_amount' => 0,
            'status' => 'pending'
        ]);

        $total = 0;

        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
            
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'price' => $details['price'],
                'quantity' => $details['quantity']
            ]);
        }

        $order->update(['total_amount' => $total]);
        session()->forget('cart');

        // Redirect to ECPay
        return redirect()->route('payment.pay', $order->id);
    }
}
