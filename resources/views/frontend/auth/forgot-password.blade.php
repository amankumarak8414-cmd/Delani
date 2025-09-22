@extends('layouts.masterLayout')

@section('content')
    <style>
        .forgot-container {
            max-width: 480px;
            margin: 60px auto;
            background: #fff;
            padding: 40px 35px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
        }

        .forgot-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            text-align: center;
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 6px;
        }

        .form-control {
            height: 45px;
            border-radius: 8px;
            font-size: 15px;
        }

        .btn-send {
            background-color: #2874f0;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            height: 45px;
            transition: 0.3s;
        }

        .btn-send:hover {
            background-color: #0d6efd;
        }

        .message {
            text-align: center;
            margin-top: 15px;
        }

        .alert-success {
            text-align: center;
            font-weight: 500;
        }
    </style>

    <div class="forgot-container">
        <h2 class="forgot-title">Forgot Your Password?</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Registered Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="example@mail.com"
                    required>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-send w-100 mt-2">Send Reset Link</button>
        </form>

        <div class="message text-muted mt-4">
            <small>We will send a reset link to your email if it exists in our records.</small>
        </div>
    </div>
@endsection
