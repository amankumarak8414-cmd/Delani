@extends('layouts.masterLayout')

@section('content')
    <style>
        /* Page Background */
        body {
            background: linear-gradient(135deg, #f4f7fb, #e6ecff);
            min-height: 145vh;
        }

        /* Card */
        .address-form-card {
            border-radius: 18px;
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            border: none;
            background: #fff;
            backdrop-filter: blur(12px);
        }

        .card-header {
            background: linear-gradient(135deg, #4c6ef5, #6a11cb);
            padding: 1.8rem;
            color: #fff;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .form-label {
            font-size: 0.92rem;
            font-weight: 600;
            color: #2d3748;
        }

        .form-control {
            border-radius: 12px;
            padding: 0.85rem;
            font-size: 0.95rem;
            border: 1px solid #e2e8f0;
            background: #fdfdfd;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #6a11cb;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(106, 17, 203, 0.15);
        }

        .section-title {
            font-size: 1.05rem;
            font-weight: 700;
            margin: 2rem 0 1rem;
            padding-bottom: 0.6rem;
            border-bottom: 2px solid #edf2f7;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .section-title i {
            color: #6a11cb;
        }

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
            transform: translateY(-2px) scale(1.01);
        }

        @media (max-width: 576px) {
            .btn-primary {
                width: 100%;
            }
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">
                <div class="card address-form-card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-map-marker-alt mr-2"></i> Add Delivery Address</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('checkout.storeAddress', $product->id) }}" method="POST"
                            class="needs-validation" novalidate>
                            @csrf
                            <input type="hidden" name="quantity" value="{{ $qty }}">
                            <!-- Personal Info -->
                            <div class="section-title"><i class="fas fa-user"></i> Personal Info</div>
                            <div class="row mb-4">
                                <div class="form-group col-md-6 mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="full_name" class="form-control"
                                        placeholder="Enter full name" required>
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" class="form-control"
                                        placeholder="10-digit mobile no." pattern="[0-9]{10}" maxlength="10" required>
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="section-title"><i class="fas fa-home"></i> Address</div>
                            <div class="row mb-4">
                                <div class="form-group col-md-6 mb-3">
                                    <label class="form-label">Address Line 1</label>
                                    <input type="text" name="address_line1" class="form-control"
                                        placeholder="House No, Street, Area" required>
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="form-label">Address Line 2 <small
                                            class="text-muted">(optional)</small></label>
                                    <input type="text" name="address_line2" class="form-control"
                                        placeholder="Apartment, Suite, etc">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="form-group col-md-4 mb-3">
                                    <label class="form-label">Landmark <small class="text-muted">(optional)</small></label>
                                    <input type="text" name="landmark" class="form-control"
                                        placeholder="Nearby landmark">
                                </div>
                                <div class="form-group col-md-4 mb-3">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" class="form-control" placeholder="City" required>
                                </div>
                                <div class="form-group col-md-4 mb-3">
                                    <label class="form-label">State</label>
                                    <select name="state" class="form-control form-select" required>
                                        <option value="" disabled selected>Select State</option>

                                        <!-- States -->
                                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                        <option value="Assam">Assam</option>
                                        <option value="Bihar">Bihar</option>
                                        <option value="Chhattisgarh">Chhattisgarh</option>
                                        <option value="Goa">Goa</option>
                                        <option value="Gujarat">Gujarat</option>
                                        <option value="Haryana">Haryana</option>
                                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                                        <option value="Jharkhand">Jharkhand</option>
                                        <option value="Karnataka">Karnataka</option>
                                        <option value="Kerala">Kerala</option>
                                        <option value="Madhya Pradesh">Madhya Pradesh</option>
                                        <option value="Maharashtra">Maharashtra</option>
                                        <option value="Manipur">Manipur</option>
                                        <option value="Meghalaya">Meghalaya</option>
                                        <option value="Mizoram">Mizoram</option>
                                        <option value="Nagaland">Nagaland</option>
                                        <option value="Odisha">Odisha</option>
                                        <option value="Punjab">Punjab</option>
                                        <option value="Rajasthan">Rajasthan</option>
                                        <option value="Sikkim">Sikkim</option>
                                        <option value="Tamil Nadu">Tamil Nadu</option>
                                        <option value="Telangana">Telangana</option>
                                        <option value="Tripura">Tripura</option>
                                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                                        <option value="Uttarakhand">Uttarakhand</option>
                                        <option value="West Bengal">West Bengal</option>

                                        <!-- Union Territories -->
                                        <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                                        <option value="Chandigarh">Chandigarh</option>
                                        <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and
                                            Daman and Diu</option>
                                        <option value="Delhi">Delhi</option>
                                        <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                        <option value="Ladakh">Ladakh</option>
                                        <option value="Lakshadweep">Lakshadweep</option>
                                        <option value="Puducherry">Puducherry</option>
                                    </select>
                                </div>

                                <style>
                                    .form-select {
                                        border-radius: 12px;
                                        border: 1px solid #e2e8f0;
                                        padding: 0.6rem 1rem;
                                        transition: all 0.3s ease;
                                    }

                                    .form-select:focus {
                                        border-color: #6a11cb;
                                        box-shadow: 0 0 0 4px rgba(106, 17, 203, 0.15);
                                        outline: none;
                                    }
                                </style>

                            </div>

                            <div class="row mb-4">
                                <div class="form-group col-md-6 mb-3">
                                    <label class="form-label">Pincode</label>
                                    <input type="text" name="pin_code" class="form-control" placeholder="e.g. 110001"
                                        pattern="[0-9]{6}" required>
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="form-label">Country</label>
                                    <input type="text" name="country" class="form-control" value="India" readonly>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="text-right mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-check mr-1"></i> Save Address
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap validation -->
    <script>
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                Array.prototype.forEach.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>
@endsection
