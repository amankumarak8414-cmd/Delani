@extends('layouts.masterLayout')

@section('content')
    <style>
        /* Product Card Styling */
        .product-card {
            transition: all 0.3s ease;
            border-radius: 10px;
            overflow: hidden;
            background-color: #fff;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.08);
        }

        /* Product Image Wrapper */
        .product-img-wrapper {
            display: block;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid #f0f0f0;
        }

        .product-img-wrapper img {
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-img-wrapper img {
            transform: scale(1.05);
        }

        /* Discount Badge */
        .discount-badge {
            font-size: 0.85rem;
            padding: 0.35em 0.6em;
            border-radius: 6px;
            font-weight: 600;
        }

        /* Product Title */
        .product-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.4rem;
            text-decoration: none;
        }

        .product-title:hover {
            color: #007bff;
        }

        /* Price Styling */
        .price {
            font-size: 1.05rem;
            font-weight: 700;
            color: #28a745;
        }

        .old-price {
            font-size: 0.9rem;
            color: #999;
            text-decoration: line-through;
            margin-left: 0.4rem;
        }

        .discount-text {
            font-size: 0.85rem;
            color: #dc3545;
            margin-left: 0.4rem;
        }

        /* Pagination Styling */
        .pagination .page-link {
            padding: 0.6rem 1rem;
            font-size: 0.95rem;
            color: #007bff;
            border-radius: 6px;
            border: 1px solid #dee2e6;
        }

        .pagination .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
            color: #fff;
        }

        .pagination .page-link:hover {
            background-color: #f8f9fa;
        }

        /* Load More Button */
        .hov-btn1 {
            transition: all 0.3s ease;
        }

        .hov-btn1:hover {
            background-color: #007bff !important;
            color: #fff !important;
            border-color: #007bff !important;
        }

        /* Responsive spacing fix */
        @media (max-width: 576px) {
            .product-card {
                margin-bottom: 1rem;
            }
        }
    </style>
    <section class="bg0 p-t-23 p-b-140">
        <div class="container">

            <div class="row g-3">
                @forelse ($products as $product)
                    @php
                        $discount = round((($product->mrp - $product->selling_price) / $product->mrp) * 100);
                    @endphp

                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card product-card h-100 border-0 shadow-sm">
                            <!-- Product Image -->
                            <a href="{{ route('home.projectDetails', ['slug' => $product->slug]) }}"
                                class="product-img-wrapper">

                                <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}"
                                    class="card-img-top p-2" style="height: 230px; object-fit: contain;">

                                @if ($discount > 0)
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-2 discount-badge">
                                        {{ $discount }}% off
                                    </span>
                                @endif
                            </a>

                            <!-- Product Details -->
                            <div class="card-body p-2">
                                <a href="{{ route('home.projectDetails', ['slug' => $product->slug]) }}"
                                    class="product-title d-block">
                                    {{ $product->name }}
                                </a>

                                <!-- Price -->
                                <div>
                                    <span class="price">₹{{ number_format($product->selling_price, 0) }}</span>
                                    @if ($product->mrp > $product->selling_price)
                                        <span class="old-price">₹{{ number_format($product->mrp, 0) }}</span>
                                    @endif
                                    @if ($discount > 0)
                                        <span class="discount-text">{{ $discount }}% off</span>
                                    @endif
                                </div>

                                <!-- Add Button -->
                                <div class="mt-2">
                                    <a href="{{ route('home.projectDetails', ['slug' => $product->slug]) }}"
                                        class="btn btn-primary w-100">
                                        Add
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h5 class="text-muted">No Products Found</h5>
                    </div>
                @endforelse
            </div>


            {{-- Pagination --}}
            @if ($products->hasPages())
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        {{-- Previous Page Link --}}
                        @if ($products->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">&laquo; Prev</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $products->previousPageUrl() }}" rel="prev">&laquo;
                                    Prev</a>
                            </li>
                        @endif

                        {{-- Page Numbers --}}
                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            @if ($page == $products->currentPage())
                                <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link"
                                        href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($products->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $products->nextPageUrl() }}" rel="next">Next
                                    &raquo;</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">Next &raquo;</span>
                            </li>
                        @endif
                    </ul>
                </nav>
            @endif

            <style>
                /* Equal height for all pagination items */
                .pagination .page-link {
                    padding: 0.75rem 1.25rem;
                    font-size: 1rem;
                    line-height: 1.5;
                }

                /* Make active page stand out */
                .pagination .page-item.active .page-link {
                    background-color: #007bff;
                    border-color: #007bff;
                    color: white;
                }

                /* On hover */
                .pagination .page-link:hover {
                    background-color: #f0f0f0;
                }
            </style>







            <!-- Load more -->
            <div class="flex-c-m flex-w w-full p-t-45">
                <a href="#" class="flex-c-m stext-101 cl5 size-103 bg2 bor1 hov-btn1 p-lr-15 trans-04">
                    Load More
                </a>
            </div>
        </div>
    </section>

@endsection
