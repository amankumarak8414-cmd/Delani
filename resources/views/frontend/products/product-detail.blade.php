@extends('layouts.masterLayout')

@section('content')
    <style>
        .js-addcart-detail {
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            color: #fff;
            background: linear-gradient(45deg, #ff6f00, #ffca28);
            border: none;
            padding: 12px 24px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }

        .js-addcart-detail:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .js-buynow-detail {
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            color: #fff;
            background: linear-gradient(45deg, #0288d1, #4fc3f7);
            border: none;
            padding: 12px 24px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }

        .js-buynow-detail:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 576px) {
            .size-101 {
                font-size: 14px;
                padding: 10px 20px;
            }
        }

        .btn-add-cart,
        .btn-buy-now {
            width: 120px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            padding: 8px 12px;
        }

        .btn {
            min-width: 150px;
            padding: 10px 20px;
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .btn {
                min-width: 100%;
                font-size: 15px;
            }
        }
    </style>
    <!-- breadcrumb -->
    <div class="container">
        <div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
            <a href="{{ route('home.index') }}" class="stext-109 cl8 hov-cl1 trans-04">
                Home
                <i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
            </a>

            <a href="{{ route('home.products') }}" class="stext-109 cl8 hov-cl1 trans-04">
                Men
                <i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
            </a>

            <span class="stext-109 cl4">
                Lightweight Jacket
            </span>
        </div>
    </div>


    <!-- Product Detail -->
    <section class="sec-product-detail bg0 p-t-65 p-b-60">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-lg-7 p-b-30">
                    <div class="p-l-25 p-r-30 p-lr-0-lg">
                        <div class="wrap-slick3 flex-sb flex-w">
                            <div class="wrap-slick3-dots"></div>
                            <div class="wrap-slick3-arrows flex-sb-m flex-w"></div>

                            <div class="slick3 gallery-lb">
                                @php
                                    $galleryImages = json_decode($product->gallery_images, true);
                                @endphp

                                @if (!empty($galleryImages))
                                    @foreach ($galleryImages as $imagePath)
                                        @php
                                            // Windows ka "\" ko "/" me convert karo
                                            $imagePath = str_replace('\\', '/', $imagePath);
                                        @endphp
                                        <div class="item-slick3" data-thumb="{{ asset('storage/' . $imagePath) }}">
                                            <div class="wrap-pic-w pos-relative">
                                                <img src="{{ asset('storage/' . $imagePath) }}" alt="{{ $product->name }}">

                                                <a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04"
                                                    href="{{ asset('storage/' . $imagePath) }}">
                                                    <i class="fa fa-expand"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="col-md-6 col-lg-5 p-b-30">
                    <div class="p-r-50 p-t-5 p-lr-0-lg">

                        <!-- Product Name -->
                        <h4 class="mtext-105 cl2 js-name-detail p-b-14">
                            {{ $product->name }}
                        </h4>

                        @php
                            $discount = 0;
                            if ($product->mrp > 0 && $product->mrp > $product->selling_price) {
                                $discount = round((($product->mrp - $product->selling_price) / $product->mrp) * 100);
                            }
                        @endphp

                        <div class="product-price">
                            @if ($product->mrp > $product->selling_price)
                                <span class="old-price text-muted"
                                    style="text-decoration: line-through; font-size:16px; margin-right: 8px;">
                                    ₹{{ number_format($product->mrp, 2) }}
                                </span>
                            @endif

                            <!-- Selling Price (Dynamic Update) -->
                            <span class="selling-price" style="font-size:20px; font-weight:600; color:#222;">
                                ₹{{ number_format($product->selling_price, 2) }}
                            </span>

                            @if ($discount > 0)
                                <span class="discount" style="color:red; font-weight:600; margin-left: 8px;">
                                    ({{ $discount }}% OFF)
                                </span>
                            @endif
                        </div>

                        <!-- Short Description -->
                        <p class="stext-102 cl3 p-t-23">
                            {{ $product->short_description }}
                        </p>

                        <!-- Size Selection -->
                        <div class="p-t-33">
                            <div class="flex-w flex-r-m p-b-10">
                                <div class="size-203 flex-c-m respon6">
                                    Size
                                </div>

                                <div class="size-204 respon6-next">
                                    <div class="rs1-select2 bor8 bg0">
                                        <select class="js-select2" name="size">
                                            <option value="">Choose an option</option>
                                            @foreach (explode(',', $product->size) as $size)
                                                <option value="{{ trim($size) }}">{{ trim($size) }}</option>
                                            @endforeach
                                        </select>

                                        <div class="dropDownSelect2"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Color Selection -->
                            <div class="flex-w flex-r-m p-b-10">
                                <div class="size-203 flex-c-m respon6">
                                    Color
                                </div>

                                <div class="size-204 respon6-next">
                                    <div class="rs1-select2 bor8 bg0">
                                        <select class="js-select2" name="color">
                                            <option>Choose an option</option>
                                            @foreach (explode(',', $product->color) as $color)
                                                <option>{{ trim($color) }}</option>
                                            @endforeach
                                        </select>
                                        <div class="dropDownSelect2"></div>
                                    </div>
                                </div>
                            </div>


                            <!-- Size Selection -->
                            <div class="p-t-33">
                                <!-- Quantity and Buttons -->
                                <div class="flex-w flex-r-m p-b-10">
                                    <div class="size-204 flex-w flex-m respon6-next">
                                        <div class="wrap-num-product flex-w m-r-20 m-tb-10">

                                            <!-- Minus Button -->
                                            <div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m disabled"
                                                id="btn-minus">
                                                <i class="fs-16 zmdi zmdi-minus"></i>
                                            </div>

                                            <!-- Quantity Input -->
                                            <input class="mtext-104 cl3 txt-center num-product" type="text"
                                                name="quantity" value="1" readonly>

                                            <!-- Plus Button -->
                                            <div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m" id="btn-plus">
                                                <i class="fs-16 zmdi zmdi-plus"></i>
                                            </div>
                                        </div>


                                        <div class="d-flex flex-wrap justify-content-center mt-3 gap-3">
                                            <!-- Add to Cart Button -->
                                            <button class="btn btn-primary js-addcart-detail"
                                                data-id="{{ $product->id }}">
                                                <i class="fa fa-shopping-cart mr-2"></i> Add to Cart
                                            </button>

                                            <!-- jQuery -->
                                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                                            <!-- SweetAlert2 -->
                                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

                                            <script>
                                                $(document).ready(function() {
                                                    let qtyInput = $(".num-product");
                                                    let minusBtn = $("#btn-minus");
                                                    let plusBtn = $("#btn-plus");
                                                    let maxQty = 10;

                                                    let basePrice = {{ $product->selling_price }}; // Base selling price
                                                    let baseMrp = {{ $product->mrp ?? $product->selling_price }}; // Base MRP

                                                    let sellingPriceEl = $(".selling-price");
                                                    let oldPriceEl = $(".old-price");

                                                    // Remove theme ke already attached click events
                                                    plusBtn.off("click");
                                                    minusBtn.off("click");

                                                    function toggleButtons() {
                                                        let current = parseInt(qtyInput.val());
                                                        if (current <= 1) {
                                                            minusBtn.addClass("disabled");
                                                        } else {
                                                            minusBtn.removeClass("disabled");
                                                        }
                                                        if (current >= maxQty) {
                                                            plusBtn.addClass("disabled");
                                                        } else {
                                                            plusBtn.removeClass("disabled");
                                                        }
                                                    }

                                                    // Price Update Function (MRP + Selling Price)
                                                    function updatePrice() {
                                                        let current = parseInt(qtyInput.val());
                                                        let totalSelling = basePrice * current;
                                                        let totalMrp = baseMrp * current;

                                                        // Update Selling Price
                                                        sellingPriceEl.text("₹" + totalSelling.toFixed(2));

                                                        // Update MRP (if available)
                                                        if (oldPriceEl.length > 0) {
                                                            oldPriceEl.text("₹" + totalMrp.toFixed(2));
                                                        }
                                                    }

                                                    // Minus button
                                                    minusBtn.on("click", function(e) {
                                                        e.preventDefault();
                                                        let current = parseInt(qtyInput.val());
                                                        if (current > 1) {
                                                            qtyInput.val(current - 1);
                                                        }
                                                        toggleButtons();
                                                        updatePrice();
                                                    });

                                                    // Plus button
                                                    plusBtn.on("click", function(e) {
                                                        e.preventDefault();
                                                        let current = parseInt(qtyInput.val());
                                                        if (current < maxQty) {
                                                            qtyInput.val(current + 1);
                                                        }
                                                        toggleButtons();
                                                        updatePrice();
                                                    });

                                                    // Add to Cart
                                                    $(document).on("click", ".js-addcart-detail", function() {
                                                        let product_id = $(this).data("id");
                                                        let quantity = parseInt(qtyInput.val());

                                                        // ✅ Size & Color le liya
                                                        let size = $("select[name='size']").val();
                                                        let color = $("select[name='color']").val();

                                                        if (size === "") size = null;
                                                        if (color === "") color = null;

                                                        $.ajax({
                                                            url: "{{ route('cart.store') }}",
                                                            type: "POST",
                                                            data: {
                                                                _token: "{{ csrf_token() }}",
                                                                product_id: product_id,
                                                                quantity: quantity,
                                                                size: size,
                                                                color: color,
                                                            },
                                                            success: function(response) {
                                                                if (response.success) {
                                                                    Swal.fire({
                                                                        position: "center",
                                                                        icon: "success",
                                                                        title: response.message,
                                                                        showConfirmButton: false,
                                                                        timer: 1500,
                                                                        timerProgressBar: true,
                                                                    }).then(() => {
                                                                        location.reload(); // ✅ success ke baad refresh
                                                                    });
                                                                } else {
                                                                    Swal.fire({
                                                                        position: "center",
                                                                        icon: "info",
                                                                        title: response.message,
                                                                        showConfirmButton: true,
                                                                    }).then(() => {
                                                                        location
                                                                    .reload(); // ✅ already cart me hai tab bhi refresh
                                                                    });
                                                                }
                                                            },
                                                            error: function() {
                                                                Swal.fire({
                                                                    icon: "error",
                                                                    title: "Oops...",
                                                                    text: "Something went wrong! Please try again.",
                                                                });
                                                            },
                                                        });

                                                    });

                                                    // Initial state
                                                    toggleButtons();
                                                    updatePrice();
                                                });
                                            </script>


                                            <!-- Buy Now Button -->
                                            <a href="javascript:void(0)" class="btn btn-warning js-buynow-detail"
                                                id="btn-buy-now">
                                                <i class="fa fa-bolt mr-2"></i> Buy Now
                                            </a>

                                            <script>
                                                document.getElementById('btn-buy-now').addEventListener('click', function() {
                                                    const qty = parseInt(document.querySelector('.num-product').value || '1', 10);
                                                    const url = "{{ route('checkout.address', $product->id) }}" + "?qty=" + qty;
                                                    window.location.href = url;
                                                });
                                            </script>


                                        </div>
                                    </div>
                                </div>

                                <style>
                                    /* Disabled state styling like Flipkart */
                                    .btn-num-product-down.disabled,
                                    .btn-num-product-up.disabled {
                                        opacity: 0.5;
                                        pointer-events: none;
                                    }
                                </style>
                            </div>
                        </div>
                    </div>



                </div>

                <div class="bor10 m-t-50 p-t-43 p-b-40">
                    <!-- Tab01 -->
                    <div class="tab01">
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item p-b-10">
                                <a class="nav-link active" data-toggle="tab" href="#description"
                                    role="tab">Description</a>
                            </li>

                            <li class="nav-item p-b-10">
                                <a class="nav-link" data-toggle="tab" href="#information" role="tab">Additional
                                    information</a>
                            </li>

                            <li class="nav-item p-b-10">
                                <a class="nav-link" data-toggle="tab" href="#reviews" role="tab">Reviews (1)</a>
                            </li>
                        </ul>

                        <!-- Tab panes -->
                        <div class="tab-content p-t-43">
                            <!-- - -->
                            <div class="tab-pane fade show active" id="description" role="tabpanel">
                                <div class="how-pos2 p-lr-15-md">
                                    <p class="stext-102 cl6">
                                        Aenean sit amet gravida nisi. Nam fermentum est felis, quis feugiat nunc fringilla
                                        sit amet. Ut in blandit ipsum. Quisque luctus dui at ante aliquet, in hendrerit
                                        lectus interdum. Morbi elementum sapien rhoncus pretium maximus. Nulla lectus enim,
                                        cursus et elementum sed, sodales vitae eros. Ut ex quam, porta consequat interdum
                                        in, faucibus eu velit. Quisque rhoncus ex ac libero varius molestie. Aenean tempor
                                        sit amet orci nec iaculis. Cras sit amet nulla libero. Curabitur dignissim, nunc nec
                                        laoreet consequat, purus nunc porta lacus, vel efficitur tellus augue in ipsum. Cras
                                        in arcu sed metus rutrum iaculis. Nulla non tempor erat. Duis in egestas nunc.
                                    </p>
                                </div>
                            </div>

                            <!-- - -->
                            <div class="tab-pane fade" id="information" role="tabpanel">
                                <div class="row">
                                    <div class="col-sm-10 col-md-8 col-lg-6 m-lr-auto">
                                        <ul class="p-lr-28 p-lr-15-sm">
                                            <li class="flex-w flex-t p-b-7">
                                                <span class="stext-102 cl3 size-205">
                                                    Weight
                                                </span>

                                                <span class="stext-102 cl6 size-206">
                                                    0.79 kg
                                                </span>
                                            </li>

                                            <li class="flex-w flex-t p-b-7">
                                                <span class="stext-102 cl3 size-205">
                                                    Dimensions
                                                </span>

                                                <span class="stext-102 cl6 size-206">
                                                    110 x 33 x 100 cm
                                                </span>
                                            </li>

                                            <li class="flex-w flex-t p-b-7">
                                                <span class="stext-102 cl3 size-205">
                                                    Materials
                                                </span>

                                                <span class="stext-102 cl6 size-206">
                                                    60% cotton
                                                </span>
                                            </li>

                                            <li class="flex-w flex-t p-b-7">
                                                <span class="stext-102 cl3 size-205">
                                                    Color
                                                </span>

                                                <span class="stext-102 cl6 size-206">
                                                    Black, Blue, Grey, Green, Red, White
                                                </span>
                                            </li>

                                            <li class="flex-w flex-t p-b-7">
                                                <span class="stext-102 cl3 size-205">
                                                    Size
                                                </span>

                                                <span class="stext-102 cl6 size-206">
                                                    XL, L, M, S
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- - -->
                            <div class="tab-pane fade" id="reviews" role="tabpanel">
                                <div class="row">
                                    <div class="col-sm-10 col-md-8 col-lg-6 m-lr-auto">
                                        <div class="p-b-30 m-lr-15-sm">
                                            <!-- Review -->
                                            <div class="flex-w flex-t p-b-68">
                                                <div class="wrap-pic-s size-109 bor0 of-hidden m-r-18 m-t-6">
                                                    <img src="{{ asset('images/avatar-01.jpg') }}" alt="AVATAR">
                                                </div>

                                                <div class="size-207">
                                                    <div class="flex-w flex-sb-m p-b-17">
                                                        <span class="mtext-107 cl2 p-r-20">
                                                            Ariana Grande
                                                        </span>

                                                        <span class="fs-18 cl11">
                                                            <i class="zmdi zmdi-star"></i>
                                                            <i class="zmdi zmdi-star"></i>
                                                            <i class="zmdi zmdi-star"></i>
                                                            <i class="zmdi zmdi-star"></i>
                                                            <i class="zmdi zmdi-star-half"></i>
                                                        </span>
                                                    </div>

                                                    <p class="stext-102 cl6">
                                                        Quod autem in homine praestantissimum atque optimum est, id
                                                        deseruit. Apud ceteros autem philosophos
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- Add review -->
                                            <form class="w-full">
                                                <h5 class="mtext-108 cl2 p-b-7">
                                                    Add a review
                                                </h5>

                                                <p class="stext-102 cl6">
                                                    Your email address will not be published. Required fields are marked *
                                                </p>

                                                <div class="flex-w flex-m p-t-50 p-b-23">
                                                    <span class="stext-102 cl3 m-r-16">
                                                        Your Rating
                                                    </span>

                                                    <span class="wrap-rating fs-18 cl11 pointer">
                                                        <i class="item-rating pointer zmdi zmdi-star-outline"></i>
                                                        <i class="item-rating pointer zmdi zmdi-star-outline"></i>
                                                        <i class="item-rating pointer zmdi zmdi-star-outline"></i>
                                                        <i class="item-rating pointer zmdi zmdi-star-outline"></i>
                                                        <i class="item-rating pointer zmdi zmdi-star-outline"></i>
                                                        <input class="dis-none" type="number" name="rating">
                                                    </span>
                                                </div>

                                                <div class="row p-b-25">
                                                    <div class="col-12 p-b-5">
                                                        <label class="stext-102 cl3" for="review">Your review</label>
                                                        <textarea class="size-110 bor8 stext-102 cl2 p-lr-20 p-tb-10" id="review" name="review"></textarea>
                                                    </div>

                                                    <div class="col-sm-6 p-b-5">
                                                        <label class="stext-102 cl3" for="name">Name</label>
                                                        <input class="size-111 bor8 stext-102 cl2 p-lr-20" id="name"
                                                            type="text" name="name">
                                                    </div>

                                                    <div class="col-sm-6 p-b-5">
                                                        <label class="stext-102 cl3" for="email">Email</label>
                                                        <input class="size-111 bor8 stext-102 cl2 p-lr-20" id="email"
                                                            type="text" name="email">
                                                    </div>
                                                </div>

                                                <button
                                                    class="flex-c-m stext-101 cl0 size-112 bg7 bor11 hov-btn3 p-lr-15 trans-04 m-b-10">
                                                    Submit
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg6 flex-c-m flex-w size-302 m-t-73 p-tb-15">
                <span class="stext-107 cl6 p-lr-25">
                    SKU: JAK-01
                </span>

                <span class="stext-107 cl6 p-lr-25">
                    Categories: Jacket, Men
                </span>
            </div>
    </section>


    <!-- Related Products -->
    <section class="sec-relate-product bg0 p-t-45 p-b-105">
        <div class="container">
            <div class="p-b-45">
                <h3 class="ltext-106 cl5 txt-center">
                    Related Products
                </h3>
            </div>

            <!-- Slide2 -->
            <div class="wrap-slick2">
                <div class="slick2">
                    <div class="item-slick2 p-l-15 p-r-15 p-t-15 p-b-15">
                        <!-- Block2 -->
                        <div class="block2">
                            <div class="block2-pic hov-img0">
                                <img src="{{ asset('images/product-01.jpg') }}" alt="IMG-PRODUCT">

                                <a href="#"
                                    class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1">
                                    Quick View
                                </a>
                            </div>

                            <div class="block2-txt flex-w flex-t p-t-14">
                                <div class="block2-txt-child1 flex-col-l ">
                                    <a href="product-detail.html" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                        Esprit Ruffle Shirt
                                    </a>

                                    <span class="stext-105 cl3">
                                        $16.64
                                    </span>
                                </div>

                                <div class="block2-txt-child2 flex-r p-t-3">
                                    <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                        <img class="icon-heart1 dis-block trans-04"
                                            src="{{ asset('images/icons/icon-heart-01.png') }}" alt="ICON">
                                        <img class="icon-heart2 dis-block trans-04 ab-t-l"
                                            src="{{ asset('images/icons/icon-heart-02.png') }}" alt="ICON">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="item-slick2 p-l-15 p-r-15 p-t-15 p-b-15">
                        <!-- Block2 -->
                        <div class="block2">
                            <div class="block2-pic hov-img0">
                                <img src="{{ asset('images/product-02.jpg') }}" alt="IMG-PRODUCT">

                                <a href="#"
                                    class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1">
                                    Quick View
                                </a>
                            </div>

                            <div class="block2-txt flex-w flex-t p-t-14">
                                <div class="block2-txt-child1 flex-col-l ">
                                    <a href="product-detail.html" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                        Herschel supply
                                    </a>

                                    <span class="stext-105 cl3">
                                        $35.31
                                    </span>
                                </div>

                                <div class="block2-txt-child2 flex-r p-t-3">
                                    <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                        <img class="icon-heart1 dis-block trans-04"
                                            src="{{ asset('images/icons/icon-heart-01.png') }}" alt="ICON">
                                        <img class="icon-heart2 dis-block trans-04 ab-t-l"
                                            src="{{ asset('images/icons/icon-heart-02.png') }}" alt="ICON">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="item-slick2 p-l-15 p-r-15 p-t-15 p-b-15">
                        <!-- Block2 -->
                        <div class="block2">
                            <div class="block2-pic hov-img0">
                                <img src="{{ asset('images/product-02.jpg') }}" alt="IMG-PRODUCT">

                                <a href="#"
                                    class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1">
                                    Quick View
                                </a>
                            </div>

                            <div class="block2-txt flex-w flex-t p-t-14">
                                <div class="block2-txt-child1 flex-col-l ">
                                    <a href="product-detail.html" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                        Only Check Trouser
                                    </a>

                                    <span class="stext-105 cl3">
                                        $25.50
                                    </span>
                                </div>

                                <div class="block2-txt-child2 flex-r p-t-3">
                                    <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                        <img class="icon-heart1 dis-block trans-04"
                                            src="{{ asset('images/icons/icon-heart-01.png') }}" alt="ICON">
                                        <img class="icon-heart2 dis-block trans-04 ab-t-l"
                                            src="{{ asset('images/icons/icon-heart-02.png') }}" alt="ICON">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="item-slick2 p-l-15 p-r-15 p-t-15 p-b-15">
                        <!-- Block2 -->
                        <div class="block2">
                            <div class="block2-pic hov-img0">
                                <img src="{{ asset('images/product-04.jpg') }}" alt="IMG-PRODUCT">

                                <a href="#"
                                    class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1">
                                    Quick View
                                </a>
                            </div>

                            <div class="block2-txt flex-w flex-t p-t-14">
                                <div class="block2-txt-child1 flex-col-l ">
                                    <a href="product-detail.html" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                        Classic Trench Coat
                                    </a>

                                    <span class="stext-105 cl3">
                                        $75.00
                                    </span>
                                </div>

                                <div class="block2-txt-child2 flex-r p-t-3">
                                    <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                        <img class="icon-heart1 dis-block trans-04"
                                            src="{{ asset('images/icons/icon-heart-01.png') }}" alt="ICON">
                                        <img class="icon-heart2 dis-block trans-04 ab-t-l"
                                            src="{{ asset('images/icons/icon-heart-02.png') }}" alt="ICON">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="item-slick2 p-l-15 p-r-15 p-t-15 p-b-15">
                        <!-- Block2 -->
                        <div class="block2">
                            <div class="block2-pic hov-img0">
                                <img src="{{ asset('images/product-05.jpg') }}" alt="IMG-PRODUCT">

                                <a href="#"
                                    class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1">
                                    Quick View
                                </a>
                            </div>

                            <div class="block2-txt flex-w flex-t p-t-14">
                                <div class="block2-txt-child1 flex-col-l ">
                                    <a href="product-detail.html" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                        Front Pocket Jumper
                                    </a>

                                    <span class="stext-105 cl3">
                                        $34.75
                                    </span>
                                </div>

                                <div class="block2-txt-child2 flex-r p-t-3">
                                    <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                        <img class="icon-heart1 dis-block trans-04"
                                            src="{{ asset('images/icons/icon-heart-01.png') }}" alt="ICON">
                                        <img class="icon-heart2 dis-block trans-04 ab-t-l"
                                            src="{{ asset('images/icons/icon-heart-02.png') }}" alt="ICON">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="item-slick2 p-l-15 p-r-15 p-t-15 p-b-15">
                        <!-- Block2 -->
                        <div class="block2">
                            <div class="block2-pic hov-img0">
                                <img src="{{ asset('images/product-06.jpg') }}" alt="IMG-PRODUCT">

                                <a href="#"
                                    class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1">
                                    Quick View
                                </a>
                            </div>

                            <div class="block2-txt flex-w flex-t p-t-14">
                                <div class="block2-txt-child1 flex-col-l ">
                                    <a href="product-detail.html" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                        Vintage Inspired Classic
                                    </a>

                                    <span class="stext-105 cl3">
                                        $93.20
                                    </span>
                                </div>

                                <div class="block2-txt-child2 flex-r p-t-3">
                                    <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                        <img class="icon-heart1 dis-block trans-04"
                                            src="{{ asset('images/icons/icon-heart-01.png') }}" alt="ICON">
                                        <img class="icon-heart2 dis-block trans-04 ab-t-l"
                                            src="{{ asset('images/icons/icon-heart-02.png') }}" alt="ICON">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="item-slick2 p-l-15 p-r-15 p-t-15 p-b-15">
                        <!-- Block2 -->
                        <div class="block2">
                            <div class="block2-pic hov-img0">
                                <img src="{{ asset('images/product-07.jpg') }}" alt="IMG-PRODUCT">

                                <a href="#"
                                    class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1">
                                    Quick View
                                </a>
                            </div>

                            <div class="block2-txt flex-w flex-t p-t-14">
                                <div class="block2-txt-child1 flex-col-l ">
                                    <a href="product-detail.html" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                        Shirt in Stretch Cotton
                                    </a>

                                    <span class="stext-105 cl3">
                                        $52.66
                                    </span>
                                </div>

                                <div class="block2-txt-child2 flex-r p-t-3">
                                    <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                        <img class="icon-heart1 dis-block trans-04"
                                            src="{{ asset('images/icons/icon-heart-01.png') }}" alt="ICON">
                                        <img class="icon-heart2 dis-block trans-04 ab-t-l"
                                            src="{{ asset('images/icons/icon-heart-02.png') }}" alt="ICON">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="item-slick2 p-l-15 p-r-15 p-t-15 p-b-15">
                        <!-- Block2 -->
                        <div class="block2">
                            <div class="block2-pic hov-img0">
                                <img src="{{ asset('images/product-08.jpg') }}" alt="IMG-PRODUCT">

                                <a href="#"
                                    class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1">
                                    Quick View
                                </a>
                            </div>

                            <div class="block2-txt flex-w flex-t p-t-14">
                                <div class="block2-txt-child1 flex-col-l ">
                                    <a href="product-detail.html" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                        Pieces Metallic Printed
                                    </a>

                                    <span class="stext-105 cl3">
                                        $18.96
                                    </span>
                                </div>

                                <div class="block2-txt-child2 flex-r p-t-3">
                                    <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                        <img class="icon-heart1 dis-block trans-04"
                                            src="{{ asset('images/icons/icon-heart-01.png') }}" alt="ICON">
                                        <img class="icon-heart2 dis-block trans-04 ab-t-l"
                                            src="{{ asset('images/icons/icon-heart-02.png') }}" alt="ICON">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
