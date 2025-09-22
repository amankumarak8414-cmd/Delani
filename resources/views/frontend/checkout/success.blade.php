@extends('layouts.masterLayout')

@section('content')
    <style>
        body {
            background: linear-gradient(135deg, #f4f7fb, #e6ecff);
            min-height: 165vh;
        }

        .s-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
            background: #fff;
            overflow: hidden;
        }

        .s-head {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: #fff;
            padding: 1.5rem;
            font-weight: 800;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .s-body {
            padding: 1.75rem;
        }

        .badge-p {
            background: #eef2ff;
            color: #4338ca;
            padding: .4rem .6rem;
            border-radius: 8px;
            font-weight: 700;
        }

        .kv {
            display: flex;
            justify-content: space-between;
            padding: .7rem 0;
            border-bottom: 1px solid #edf2f7;
        }

        .kv:last-child {
            border-bottom: 0;
        }

        .btn-primary {
            border-radius: 12px;
            padding: .9rem 1.4rem;
            font-weight: 700;
            background: linear-gradient(135deg, #4c6ef5, #6a11cb);
            border: none;
            box-shadow: 0 6px 16px rgba(106, 17, 203, 0.3);
        }

        .btn-outline {
            border-radius: 12px;
            padding: .9rem 1.4rem;
            font-weight: 700;
            border: 2px solid #e5e7eb;
            background: #fff;
        }

        .big-check {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #22c55e;
            color: #fff;
            font-size: 28px;
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="s-card">
                    <div class="s-head">
                        <div class="big-check"><i class="fas fa-check"></i></div>
                        <div>Order Successful</div>
                    </div>
                    <div class="s-body">
                        <p class="mb-1">Thank you! Your order has been placed successfully.</p>
                        <p class="mb-4">A confirmation has been recorded with the details below.</p>

                        <div class="mb-3">
                            <span class="badge-p">Order # {{ $order->order_number }}</span>
                        </div>

                        <div class="kv">
                            <div>Product</div>
                            <div><strong>{{ optional($order->product)->name ?? 'Product' }}</strong></div>
                        </div>
                        <div class="kv">
                            <div>Quantity</div>
                            <div><strong>{{ $order->quantity }}</strong></div>
                        </div>
                        <div class="kv">
                            <div>Price</div>
                            <div><strong>₹{{ number_format($order->price, 2) }}</strong></div>
                        </div>
                        <div class="kv">
                            <div>Total Amount</div>
                            <div><strong>₹{{ number_format($order->total_amount, 2) }}</strong></div>
                        </div>
                        <div class="kv">
                            <div>Payment Method</div>
                            <div><strong>{{ strtoupper($order->payment_method) }}</strong></div>
                        </div>
                        <div class="kv">
                            <div>Payment Status</div>
                            <div><strong>{{ ucfirst($order->payment_status) }}</strong></div>
                        </div>
                        <div class="kv">
                            <div>Order Status</div>
                            <div><strong>{{ ucfirst($order->order_status) }}</strong></div>
                        </div>

                        {{-- ✅ Email & Transaction ID --}}
                        @if ($order->email)
                            <div class="kv">
                                <div>Email</div>
                                <div><strong>{{ $order->email }}</strong></div>
                            </div>
                        @endif
                        @if ($order->transaction_id)
                            <div class="kv">
                                <div>Transaction ID</div>
                                <div><strong>{{ $order->transaction_id }}</strong></div>
                            </div>
                        @endif

                        <div class="mt-4">
                            <h6 class="mb-2" style="font-weight:800;">Shipping Address</h6>
                            <div>{{ $order->shipping_address }}</div>
                            <div>{{ $order->city }}, {{ $order->state }} - {{ $order->pin_code }}</div>
                            <div>{{ $order->country }}</div>
                            @if ($order->phone)
                                <div class="mt-2">Phone: <strong>{{ $order->phone }}</strong></div>
                            @endif
                        </div>

                        <div class="d-flex gap-2 mt-4" style="gap:12px; flex-wrap:wrap;">
                            <a href="{{ route('home.index') }}" class="btn btn-primary">
                                <i class="fas fa-home mr-1"></i> Go to Home
                            </a>
                            <a href="{{ route('home.index') }}" class="btn btn-outline">
                                Continue Shopping
                            </a>
                        </div>

                        <p class="text-muted mt-3 mb-0" style="font-size:.9rem;">
                            Need help? Contact support with your Order # for faster assistance.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
