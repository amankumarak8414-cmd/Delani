@extends('layouts.masterLayout')

@section('content')
    <style>
        body {
            background-color: #f1f3f6;
        }

        .login-container {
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

        .signup-link {
            font-size: 14px;
        }

        .forgot-link {
            font-size: 14px;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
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
                <div class="row login-container">

                    <!-- Left Side -->
                    <div class="col-md-5 left-box">
                        <div>
                            <h4>Welcome Back!</h4>
                            <p>Login to access your orders, wishlist and personalized shopping experience.</p>
                        </div>
                    </div>

                    <!-- Right Side: Login Form -->
                    <div class="col-md-7 right-box">
                        <h3 class="form-title">Login to Your Account</h3>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Email / Mobile</label>
                                <input type="text" name="email" class="form-control"
                                    placeholder="Enter email or mobile">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3 position-relative">
                                <label class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-control pe-5"
                                    placeholder="Enter password">
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <span onclick="togglePassword()"
                                    style="position: absolute; top: 0; bottom: 0; right: 15px; display: flex; align-items: center; cursor: pointer;">
                                    <i class="fa fa-eye" id="toggleIcon" style="font-size: 16px; color: #6c757d;"></i>
                                </span>
                            </div>

                            <!-- 🔐 Forgot Password Link -->
                            <div class="mb-3 text-end">
                                <a href="{{ route('password.request') }}" class="text-primary">Forgot Password?</a>
                            </div>


                            <button type="submit" class="btn btn-primary w-100 mt-2">Login</button>
                        </form>

                        <p class="text-center mt-4 signup-link text-muted">
                            Don't have an account?
                            <a href="{{ route('signup') }}" class="text-primary fw-semibold">Create one</a>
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
    </script>
@endsection
