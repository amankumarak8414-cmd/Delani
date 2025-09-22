@extends('adminLayouts.a-masterLayout')

@section('adminContent')
    <style>
        .gallery-thumb {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .gallery-thumb img {
            border-radius: 4px;
            border: 1px solid #ddd;
            padding: 2px;
        }
    </style>
    <!-- Site wrapper -->
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Right navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>
            <div class="navbar-nav pl-2">
                <ol class="breadcrumb p-0 m-0 bg-white">
                    <li class="breadcrumb-item"><a href="products.html">Products</a></li>
                    <li class="breadcrumb-item active">List</li>
                </ol>
            </div>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link p-0 pr-3" data-toggle="dropdown" href="#">
                        <img src="{{ asset('admin/img/avatar5.png') }}" class='img-circle elevation-2' width="40"
                            height="40" alt="">
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-3">
                        <h4 class="h4 mb-0"><strong>Mohit Singh</strong></h4>
                        <div class="mb-3">example@example.com</div>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-user-cog mr-2"></i> Settings
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-lock mr-2"></i> Change Password
                        </a>
                        <div class="dropdown-divider"></div>
                        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="button" onclick="confirmLogout()"
                                class="dropdown-item py-2 d-flex align-items-center text-dark bg-transparent border-0">
                                <i class="fa-solid fa-right-from-bracket me-3 text-danger"></i> Logout
                            </button>
                        </form>

                        <script>
                            function confirmLogout() {
                                Swal.fire({
                                    title: 'Are you sure?',
                                    text: 'You want to logout!',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Yes, logout!'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById('logout-form').submit(); // ✅ yeh important hai
                                    }
                                });
                            }
                        </script>
                        @if (session('logout_success'))
                            <script>
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Welcome',
                                    text: 'You have been logged out successfully.',
                                    confirmButtonColor: '#6c5ce7'
                                });
                            </script>
                        @endif

                    </div>
                </li>
            </ul>
        </nav>

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="#" class="brand-link">
                <img src="{{ asset('admin/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                    class="brand-image img-circle elevation-3" style="opacity: .8">
                <span class="brand-text font-weight-light">Triplex india Marketing</span>
            </a>
            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user (optional) -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class
                with font-awesome or any other icon font library -->
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.categories.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-file-alt"></i>
                                <p>Category</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.subcategories.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-file-alt"></i>
                                <p>Sub Category</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.brands.index') }}" class="nav-link">
                                <svg class="h-6 nav-icon w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 4v12l-4-2-4 2V4M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <p>Brands</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.banners.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-file-alt"></i>
                                <p>Banners</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-tag"></i>
                                <p>Products</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.shipping.index') }}" class="nav-link">
                                <!-- <i class="nav-icon fas fa-tag"></i> -->
                                <i class="fas fa-truck nav-icon"></i>
                                <p>Shipping</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-shopping-bag"></i>
                                <p>Orders</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.discounts.index') }}" class="nav-link">
                                <i class="nav-icon  fa fa-percent" aria-hidden="true"></i>
                                <p>Discount</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users.index') }}" class="nav-link">
                                <i class="nav-icon  fas fa-users"></i>
                                <p>Users</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.pages.index') }}" class="nav-link">
                                <i class="nav-icon  far fa-file-alt"></i>
                                <p>Pages</p>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>
        <!-- /.navbar -->
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid my-2">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Products</h1>
                        </div>
                        <div class="col-sm-6 text-right">
                            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">New Product</a>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </section>
            <!-- Main content -->
            <section class="content">
                <!-- Default box -->
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-tools">
                                <div class="input-group input-group" style="width: 250px;">
                                    <input type="text" name="table_search" class="form-control float-right"
                                        placeholder="Search">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Product name</th>
                                        <th>Slug</th>
                                        <th>SKU</th>
                                        <th>Category ID</th>
                                        <th>Subcategory ID</th>
                                        <th>Brand ID</th>
                                        <th>MRP</th>
                                        <th>Selling Price</th>
                                        <th>Stock Qty</th>
                                        <th>Short Desc</th>
                                        <th>Full Desc</th>
                                        <th>Main Image</th>
                                        <th>Gallery Images</th>
                                        <th>Color</th>
                                        <th>Size</th>
                                        <th>Variant</th>
                                        <th>Tags</th>
                                        <th>Return Policy</th>
                                        <th>COD</th>
                                        <th>Warranty</th>
                                        <th>Featured</th>
                                        <th>Trending</th>
                                        <th>New</th>
                                        <th>Status</th>
                                        <th>Status Icon</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $product)
                                        <tr>
                                            <td>{{ $product->id }}</td>
                                            <td>
                                                @if ($product->main_image)
                                                    <img src="{{ asset('storage/' . $product->main_image) }}"
                                                        width="50" class="img-thumbnail">
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->slug }}</td>
                                            <td>{{ $product->sku }}</td>
                                            <td>{{ $product->category_id }}</td>
                                            <td>{{ $product->subcategory_id }}</td>
                                            <td>{{ $product->brand_id }}</td>
                                            <td>{{ $product->mrp }}</td>
                                            <td>{{ $product->selling_price }}</td>
                                            <td>{{ $product->stock_quantity }}</td>
                                            <td>{{ $product->short_description }}</td>
                                            <td>{!! $product->full_description !!}</td>


                                            {{-- ✅ Main Image --}}
                                            <td>
                                                @if ($product->main_image && \Storage::disk('public')->exists($product->main_image))
                                                    <img src="{{ asset('storage/' . $product->main_image) }}"
                                                        width="60" class="img-thumbnail">
                                                @else
                                                    <span>N/A</span>
                                                @endif
                                            </td>

                                            {{-- ✅ Gallery Images --}}
                                            <td>
                                                @php
                                                    $galleryImages = json_decode($product->gallery_images, true);
                                                @endphp

                                                @if (!empty($galleryImages))
                                                    <div style="display: flex; flex-wrap: wrap; gap: 5px;">
                                                        @foreach ($galleryImages as $img)
                                                            @if (!empty($img) && \Storage::disk('public')->exists($img))
                                                                <img src="{{ asset('storage/' . $img) }}" width="50"
                                                                    height="50" class="img-thumbnail">
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>

                                            <td>{{ $product->color }}</td>
                                            <td>{{ $product->size }}</td>
                                            <td>{{ $product->variant }}</td>
                                            <td>{{ $product->tags }}</td>
                                            <td>{{ $product->return_policy }}</td>
                                            <td>{{ $product->cod_available ? 'Yes' : 'No' }}</td>
                                            <td>{{ $product->warranty_info }}</td>
                                            <td>{{ $product->is_featured ? 'Yes' : 'No' }}</td>
                                            <td>{{ $product->is_trending ? 'Yes' : 'No' }}</td>
                                            <td>{{ $product->is_new ? 'Yes' : 'No' }}</td>
                                            <td>{{ $product->status ? 'Active' : 'Inactive' }}</td>
                                            <td>
                                                @if ($product->status)
                                                    <span class="badge badge-success">✔ Active</span>
                                                @else
                                                    <span class="badge badge-danger">✘ Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <!-- Edit Button -->
                                                <a href="{{ route('admin.products.edit', $product->id) }}" title="Edit"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <!-- Delete Button -->
                                                <button onclick="confirmDelete({{ $product->id }})" type="button"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>

                                                <!-- Hidden Form -->
                                                <form id="delete-form-{{ $product->id }}"
                                                    action="{{ route('admin.products.destroy', $product->id) }}"
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>

                        </div>
                        <div class="card-footer clearfix">
                            <ul class="pagination pagination m-0 float-right">
                                <li class="page-item"><a class="page-link" href="#">«</a></li>
                                <li class="page-item"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item"><a class="page-link" href="#">»</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- /.card -->
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

    </div>
    <!-- ./wrapper -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You want to delete this product!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
