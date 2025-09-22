<!-- Header -->
<header class="header-v4">
    <!-- Header desktop -->
    <div class="container-menu-desktop">
        <div class="wrap-menu-desktop how-shadow1">
            <nav class="limiter-menu-desktop container d-flex justify-content-between align-items-center">
                <!-- Logo -->
                <a href="{{ route('home.index') }}" class="logo">Delani</a>

                <!-- CSS -->
                <style>
                    .logo {
                        text-decoration: none;
                        font-size: 36px;
                        font-weight: 800;
                        letter-spacing: 2px;
                        font-family: 'Poppins', sans-serif;
                        text-transform: uppercase;
                        background: linear-gradient(90deg, #6a11cb, #2575fc, #ff7f50);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.15);
                        transition: all 0.4s ease;
                    }

                    .logo:hover {
                        background-position: 100% 0;
                        transform: scale(1.05) rotate(-1deg);
                        text-shadow: 3px 3px 8px rgba(0, 0, 0, 0.25);
                    }

                    .wrap-menu-desktop {
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        z-index: 999;
                        background: #ffffff;
                        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                        transition: background 0.3s;
                        padding: 10px 0;
                    }

                    .main-menu {
                        list-style: none;
                        display: flex;
                        align-items: center;
                        margin: 0;
                        padding: 0;
                    }

                    .main-menu li {
                        margin-left: 30px;
                        position: relative;
                    }

                    .main-menu li a {
                        text-decoration: none;
                        color: #333;
                        font-size: 15px;
                        font-weight: 500;
                        padding: 8px 12px;
                        transition: all 0.3s ease;
                    }

                    .main-menu li a:hover {
                        color: #1a73e8;
                        background: rgba(26, 115, 232, 0.05);
                        border-radius: 4px;
                    }

                    .main-menu li a::after {
                        content: '';
                        position: absolute;
                        width: 0;
                        height: 2px;
                        bottom: -5px;
                        left: 50%;
                        background: #1a73e8;
                        transition: width 0.3s ease, left 0.3s ease;
                    }

                    .main-menu li a:hover::after {
                        width: 100%;
                        left: 0;
                    }

                    .wrap-icon-header {
                        display: flex;
                        align-items: center;
                        gap: 15px;
                    }

                    .icon-header-item {
                        color: #555;
                        font-size: 22px;
                        transition: all 0.3s ease;
                        position: relative;
                    }

                    .icon-header-item:hover {
                        color: #1a73e8;
                        transform: scale(1.1);
                    }

                    .icon-header-item[data-notify]:hover::after {
                        content: attr(data-notify);
                        position: absolute;
                        top: -8px;
                        right: -8px;
                        background: #1a73e8;
                        color: white;
                        border-radius: 50%;
                        width: 16px;
                        height: 16px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 10px;
                    }

                    .dropdown-toggle {
                        font-size: 14px;
                        color: #333;
                        padding: 8px 15px;
                        border-radius: 20px;
                        background: #f5f7fa;
                        transition: all 0.3s ease;
                    }

                    .dropdown-toggle:hover {
                        background: #e9ecef;
                        color: #1a73e8;
                    }

                    .dropdown-menu {
                        border: none;
                        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                        border-radius: 8px;
                        padding: 5px 0;
                    }

                    .dropdown-item {
                        padding: 10px 20px;
                        transition: background 0.3s;
                    }

                    .dropdown-item:hover {
                        background: #f8f9fa;
                    }

                    .login-btn {
                        display: inline-block;
                        padding: 8px 18px;
                        font-size: 14px;
                        font-weight: 600;
                        color: #1a73e8;
                        background: #fff;
                        border: 2px solid #1a73e8;
                        border-radius: 6px;
                        text-decoration: none;
                        transition: all 0.3s ease;
                    }

                    .login-btn:hover {
                        color: #fff;
                        background: #1a73e8;
                        box-shadow: 0 4px 12px rgba(26, 115, 232, 0.4);
                        transform: translateY(-2px);
                    }

                    /* Responsive Design */
                    @media (max-width: 1024px) {
                        .main-menu li {
                            margin-left: 20px;
                        }

                        .main-menu li a {
                            font-size: 14px;
                            padding: 6px 10px;
                        }

                        .wrap-icon-header {
                            gap: 12px;
                        }

                        .icon-header-item {
                            font-size: 20px;
                        }
                    }

                    @media (max-width: 768px) {
                        .main-menu {
                            display: none;
                        }

                        .wrap-icon-header {
                            gap: 10px;
                        }

                        .logo {
                            font-size: 24px;
                        }

                        .wrap-header-mobile {
                            padding: 10px;
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                        }

                        .btn-show-menu-mobile {
                            margin-left: 10px;
                        }
                    }

                    @media (max-width: 576px) {
                        .logo {
                            font-size: 20px;
                        }

                        .wrap-icon-header {
                            gap: 8px;
                        }

                        .icon-header-item {
                            font-size: 18px;
                        }

                        .login-btn {
                            padding: 6px 12px;
                            font-size: 12px;
                        }

                        .dropdown-toggle {
                            padding: 6px 10px;
                            font-size: 12px;
                        }

                        .header-cart-item-img {
                            width: 50px;
                            height: 50px;
                        }
                    }

                    @media (max-width: 320px) {
                        .logo {
                            font-size: 18px;
                            letter-spacing: 1px;
                        }

                        .wrap-icon-header {
                            gap: 5px;
                        }

                        .icon-header-item {
                            font-size: 16px;
                        }

                        .login-btn {
                            padding: 4px 8px;
                            font-size: 10px;
                            border-width: 1px;
                        }

                        .wrap-header-mobile {
                            padding: 5px;
                        }

                        .header-cart-item-img {
                            width: 40px;
                            height: 40px;
                        }

                        .header-cart-item-txt {
                            font-size: 12px;
                        }

                        .action-btn {
                            padding: 4px 8px;
                            font-size: 10px;
                        }

                        .action-btn i {
                            margin-right: 3px;
                            font-size: 12px;
                        }
                    }
                </style>

                <!-- Menu desktop -->
                <div class="menu-desktop">
                    <ul class="main-menu">
                        <li class="active-menu">
                            <a href="{{ route('home.index') }}">Home</a>
                        </li>
                        <li>
                            <a href="{{ route('home.products') }}">Shop</a>
                        </li>
                        <li>
                            <a href="{{ route('home.about') }}">About</a>
                        </li>
                        <li>
                            <a href="{{ route('home.contact') }}">Contact</a>
                        </li>
                    </ul>
                </div>

                <!-- Icon header -->
                <div class="wrap-icon-header flex-w flex-r-m">
                    <!-- Search Icon -->
                    <div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 js-show-modal-search">
                        <i class="fas fa-search text-lg"></i>
                    </div>

                    <!-- Cart Icon -->
                    <div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti js-show-cart"
                        data-notify="{{ count($cartItems) }}">
                        <i class="fas fa-shopping-cart text-lg"></i>
                        @if (count($cartItems) > 0)
                            <span
                                class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full px-1">
                                {{ count($cartItems) }}
                            </span>
                        @endif
                    </div>

                    <!-- Wishlist Icon -->
                    <a href="#" class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti"
                        data-notify="0">
                        <i class="fas fa-heart text-lg"></i>
                    </a>

                    <style>
                        .icon-header-item span {
                            position: absolute;
                            top: -4px;
                            right: -4px;
                            font-size: 10px;
                            font-weight: bold;
                            line-height: 1;
                        }
                    </style>

                    @if (Auth::check())
                        <!-- ✅ User is logged in, show My Account dropdown -->
                        <div class="dropdown ms-3">
                            <a class="nav-link dropdown-toggle d-flex align-items-center text-dark fw-semibold"
                                href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="bi bi-person-circle fs-5 me-2 text-primary"></i>
                                <p class="m-0">Welcome, {{ Auth::user()->name }}</p>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="accountDropdown"
                                style="min-width: 200px; background-color: #ffffff; border-radius: 10px; border: 1px solid #e0e0e0;">
                                <li><a class="dropdown-item py-2 d-flex align-items-center text-dark"
                                        href="{{ route('user.profile') }}"><i
                                            class="bi bi-person me-3 text-secondary"></i> My Profile</a></li>
                                <li><a class="dropdown-item py-2 d-flex align-items-center text-dark"
                                        href="{{ route('orders.myOrders') }}"><i
                                            class="bi bi-bag me-3 text-success"></i> Orders</a></li>
                                <li><a class="dropdown-item py-2 d-flex align-items-center text-dark" href="#"><i
                                            class="bi bi-heart me-3 text-danger"></i> Wishlist</a></li>
                                <li><a class="dropdown-item py-2 d-flex align-items-center text-dark" href="#"><i
                                            class="bi bi-award me-3 text-info"></i> Rewards</a></li>
                                <li><a class="dropdown-item py-2 d-flex align-items-center text-dark" href="#"><i
                                            class="bi bi-gift me-3 text-primary"></i> Gift Cards</a></li>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="button" onclick="confirmLogout()"
                                        class="dropdown-item py-2 d-flex align-items-center text-dark bg-transparent border-0"><i
                                            class="fa-solid fa-right-from-bracket me-3 text-danger"></i> Logout</button>
                                </form>
                            </ul>
                        </div>
                    @else
                        <!-- ❌ User not logged in, show Sign Up/Login -->
                        <div class="dropdown ms-3">
                            <a href="{{ route('login') }}" class="login-btn">Login / Sign Up</a>
                        </div>
                    @endif
                </div>
            </nav>
        </div>
    </div>

    <!-- Header Mobile -->
    <div class="wrap-header-mobile">
        <a href="{{ route('home.index') }}" class="mobile-logo">Delani</a>

        <style>
            .mobile-logo {
                font-size: 20px;
                /* chhota aur mobile friendly */
                font-weight: 700;
                text-transform: uppercase;
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(90deg, #6a11cb, #2575fc, #ff7f50);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.15);
                transition: all 0.3s ease;
            }

            .mobile-logo:hover {
                transform: scale(1.03);
                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.25);
            }
        </style>

        <div class="wrap-icon-header flex-w flex-r-m m-r-15">
            <div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 js-show-modal-search">
                <i class="zmdi zmdi-search"></i>
            </div>
            <div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 icon-header-noti js-show-cart"
                data-notify="{{ count($cartItems) }}">
                <i class="zmdi zmdi-shopping-cart"></i>
            </div>
            <a href="#" class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 icon-header-noti"
                data-notify="0">
                <i class="zmdi zmdi-favorite-outline"></i>
            </a>
        </div>
        <div class="btn-show-menu-mobile hamburger hamburger--squeeze">
            <span class="hamburger-box"><span class="hamburger-inner"></span></span>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div class="menu-mobile">
        <ul class="main-menu-m">
            <li><a href="{{ route('home.index') }}">Home</a></li>
            <li><a href="{{ route('home.products') }}">Shop</a></li>
            <li><a href="{{ route('home.about') }}">About</a></li>
            <li><a href="{{ route('home.contact') }}">Contact</a></li>
            @auth
                <li>
                    <a href="#">My Account</a>
                    <ul class="sub-menu-m">
                        <li><a href="{{ route('user.profile') }}"><i class="bi bi-person me-2 text-secondary"></i> My
                                Profile</a></li>
                        <li><a href="#"><i class="bi bi-bag me-2 text-success"></i> Orders</a></li>
                        <li><a href="#"><i class="bi bi-heart me-2 text-danger"></i> Wishlist</a></li>
                        <li><a href="#"><i class="bi bi-award me-2 text-info"></i> Rewards</a></li>
                        <li><a href="#"><i class="bi bi-gift me-2 text-primary"></i> Gift Cards</a></li>
                        <li>
                            <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST">@csrf<button
                                    type="submit" class="dropdown-item text-danger bg-transparent border-0 px-3 py-2"><i
                                        class="fa-solid fa-right-from-bracket me-2"></i> Logout</button></form>
                        </li>
                    </ul>
                    <span class="arrow-main-menu-m"><i class="fa fa-angle-right" aria-hidden="true"></i></span>
                </li>
            @endguest
            @guest
                <li>
                    <a href="javascript:void(0);" class="toggle-submenu">My Account</a>
                    <ul class="sub-menu-m">
                        <li><a href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-2 text-success"></i>
                                Login</a></li>
                        <li><a href="{{ route('signup') }}"><i class="bi bi-person-plus me-2 text-primary"></i> Sign
                                Up</a></li>
                    </ul>
                    <span class="arrow-main-menu-m"><i class="fa fa-angle-right" aria-hidden="true"></i></span>
                </li>
            @endguest
        </ul>
    </div>

    <!-- Modal Search -->
    <div class="modal-search-header flex-c-m trans-04 js-hide-modal-search">
        <div class="container-search-header">
            <button class="flex-c-m btn-hide-modal-search trans-04 js-hide-modal-search">
                <img src="images/icons/icon-close2.png" alt="CLOSE">
            </button>
            <form class="wrap-search-header flex-w p-l-15">
                <button class="flex-c-m trans-04"><i class="zmdi zmdi-search"></i></button>
                <input class="plh3" type="text" name="search" placeholder="Search..."
                    style="border: 1px solid #ddd; border-radius: 4px; padding: 6px 12px; width: 100%; max-width: 200px;">
            </form>
        </div>
    </div>

    <!-- Cart -->
    <div class="wrap-header-cart js-panel-cart">
        <div class="s-full js-hide-cart"></div>
        <div class="header-cart flex-col-l p-3 p-md-4"
            style="background: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
            <div class="header-cart-title d-flex justify-content-between align-items-center border-bottom pb-2">
                <span class="h5 mb-0 font-weight-bold text-primary">🛒 Your Cart</span>
                <div class="fs-30 lh-10 pointer text-muted js-hide-cart"><i class="zmdi zmdi-close"></i></div>
            </div>
            <div class="header-cart-content js-pscroll mt-3">
                <ul class="header-cart-wrapitem w-100 list-unstyled">
                    @forelse($cartItems as $item)
                        <li class="header-cart-item d-flex flex-wrap align-items-start mb-3 pb-3 border-bottom">
                            <div class="header-cart-item-img rounded overflow-hidden shadow-sm"
                                style="width:70px; height:70px; flex-shrink:0;">
                                <img src="{{ asset('storage/' . $item->product->main_image) }}"
                                    alt="{{ $item->product->name }}" class="w-100 h-100 object-cover">
                            </div>
                            <div class="header-cart-item-txt pl-3 flex-grow-1">
                                <a href="#"
                                    class="d-block font-weight-bold text-dark mb-1">{{ $item->product->name }}</a>
                                <div class="text-muted small mb-1">Size: <strong>{{ $item->size ?? 'N/A' }}</strong> |
                                    Qty: <strong>{{ $item->quantity }}</strong></div>
                                <div class="d-flex flex-column mb-1">
                                    <div class="d-flex align-items-center flex-wrap">
                                        @if ($item->mrp > $item->selling_price)
                                            <span
                                                class="text-muted small mr-2"><s>₹{{ number_format($item->mrp * $item->quantity, 2) }}</s></span>
                                        @endif
                                        <span
                                            class="text-success font-weight-bold">₹{{ number_format($item->selling_price * $item->quantity, 2) }}</span>
                                        @if ($item->discount > 0)
                                            <span
                                                class="ml-2 badge badge-success">{{ rtrim(rtrim($item->discount, '0'), '.') }}%
                                                OFF</span>
                                        @endif
                                    </div>
                                    @if ($item->discount > 0)
                                        <small class="text-success">You save
                                            ₹{{ number_format(($item->mrp - $item->selling_price) * $item->quantity, 2) }}
                                            ({{ rtrim(rtrim($item->discount, '0'), '.') }}% off)
                                        </small>
                                    @endif
                                </div>
                                <div class="d-flex flex-wrap mt-2 align-items-center">
                                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST"
                                        class="mr-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="action-btn remove-btn btn-remove"
                                            data-id="{{ $item->id }}"><i class="zmdi zmdi-delete mr-1"></i>
                                            Remove</button>
                                    </form>
                                    <a href="#" class="action-btn buy-btn"><i class="fa fa-bolt mr-2"></i> Buy
                                        Now</a>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="text-center p-3">
                            <p class="text-muted mb-0">Your cart is empty</p>
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <style>
        /* Common Button Styles */
        .action-btn {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 500;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .remove-btn {
            background: #fff;
            color: #dc3545;
            border: 1px solid #ddd;
        }

        .remove-btn:hover {
            background: #fff5f5;
            color: #c82333;
            box-shadow: 0 2px 6px rgba(220, 53, 69, 0.2);
            transform: translateY(-1px);
        }

        .buy-btn {
            background: #1a73e8;
            color: white !important;
            border: none;
        }

        .buy-btn:hover {
            background: #1557b0;
            box-shadow: 0 2px 8px rgba(26, 115, 232, 0.3);
            transform: translateY(-1px);
        }

        .action-btn i {
            margin-right: 5px;
        }

        @media (max-width: 576px) {
            .action-btn {
                font-size: 12px;
                padding: 5px 10px;
            }

            .action-btn i {
                font-size: 14px;
            }

            .header-cart-item-img {
                width: 50px;
                height: 50px;
            }
        }

        @media (max-width: 320px) {
            .action-btn {
                padding: 4px 6px;
                font-size: 10px;
            }

            .action-btn i {
                margin-right: 2px;
                font-size: 10px;
            }

            .header-cart-item-img {
                width: 40px;
                height: 40px;
            }

            .header-cart-item-txt {
                font-size: 10px;
            }

            .badge {
                font-size: 10px;
                padding: 2px 4px;
            }
        }

        .swal2-container {
            z-index: 999999 !important;
        }
    </style>
</header>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://kit.fontawesome.com/a076d05399.js"></script>
<script>
    function confirmLogout() {
        Swal.fire({
            title: 'Are you sure?',
            text: 'You want to logout!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1a73e8',
            cancelButtonColor: '#dc3545',
            confirmButtonText: 'Yes, logout!'
        }).then((result) => {
            if (result.isConfirmed) document.getElementById('logout-form').submit();
        });
    }
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.btn-remove').forEach(function(button) {
            button.addEventListener('click', function() {
                let itemId = this.getAttribute('data-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This item will be removed from your cart.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#1a73e8',
                    confirmButtonText: 'Yes, remove it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/cart/${itemId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        }).then(res => res.json()).then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Removed!',
                                    text: data.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => location.reload());
                            } else Swal.fire('Error!', data.message, 'error');
                        }).catch(() => Swal.fire('Error!', 'Something went wrong.',
                            'error'));
                    }
                });
            });
        });
    });
</script>
