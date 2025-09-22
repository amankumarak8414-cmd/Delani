@extends('layouts.masterLayout')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    <div class="container py-5">
        <h2 class="mb-4 fw-bold">My Orders</h2>

        @if ($orders->isEmpty())
            <div class="alert alert-info text-center shadow-sm rounded">
                <i class="bi bi-bag-x"></i> You have no orders yet.
            </div>
        @else
            @foreach ($orders as $order)
                <div class="card mb-4 border-0 shadow-sm rounded-3">
                    <div class="row g-0 p-3 align-items-center">

                        {{-- Product Image --}}
                        <div class="col-md-2 text-center">
                            <img src="{{ $order->product && $order->product->main_image
                                ? asset('storage/' . $order->product->main_image)
                                : 'https://via.placeholder.com/100' }}"
                                class="img-fluid rounded-3 border" alt="{{ optional($order->product)->name }}">
                        </div>

                        {{-- Product Details --}}
                        <div class="col-md-5 ps-3">
                            <h5 class="fw-semibold mb-1">{{ optional($order->product)->name }}</h5>
                            <div class="small text-muted">
                                @if (optional($order->product)->color)
                                    <p class="mb-1"><strong>Color:</strong> {{ $order->product->color }}</p>
                                @endif
                                @if (optional($order->product)->size)
                                    <p class="mb-1"><strong>Size:</strong> {{ $order->product->size }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Price & Qty --}}
                        <div class="col-md-1 text-center">
                            <p class="fw-bold text-dark mb-1">₹{{ number_format($order->price, 2) }}</p>
                            <p class="text-muted">Qty: {{ $order->quantity }}</p>
                        </div>

                        {{-- Total --}}
                        <div class="col-md-2 text-center">
                            <p class="fw-bold text-success mb-0">₹{{ number_format($order->total_amount, 2) }}</p>
                            <span class="small text-muted">Total</span>
                        </div>
                        {{-- Order Status --}}
                        <div class="col-md-2 text-center">
                            @if ($order->order_status == 'delivered')
                                <span class="badge bg-success px-3 py-2 rounded-pill">
                                    Delivered on {{ $order->updated_at->format('M d, Y') }}
                                </span>
                            @elseif($order->order_status == 'pending')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending</span>
                                {{-- Cancel button --}}
                                <form action="{{ route('orders.cancel', $order->id) }}" method="POST"
                                    class="cancel-order-form d-inline">
                                    @csrf
                                    <button type="button" class="btn btn-sm btn-outline-danger cancel-order-btn"
                                        data-id="{{ $order->id }}">
                                        Cancel Order
                                    </button>
                                </form>
                            @elseif($order->order_status == 'cancelled')
                                <span class="badge bg-danger px-3 py-2 rounded-pill">Cancelled</span>
                            @else
                                <span
                                    class="badge bg-secondary px-3 py-2 rounded-pill">{{ ucfirst($order->order_status) }}</span>
                            @endif
                        </div>


                    </div>
                </div>
            @endforeach
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".cancel-order-btn").forEach(button => {
                button.addEventListener("click", function(e) {
                    e.preventDefault();
                    let form = this.closest("form");

                    Swal.fire({
                        title: "Are you sure?",
                        text: "Do you really want to cancel this order?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: "Yes, Cancel it!",
                        cancelButtonText: "No, Keep it"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit(); // ✅ agar confirm kiya toh form submit hoga
                        }
                    });
                });
            });
        });
    </script>

    <script>
        // 3 seconds (3000ms) ke baad alert hide ho jayega
        setTimeout(() => {
            let alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                let bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 3000);
    </script>

@endsection
