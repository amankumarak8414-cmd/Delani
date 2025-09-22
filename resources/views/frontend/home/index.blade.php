@extends('layouts.masterLayout')

@section('content')


    <style>
        .banner-img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            object-position: center;
        }

        /* Tablet */
        @media (max-width: 768px) {
            .banner-img {
                height: 220px;
            }
        }

        /* Mobile */
        @media (max-width: 480px) {
            .banner-img {
                height: 180px;
            }
        }

        .card-img-cover {
            width: 100%;
            height: 300px;
            object-fit: cover;
            object-position: center;
        }

        @media (max-width: 768px) {
            .card-img-cover {
                height: 220px;
                /* Tablet */
            }
        }

        @media (max-width: 480px) {
            .card-img-cover {
                height: 180px;
                /* Mobile */
            }
        }

        .img-fixed-size {
            height: 250px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

        .img-fix-size {
            width: 100%;
            height: 250px;
            object-fit: contain;
            /* poori image dikhayega */
            background-color: #f5f5f5;
            /* white ya light gray background */
            border-radius: 5px;
        }

        .wrap-pic-w img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
        }

        /* Force background image responsiveness */
        .section-slide .item-slick1 {
            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
            width: 100%;
            height: 650px;
            /* Default desktop height */
        }

        /* Tablet view */
        @media (max-width: 768px) {
            .section-slide .item-slick1 {
                height: 320px !important;
            }

            .section-slide .ltext-101 {
                font-size: 18px !important;
            }

            .section-slide .ltext-201 {
                font-size: 28px !important;
            }

            .section-slide .p-t-100 {
                padding-top: 40px !important;
            }

            .section-slide .p-b-43 {
                padding-bottom: 20px !important;
            }

            .section-slide .size-101 {
                padding: 8px 12px !important;
                font-size: 14px !important;
            }
        }

        /* Mobile view */
        @media (max-width: 480px) {
            .section-slide .item-slick1 {
                height: 220px !important;
            }

            .section-slide .ltext-101 {
                font-size: 16px !important;
            }

            .section-slide .ltext-201 {
                font-size: 22px !important;
            }
        }

        /* Image Hover Zoom */
        .product-img-wrapper {
            position: relative;
            overflow: hidden;
            background: #fff;
        }

        .product-img-wrapper img {
            transition: transform 0.3s ease-in-out;
        }

        .product-img-wrapper:hover img {
            transform: scale(1.05);
        }

        /* Product Card */
        .product-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border-radius: 8px;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        }

        /* Discount Badge */
        .discount-badge {
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 4px;
        }

        /* Title */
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

        /* Prices */
        .price {
            font-size: 1.05rem;
            font-weight: 700;
            color: #28a745;
        }

        .old-price {
            font-size: 13px;
            color: #878787;
            text-decoration: line-through;
            margin-left: 4px;
        }

        .discount-text {
            font-size: 0.85rem;
            color: #dc3545;
            margin-left: 0.4rem;
        }


        .btn-add-cart,
        .btn-buy-now {
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
            min-width: 140px;
        }

        /* Hover Colors */
        .btn-add-cart {
            background-color: #28a745;
            color: #fff;
            border: none;
        }

        .btn-add-cart:hover {
            background-color: #218838;
        }

        .btn-buy-now {
            background-color: #ffc107;
            color: #000;
            border: none;
        }

        .btn-buy-now:hover {
            background-color: #e0a800;
        }

        /* Responsive for smaller screens */
        @media (max-width: 768px) {
            .d-flex {
                flex-direction: column;
                gap: 10px;
                align-items: stretch;
            }

            .btn-add-cart,
            .btn-buy-now {
                width: 100%;
                font-size: 15px;
                padding: 10px;
            }
        }

        .btn-add-cart,
        .btn-buy-now {
            transition: all 0.3s ease;
        }

        .btn-add-cart:hover,
        .btn-buy-now:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        @media (min-width: 992px) {
            .section-slide {
                margin-top: -40px;
                /* apne header ki height ke hisaab se adjust karo */
            }
        }
    </style>

    <!-- Slider -->
    <!-- Slider -->
    <section class="section-slide">
        <div class="wrap-slick1">
            <div class="slick1">

                <!-- Slide 1 -->
                <div class="item-slick1 slide1">
                    <div class="container h-full">
                        <div class="flex-col-l-m h-full p-t-100 p-b-30 respon5">
                            <div class="layer-slick1 animated visible-false" data-appear="fadeInDown" data-delay="0">
                                <span class="ltext-101 cl2 respon2">Household Essentials</span>
                            </div>
                            <div class="layer-slick1 animated visible-false" data-appear="fadeInUp" data-delay="800">
                                <h2 class="ltext-201 cl2 p-t-19 p-b-43 respon1">Daily Needs</h2>
                            </div>
                            <div class="layer-slick1 animated visible-false" data-appear="zoomIn" data-delay="1600">
                                <a href="{{ route('home.products') }}"
                                    class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04"
                                    style="background-color: #ff6f00; color: #fff;">Shop Now</a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="item-slick1 slide2">
                    <div class="container h-full">
                        <div class="flex-col-l-m h-full p-t-100 p-b-30 respon5">
                            <div class="layer-slick1 animated visible-false" data-appear="rollIn" data-delay="0">
                                <span class="ltext-101 cl2 respon2">Grocery Staples</span>
                            </div>
                            <div class="layer-slick1 animated visible-false" data-appear="lightSpeedIn" data-delay="800">
                                <h2 class="ltext-201 cl2 p-t-19 p-b-43 respon1">Rice, Wheat & Pulses</h2>
                            </div>
                            <div class="layer-slick1 animated visible-false" data-appear="zoomIn" data-delay="1600">
                                <a href="{{ route('home.products') }}"
                                    class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04"
                                    style="background-color: #ff6f00; color: #fff;">Shop Now</a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="item-slick1 slide3">
                    <div class="container h-full">
                        <div class="flex-col-l-m h-full p-t-100 p-b-30 respon5">
                            <div class="layer-slick1 animated visible-false" data-appear="rotateInDownLeft" data-delay="0">
                                <span class="ltext-101 cl2 respon2">Spices & Masalas</span>
                            </div>
                            <div class="layer-slick1 animated visible-false" data-appear="rotateInUpRight" data-delay="800">
                                <h2 class="ltext-201 cl2 p-t-19 p-b-43 respon1">Taste of Tradition</h2>
                            </div>
                            <div class="layer-slick1 animated visible-false" data-appear="zoomIn" data-delay="1600">
                                <a href="{{ route('home.products') }}"
                                    class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04"
                                    style="background-color: #ff6f00; color: #fff;">Shop Now</a>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Background images via CSS -->
    <style>
        .slide1 {
            background-image: url('images/slide-01.jpg');
        }

        .slide2 {
            background-image: url('images/slide-02.jpg');
        }

        .slide3 {
            background-image: url('images/slide-03.jpg');
        }

        .section-slide {
            height: 85vh;
            /* full screen height */
            overflow: hidden;
        }

        /* Default (Desktop / Laptop) */
        .section-slide,
        .slick1 .item-slick1 {
            height: 85vh;
            /* full screen height */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Tablet */
        @media (max-width: 768px) {

            .section-slide,
            .slick1 .item-slick1 {
                height: 60vh;
                /* thoda chhota */
            }
        }

        /* Mobile */
        @media (max-width: 480px) {

            .section-slide,
            .slick1 .item-slick1 {
                height: 35vh;
                /* 300px screen pe bhi cover hoga */
            }
        }
    </style>
    <!-- End Slider -->


    <!-- Grocery Banner Section -->
    <div class="container py-5">
        <div class="row g-4">

            <!-- Banner 1 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="banner-card card border-0 shadow-sm overflow-hidden rounded-4">
                    <div class="position-relative">
                        <img src="{{ asset('images/products/Best_cleaning_products.webp') }}" alt="Household Essentials"
                            class="w-100 banner-img">
                        <div class="banner-overlay position-absolute bottom-0 start-0 w-100 p-3 text-white">
                            <h5 class="mb-1 fw-bold">Household Essentials</h5>
                            <p class="mb-2 small">Clean & Shine Deals</p>
                            <a href="{{ route('home.products') }}" class="btn btn-warning btn-sm px-3 fw-bold">
                                Shop Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Banner 2 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="banner-card card border-0 shadow-sm overflow-hidden rounded-4">
                    <div class="position-relative">
                        <img src="{{ asset('images/products/Grocery-Staples.jpg.png') }}" alt="Grocery Staples"
                            class="w-100 banner-img">
                        <div class="banner-overlay position-absolute bottom-0 start-0 w-100 p-3 text-white">
                            <h5 class="mb-1 fw-bold">Grocery Staples</h5>
                            <p class="mb-2 small">Atta, Rice, Oil & More</p>
                            <a href="{{ route('home.products') }}" class="btn btn-warning btn-sm px-3 fw-bold">
                                Shop Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Banner 3 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="banner-card card border-0 shadow-sm overflow-hidden rounded-4">
                    <div class="position-relative">
                        <img src="{{ asset('images/products/Spices-Masalas.jpg.webp') }}" alt="Spices & Masalas"
                            class="w-100 banner-img">
                        <div class="banner-overlay position-absolute bottom-0 start-0 w-100 p-3 text-white">
                            <h5 class="mb-1 fw-bold">Spices & Masalas</h5>
                            <p class="mb-2 small">Taste That Brings Home</p>
                            <a href="{{ route('home.products') }}" class="btn btn-warning btn-sm px-3 fw-bold">
                                Shop Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Custom CSS -->
    <style>
        .banner-card {
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .banner-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .banner-img {
            height: 230px;
            /* fixed height */
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .banner-card:hover .banner-img {
            transform: scale(1.05);
        }

        .banner-overlay {
            background: linear-gradient(to top, rgba(0, 0, 0, 0.75), transparent);
            border-radius: 0 0 12px 12px;
        }

        .banner-overlay h5 {
            font-size: 1.1rem;
        }

        .banner-overlay p {
            font-size: 0.9rem;
        }

        .btn-warning {
            background: linear-gradient(135deg, #ff6f00, #ff9100);
            border: none;
            border-radius: 25px;
            transition: background 0.3s, transform 0.3s;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #ff4500, #ff6f00);
            transform: scale(1.05);
            color: #fff;
        }
    </style>





    <!-- Product Section -->
    <section class="bg-light py-5">
        <div class="container">

            <!-- Section Heading -->
            <div class="text-center mb-5">
                <h2 class="fw-bold position-relative d-inline-block" style="font-size: 2rem; color:#222;">
                    Featured Products
                    <span
                        style="display:block; height:4px; width:60px; background:#ff6f00; margin:auto; margin-top:6px; border-radius:3px;"></span>
                </h2>
                <p class="text-muted" style="font-size: 1rem; margin-top:8px;">
                    Explore the best deals curated just for you
                </p>
            </div>

            <!-- Products Grid -->
            <div class="row g-4">
                @forelse ($products as $product)
                    @php
                        $discount = round((($product->mrp - $product->selling_price) / $product->mrp) * 100);
                    @endphp

                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card product-card h-100 border-0 shadow-sm position-relative overflow-hidden rounded-4">

                            <!-- Product Image -->
                            <a href="{{ route('home.projectDetails', ['slug' => $product->slug]) }}"
                                class="product-img-wrapper d-block position-relative">
                                <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}"
                                    class="card-img-top p-2"
                                    style="height: 180px; object-fit: contain; transition: transform 0.3s;">

                                @if ($discount > 0)
                                    <span
                                        class="badge bg-warning text-dark position-absolute top-0 start-0 m-2 fw-bold shadow discount-badge">
                                        {{ $discount }}% OFF
                                    </span>
                                @endif
                            </a>

                            <!-- Product Details -->
                            <div class="card-body p-2 d-flex flex-column">
                                <!-- Product Title -->
                                <a href="{{ route('home.projectDetails', ['slug' => $product->slug]) }}"
                                    class="product-title d-block text-dark fw-semibold mb-1">
                                    {{ $product->name }}
                                </a>

                                <!-- Price -->
                                <div class="price-box mb-2 mt-auto">
                                    <span
                                        class="fw-bold text-primary fs-6">₹{{ number_format($product->selling_price, 0) }}</span>
                                    @if ($product->mrp > $product->selling_price)
                                        <span
                                            class="text-muted text-decoration-line-through ms-2">₹{{ number_format($product->mrp, 0) }}</span>
                                    @endif
                                </div>

                                <!-- Add Button -->
                                <a href="{{ route('home.projectDetails', ['slug' => $product->slug]) }}"
                                    class="btn w-100 text-white fw-bold add-btn">
                                    Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h5 class="text-muted">No Products Found</h5>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($products->hasPages())
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center flex-wrap">
                        <li class="page-item {{ $products->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $products->previousPageUrl() }}" rel="prev">&laquo;
                                Prev</a>
                        </li>
                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            <li class="page-item {{ $page == $products->currentPage() ? 'active' : '' }}">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endforeach
                        <li class="page-item {{ $products->hasMorePages() ? '' : 'disabled' }}">
                            <a class="page-link" href="{{ $products->nextPageUrl() }}" rel="next">Next &raquo;</a>
                        </li>
                    </ul>
                </nav>
            @endif

        </div>
    </section>

    <!-- Custom CSS -->
    <style>
        .product-card {
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
        }

        .product-title {
            font-size: 0.9rem;
            min-height: 40px;
            max-height: 40px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            /* ✅ ab 2 lines tak show hoga */
            -webkit-box-orient: vertical;
        }

        .add-btn {
            background: linear-gradient(135deg, #ff6f00, #ff9100);
            border-radius: 30px;
            transition: background 0.3s, transform 0.3s;
            padding: 0.45rem 0;
            font-size: 0.9rem;
        }

        .add-btn:hover {
            background: linear-gradient(135deg, #ff4500, #ff6f00);
            transform: scale(1.02);
        }

        @media (max-width: 576px) {
            .card-img-top {
                height: 150px;
            }

            .product-title {
                font-size: 0.85rem;
                min-height: 34px;
                max-height: 34px;
                -webkit-line-clamp: 2;
            }

            .add-btn {
                padding: 0.35rem 0;
                font-size: 0.85rem;
            }
        }
    </style>




@endsection
