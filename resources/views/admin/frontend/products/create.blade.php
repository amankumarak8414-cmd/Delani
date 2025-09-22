<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Shop :: Administrative Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('admin/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/plugins/summernote/summernote-bs4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/plugins/dropzone/dropzone.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/custom.css') }}">
</head>

<style>
    .card {
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        margin-bottom: 20px;
    }

    label {
        font-weight: 500;
    }

    .section-title {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 15px;
        color: #343a40;
    }
</style>

<body class="hold-transition sidebar-mini">
    <!-- Site wrapper -->
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Right navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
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

                        <!-- Logout Form -->
                        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="button" onclick="confirmLogout()"
                                class="dropdown-item py-2 d-flex align-items-center text-dark bg-transparent border-0">
                                <i class="fa-solid fa-right-from-bracket me-3 text-danger"></i> Logout
                            </button>
                        </form>



                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                                        document.getElementById('logout-form').submit();
                                    }
                                });
                            }
                        </script>

                        @if (session('logout_success'))
                            <script>
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Logged Out',
                                    text: 'You have been logged out successfully.',
                                    confirmButtonColor: '#6c5ce7'
                                });
                            </script>
                        @endif

                    </div>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->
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




        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid py-2">
                    <div class="row mb-2 align-items-center">
                        <div class="col-sm-6">
                            <h2 class="m-0">🛒 Add New Product</h2>
                        </div>
                        <div class="col-sm-6 text-right">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary">← Back to
                                Product List</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Whoops!</strong> Please fix the following errors:
                            <ul class="mt-2 mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="container-fluid">
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-8">
                                <!-- Product Info -->
                                <div class="card p-3 mb-3">
                                    <div class="section-title">📦 Product Info</div>

                                    <div class="form-group">
                                        <label>Product Name *</label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name') }}" required>
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Slug</label>
                                        <input type="text" name="slug" class="form-control"
                                            value="{{ old('slug') }}">
                                        @error('slug')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>SKU</label>
                                        <input type="text" name="sku" class="form-control"
                                            value="{{ old('sku') }}">
                                        @error('sku')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Short Description</label>
                                        <textarea name="short_description" class="form-control" rows="2">{{ old('short_description') }}</textarea>
                                        @error('short_description')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Full Description *</label>
                                        <textarea name="full_description" class="form-control summernote" rows="6" required>{{ old('full_description') }}</textarea>
                                        @error('full_description')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Product Images -->
                                <div class="card p-3 mb-3">
                                    <div class="section-title">🖼️ Product Images</div>

                                    <div class="form-group">
                                        <label>Main Image</label>
                                        <input type="file" name="main_image" class="form-control"
                                            accept="image/*">
                                        @error('main_image')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Gallery Images</label>
                                        <input type="file" name="gallery_images[]" class="form-control" multiple
                                            accept="image/*">
                                        @error('gallery_images.*')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Pricing -->
                                <div class="card p-3 mb-3">
                                    <div class="section-title">💰 Pricing</div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>MRP (₹) *</label>
                                            <input type="number" name="mrp" min="0" class="form-control"
                                                required value="{{ old('mrp') }}">
                                            @error('mrp')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Selling Price (₹) *</label>
                                            <input type="number" name="selling_price" min="0"
                                                class="form-control" required value="{{ old('selling_price') }}">
                                            @error('selling_price')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Inventory -->
                                <div class="card p-3 mb-3">
                                    <div class="section-title">📦 Inventory</div>
                                    <div class="form-group">
                                        <label>Stock Quantity *</label>
                                        <input type="number" name="stock_quantity" min="0"
                                            class="form-control" required value="{{ old('stock_quantity') }}">
                                        @error('stock_quantity')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- More Details -->
                                <div class="card p-3 mb-3">
                                    <div class="section-title">📝 Additional Details</div>

                                    <div class="form-group">
                                        <label>Color</label>
                                        <input type="text" name="color" class="form-control"
                                            value="{{ old('color') }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Size</label>
                                        <input type="text" name="size" class="form-control"
                                            value="{{ old('size') }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Variant</label>
                                        <input type="text" name="variant" class="form-control"
                                            value="{{ old('variant') }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Tags (comma separated)</label>
                                        <input type="text" name="tags" class="form-control"
                                            value="{{ old('tags') }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Return Policy</label>
                                        <textarea name="return_policy" class="form-control">{{ old('return_policy') }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Warranty Info</label>
                                        <input type="text" name="warranty_info" class="form-control"
                                            value="{{ old('warranty_info') }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-4">
                                <!-- Categorization -->
                                <div class="card p-3 mb-3">
                                    <div class="section-title">🗂️ Categorization</div>

                                    <!-- Category -->
                                    <div class="form-group">
                                        <label>Category *</label>
                                        <select name="category_id" class="form-control" required>
                                            <option value="">-- Select Category --</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Subcategory -->
                                    <div class="form-group">
                                        <label>Subcategory</label>
                                        <select name="subcategory_id" class="form-control">
                                            <option value="">-- Select Subcategory --</option>
                                            @foreach ($subcategories as $subcategory)
                                                <option value="{{ $subcategory->id }}"
                                                    {{ old('subcategory_id') == $subcategory->id ? 'selected' : '' }}>
                                                    {{ $subcategory->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('subcategory_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Brand -->
                                    <div class="form-group">
                                        <label>Brand</label>
                                        <select name="brand_id" class="form-control">
                                            <option value="">-- Select Brand --</option>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}"
                                                    {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                                    {{ $brand->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('brand_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>


                                <!-- Flags -->
                                <div class="card p-3 mb-3">
                                    <div class="section-title">📌 Product Flags</div>

                                    <div class="form-group">
                                        <label>COD Available?</label>
                                        <select name="cod_available" class="form-control">
                                            <option value="1"
                                                {{ old('cod_available') == '1' ? 'selected' : '' }}>Yes</option>
                                            <option value="0"
                                                {{ old('cod_available') == '0' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Is Featured?</label>
                                        <select name="is_featured" class="form-control">
                                            <option value="1" {{ old('is_featured') == '1' ? 'selected' : '' }}>
                                                Yes</option>
                                            <option value="0" {{ old('is_featured') == '0' ? 'selected' : '' }}>
                                                No</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Is Trending?</label>
                                        <select name="is_trending" class="form-control">
                                            <option value="1" {{ old('is_trending') == '1' ? 'selected' : '' }}>
                                                Yes</option>
                                            <option value="0" {{ old('is_trending') == '0' ? 'selected' : '' }}>
                                                No</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Is New?</label>
                                        <select name="is_new" class="form-control">
                                            <option value="1" {{ old('is_new') == '1' ? 'selected' : '' }}>Yes
                                            </option>
                                            <option value="0" {{ old('is_new') == '0' ? 'selected' : '' }}>No
                                            </option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>
                                                Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="text-left my-4">
                            <button type="submit" class="btn btn-lg btn-success px-4">✅ Create Product</button>
                            <a href="{{ route('admin.products.index') }}"
                                class="btn btn-lg btn-outline-dark ml-3">Cancel</a>
                        </div>
                    </div>
                </form>



            </section>
        </div>



        <footer class="main-footer">

            <strong>Copyright &copy; 2014-2022 AmazingShop All rights reserved.
        </footer>

    </div>
    <!-- ./wrapper -->
    <!-- jQuery -->
    <script src="{{ asset('admin/plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('admin/js/adminlte.min.js') }}"></script>
    <!-- AdminLTE for demo purposes -->
    <!-- Summernote -->
    <script src="{{ asset('admin/plugins/summernote/summernote-bs4.min.js') }}"></script>
    <script src="{{ asset('admin/plugins/dropzone/dropzone.js') }}"></script>
    <script src="{{ asset('admin/js/demo.js') }}"></script>
    <script>
        Dropzone.autoDiscover = false;
        $(function() {
            // Summernote
            $('.summernote').summernote({
                height: '300px'
            });

            const dropzone = $("#image").dropzone({
                url: "create-product.html",
                maxFiles: 5,
                addRemoveLinks: true,
                acceptedFiles: "image/jpeg,image/png,image/gif",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(file, response) {
                    $("#image_id").val(response.id);
                }
            });

        });
    </script>
</body>

</html>
