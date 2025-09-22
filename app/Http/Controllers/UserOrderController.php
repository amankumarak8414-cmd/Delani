<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserOrderController extends Controller
{
    public function myOrders()
    {
        $orders = Auth::user()->orders;
        return view('frontend.user-profile.orders', compact('orders'));
    }
    public function cancelOrder($id)
    {
        $order = Order::where('id', $id)->where('user_id', Auth::id())->first();

        if (!$order) {
            return redirect()->route('orders.myOrders')->with('error', 'Order not found!');
        }

        if (in_array($order->order_status, ['pending', 'processing'])) {
            $order->order_status = 'cancelled';
            $order->save();

            return redirect()->route('orders.myOrders')->with('success', 'Your order has been cancelled successfully!');
        }

        return redirect()->route('orders.myOrders')->with('error', 'This order cannot be cancelled!');
    }
}
