<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Razorpay\Api\Api;

class CheckoutController extends Controller
{
    // Step 1: Show Address Form
    public function showAddressForm(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $qty = max(1, (int) $request->query('qty', 1)); // default 1
        return view('frontend.checkout.address', compact('product', 'qty'));
    }


    // Step 2: Store Address
    public function storeAddress(Request $request, $productId)
    {
        $request->validate([
            'full_name'     => 'required|string|max:255',
            'phone'         => 'required|digits:10',
            'address_line1' => 'required|string|max:255',
            'city'          => 'required|string|max:100',
            'state'         => 'required|string|max:100',
            'pin_code'      => 'required|digits:6',
            'quantity'      => 'required|integer|min:1', // ✅
        ]);

        $billing = new Billing();
        $billing->user_id        = Auth::id();
        $billing->full_name      = $request->full_name;
        $billing->phone          = $request->phone;
        $billing->address_line1  = $request->address_line1;
        $billing->address_line2  = $request->address_line2;
        $billing->landmark       = $request->landmark;
        $billing->city           = $request->city;
        $billing->state          = $request->state;
        $billing->pin_code       = $request->pin_code;
        $billing->country        = 'India';
        $billing->payment_method = 'cod';
        $billing->total_amount   = Product::findOrFail($productId)->selling_price * $request->quantity; // optional
        $billing->save();

        // ✅ qty ke saath payment page par bhejo
        return redirect()->route('checkout.payment', ['productId' => $productId, 'qty' => $request->quantity]);
    }


    // Step 3: Payment Page
    public function showPaymentPage(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $qty = max(1, (int) $request->query('qty', 1));
        $total = $product->selling_price * $qty;

        return view('frontend.checkout.payment', compact('product', 'qty', 'total'));
    }


    public function placeOrder(Request $request)
    {
        $request->validate([
            'product_id'     => 'required|exists:products,id',
            'payment_method' => 'required|in:cod,upi,card,netbanking',
            'quantity'       => 'required|integer|min:1',
        ]);

        // Agar COD hai to direct order save hoga
        if ($request->payment_method === 'cod') {
            $product = Product::findOrFail($request->product_id);

            $order = new Order();
            $order->user_id      = Auth::id();
            $order->product_id   = $product->id;
            $order->quantity     = $request->quantity;
            $order->price        = $product->selling_price;
            $order->total_amount = $product->selling_price * $request->quantity;

            // User info
            $order->email = Auth::user()->email ?? null;
            $order->phone = Auth::user()->phone ?? '0000000000';

            // Unique order number
            $order->order_number   = 'ORD-' . strtoupper(uniqid());
            $order->payment_method = 'cod';
            $order->payment_status = 'pending';
            $order->order_status   = 'pending';

            // Billing/Shipping address
            $billing = Billing::where('user_id', Auth::id())->latest()->first();
            if ($billing) {
                $order->shipping_address = trim(($billing->address_line1 ?? '') . ' ' . ($billing->address_line2 ?? ''));
                $order->city             = $billing->city ?? 'N/A';
                $order->state            = $billing->state ?? 'N/A';
                $order->pin_code         = $billing->pin_code ?? '000000';
                $order->country          = $billing->country ?? 'India';
                $order->phone            = $billing->phone ?? $order->phone;
            } else {
                $order->shipping_address = 'N/A';
                $order->city             = 'N/A';
                $order->state            = 'N/A';
                $order->pin_code         = '000000';
                $order->country          = 'India';
            }

            $order->save();

            return redirect()->route('checkout.success', $order->id)
                ->with('success', 'Order placed successfully!');
        }

        // Online payments (UPI, Card, Netbanking) => handled by Razorpay popup
        return response()->json([
            'error' => 'This payment method will be processed by Razorpay'
        ], 400);
    }



    // ✅ Success page
    public function success(Order $order)
    {
        // Security: sirf apna order dekh sake user
        if ((int)$order->user_id !== (int)Auth::id()) {
            abort(403);
        }

        // Product name dikhane ke liye relation load
        $order->load('product');

        return view('frontend.checkout.success', compact('order'));
    }


    public function createRazorpayOrder(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity;
        $total = $product->selling_price * $quantity;

        $api = new Api(config('razorpay.key'), config('razorpay.secret'));

        $razorpayOrder = $api->order->create([
            'receipt' => 'order_rcptid_' . time(),
            'amount'  => $total * 100, // paise me
            'currency' => 'INR',
        ]);

        $order = new Order();
        $order->user_id = auth()->id();
        $order->product_id = $product->id;
        $order->quantity = $quantity;
        $order->price = $product->selling_price;
        $order->total_amount = $total;
        $order->payment_method = $request->payment_method ?? 'online';
        $order->payment_status = 'pending';
        $order->order_status = 'pending';
        $order->razorpay_order_id = $razorpayOrder->id;
        $order->phone = $request->phone ?? null;
        $order->order_number = 'ORD-' . strtoupper(uniqid());

        // ✅ Shipping Address fix for online payment
        $billing = Billing::where('user_id', Auth::id())->latest()->first();
        if ($billing) {
            $order->shipping_address = trim(($billing->address_line1 ?? '') . ' ' . ($billing->address_line2 ?? ''));
            $order->city             = $billing->city ?? 'N/A';
            $order->state            = $billing->state ?? 'N/A';
            $order->pin_code         = $billing->pin_code ?? '000000';
            $order->country          = $billing->country ?? 'India';
            $order->phone            = $billing->phone ?? $order->phone;
        } else {
            $order->shipping_address = 'N/A';
            $order->city             = 'N/A';
            $order->state            = 'N/A';
            $order->pin_code         = '000000';
            $order->country          = 'India';
        }

        $order->save();

        return response()->json([
            'order_id'       => $razorpayOrder['id'],
            'local_order_id' => $order->id,
            'amount'         => $total * 100,
            'key'            => config('razorpay.key'),
            'product'        => $product->name,
            'qty'            => $quantity
        ]);
    }




    public function verifyPayment(Request $request)
    {
        $request->validate([
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        $api = new Api(config('razorpay.key'), config('razorpay.secret'));

        try {
            $attributes = [
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id'  => $request->razorpay_payment_id,
                'razorpay_signature'   => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

            $order = Order::where('razorpay_order_id', $request->razorpay_order_id)->firstOrFail();
            $order->payment_status     = 'paid';
            $order->order_status       = 'confirmed';
            $order->razorpay_payment_id = $request->razorpay_payment_id;
            $order->razorpay_signature = $request->razorpay_signature;

            // ✅ Update email & transaction_id
            $order->email = Auth::user()->email ?? null;
            $order->transaction_id = $request->razorpay_payment_id;

            $order->save();

            return response()->json(['success' => true, 'order_id' => $order->id]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}
