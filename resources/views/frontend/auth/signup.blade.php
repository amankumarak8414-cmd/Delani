@extends('layouts.masterLayout')

@section('content')
    <style>
        body {
            background-color: #f1f3f6;
        }

        .signup-container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .left-box {
            background: linear-gradient(135deg, #2874f0, #0049b7);
            color: #ffffff;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 100%;
        }

        .left-box h4 {
            font-size: 26px;
            font-weight: 700;
        }

        .left-box p {
            margin-top: 15px;
            font-size: 15.5px;
            line-height: 1.7;
            opacity: 0.95;
        }

        .right-box {
            padding: 50px 40px;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 6px;
        }

        .form-control {
            height: 45px;
            border-radius: 8px;
        }

        .btn-primary {
            background-color: #2874f0;
            border: none;
            border-radius: 8px;
            height: 45px;
            font-weight: 500;
            font-size: 16px;
            transition: 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0d6efd;
        }

        .login-link {
            font-size: 14px;
        }

        @media (max-width: 767px) {
            .left-box {
                padding: 30px 20px;
                text-align: center;
            }

            .right-box {
                padding: 30px 20px;
            }
        }

        .form-title {
            font-size: 28px;
            font-weight: 800;
            color: #1c1c1c;
            text-align: center;
            margin-bottom: 28px;
            letter-spacing: 0.5px;
        }
    </style>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row signup-container">

                    <!-- Left Side: Welcome Text -->
                    <div class="col-md-5 left-box">
                        <div>
                            <h4>Welcome to Smart Shopping!</h4>
                            <p>Create an account to explore exclusive deals, fast delivery, and personalized recommendations
                                on every order. Let’s make your shopping smarter!</p>
                        </div>
                    </div>

                    <!-- Right Side: Sign Up Form -->
                    <div class="col-md-7 right-box">
                        <h3 class="form-title">Sign in or create account</h3>

                        <form method="POST" action="{{ route('signup.submit') }}">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter your name">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mobile Number</label>
                                    <input type="tel" name="mobile" class="form-control" placeholder="Enter mobile no"
                                        maxlength="10">
                                    @error('mobile')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter email">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password</label>
                                    <div class="position-relative">
                                        <input type="password" id="password" name="password" class="form-control pe-5"
                                            placeholder="Enter password">
                                        @error('password')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                        <span onclick="togglePassword()"
                                            style="position: absolute; top: 0; bottom: 0; right: 15px; display: flex; align-items: center; cursor: pointer;">
                                            <i class="fa fa-eye" id="toggleIcon"
                                                style="font-size: 16px; color: #6c757d;"></i>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <div class="position-relative">
                                        <input type="password" id="confirm_password" name="password_confirmation"
                                            class="form-control pe-5" placeholder="Re-enter password">
                                        @error('password_confirmation')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                        <span onclick="toggleConfirmPassword()"
                                            style="position: absolute; top: 0; bottom: 0; right: 15px; display: flex; align-items: center; cursor: pointer;">
                                            <i class="fa fa-eye" id="toggleConfirmIcon"
                                                style="font-size: 16px; color: #6c757d;"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>




                            <button type="submit" class="btn btn-primary w-100 mt-3">Sign Up</button>
                        </form>

                        <p class="text-center mt-4 login-link text-muted">
                            Already have an account?
                            <a href="{{ route('login') }}" class="text-primary fw-semibold">Login</a>
                        </p>
                    </div>


                </div>
            </div>
        </div>
    </div>


    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        function toggleConfirmPassword() {
            const input = document.getElementById('confirm_password');
            const icon = document.getElementById('toggleConfirmIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
@endsection
