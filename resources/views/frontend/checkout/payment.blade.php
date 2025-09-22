@extends('layouts.masterLayout')

@section('content')
    <style>
        /* Page Background */
        body {
            background: linear-gradient(135deg, #f4f7fb, #e6ecff);
            min-height: 120vh;
        }

        /* Card */
        .payment-card {
            border-radius: 18px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            border: none;
            background: #fff;
            transition: all 0.3s ease;
        }

        .payment-card:hover {
            transform: translateY(-4px);
        }

        /* Card Header */
        .card-header {
            background: linear-gradient(135deg, #4c6ef5, #6a11cb);
            padding: 1.5rem;
            color: #fff;
            font-weight: 700;
            font-size: 1.3rem;
        }

        /* Section Title */
        .section-title {
            font-size: 1.05rem;
            font-weight: 700;
            margin: 2rem 0 1rem;
            padding-bottom: 0.6rem;
            border-bottom: 2px solid #edf2f7;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Form Controls */
        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 0.85rem;
            font-size: 0.95rem;
            border: 1px solid #e2e8f0;
            background: #fdfdfd;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6a11cb;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(106, 17, 203, 0.15);
        }

        /* Button */
        .btn-primary {
            border-radius: 12px;
            padding: 0.95rem 2.4rem;
            font-weight: 600;
            background: linear-gradient(135deg, #ff512f, #dd2476);
            border: none;
            box-shadow: 0 6px 16px rgba(221, 36, 118, 0.3);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #dd2476, #ff512f);
            box-shadow: 0 8px 20px rgba(221, 36, 118, 0.45);
            transform: translateY(-2px) scale(1.02);
        }

        /* Payment Tabs */
        .payment-tabs {
            display: flex;
            gap: 12px;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .payment-tab {
            flex: 1;
            padding: 0.8rem 1rem;
            text-align: center;
            border-radius: 10px;
            background: #f5f5f5;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
        }

        .payment-tab.active {
            background: #6a11cb;
            color: #fff;
            box-shadow: 0 4px 12px rgba(106, 17, 203, 0.3);
        }

        /* Payment Options */
        .payment-option {
            display: none;
            margin-top: 1rem;
        }

        .payment-option.active {
            display: block;
        }

        @media (max-width: 576px) {
            .btn-primary {
                width: 100%;
            }

            .payment-tabs {
                flex-direction: column;
            }
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="card payment-card">
                    <div class="card-header">
                        <i class="fas fa-credit-card mr-2"></i> Payment
                    </div>
                    <div class="card-body p-4">
                        <!-- Order Summary -->
                        <div class="section-title"><i class="fas fa-shopping-cart"></i> Order Summary</div>
                        <p><strong>Product:</strong> {{ $product->name }}</p>
                        <p><strong>Price (per item):</strong> ₹{{ number_format($product->selling_price, 2) }}</p>
                        <p><strong>Quantity:</strong> {{ $qty }}</p>
                        <p><strong>Total Amount:</strong> ₹{{ number_format($total, 2) }}</p>

                        <!-- Payment Method -->
                        <div class="section-title"><i class="fas fa-wallet"></i> Payment Method</div>
                        <div class="payment-tabs">
                            <div class="payment-tab active" data-target="cod">Cash on Delivery</div>
                            <div class="payment-tab" data-target="upi">UPI</div>
                            <div class="payment-tab" data-target="card">Card</div>
                            <div class="payment-tab" data-target="netbanking">Net Banking</div>
                        </div>

                        <form action="{{ route('checkout.placeOrder') }}" method="POST" class="needs-validation"
                            novalidate>
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="{{ old('quantity', $qty) }}">
                            <input type="hidden" name="payment_method" id="payment_method" value="cod">


                            <!-- COD -->
                            <div class="payment-option active" id="cod">
                                <p>Pay with Cash on Delivery when your order arrives.</p>
                            </div>

                            <!-- UPI -->
                            <div class="payment-option" id="upi">
                                <p>Proceed with UPI using Razorpay</p>
                            </div>

                            <!-- Card -->
                            <div class="payment-option" id="card">
                                <p>Proceed with Card using Razorpay</p>
                            </div>

                            <!-- Net Banking -->
                            <div class="payment-option" id="netbanking">
                                <p>Proceed with Net Banking using Razorpay</p>
                            </div>

                            <div class="text-right mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-check mr-1"></i> Pay Now
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const tabs = document.querySelectorAll('.payment-tab');
        const options = document.querySelectorAll('.payment-option');
        const paymentMethodInput = document.getElementById('payment_method');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs and options
                tabs.forEach(t => t.classList.remove('active'));
                options.forEach(o => o.classList.remove('active'));

                // Set active class to clicked tab and corresponding option
                tab.classList.add('active');
                document.getElementById(tab.dataset.target).classList.add('active');

                // ✅ Map payment methods
                if (tab.dataset.target === 'cod') {
                    paymentMethodInput.value = 'cod'; // COD for cash
                } else {
                    paymentMethodInput.value = 'online'; // All other methods -> online
                }
            });
        });
    </script>


    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        document.querySelector("form.needs-validation").addEventListener("submit", function(e) {
            e.preventDefault();
            let form = this;
            let method = document.getElementById("payment_method").value;

            if (method === "cod") {
                form.submit();
                return;
            }

            let data = new FormData(form);
            fetch("{{ route('razorpay.createOrder') }}", {
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: data
                })
                .then(res => res.json())
                .then(orderData => {
                    var options = {
                        "key": orderData.key,
                        "amount": orderData.amount,
                        "currency": "INR",
                        "name": "Triplex India Marketing",
                        "description": orderData.product,
                        "order_id": orderData.order_id,
                        "handler": function(response) {
                            fetch("{{ route('razorpay.verify') }}", {
                                    method: "POST",
                                    headers: {
                                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                        'Content-Type': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        razorpay_payment_id: response.razorpay_payment_id,
                                        razorpay_order_id: response.razorpay_order_id,
                                        razorpay_signature: response.razorpay_signature,
                                        product_id: "{{ $product->id }}",
                                        quantity: "{{ $qty }}",
                                        payment_method: method
                                    })
                                })
                                .then(res => res.json())
                                .then(res => {
                                    if (res.success) {
                                        window.location.href = "/checkout/success/" + res.order_id;
                                    } else {
                                        alert("Payment verification failed: " + res.error);
                                    }
                                });
                        },
                        "prefill": {
                            "email": "{{ auth()->user()->email ?? 'test@example.com' }}",
                            "contact": "{{ auth()->user()->phone ?? '9999999999' }}"
                        },
                        "theme": {
                            "color": "#3399cc"
                        }
                    };
                    var rzp1 = new Razorpay(options);
                    rzp1.open();
                });
        });
    </script>
@endsection
