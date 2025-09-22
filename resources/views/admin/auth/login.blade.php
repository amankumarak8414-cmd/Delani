<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Triplex India Marketing</title>

    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e0e7ff, #f1f5f9);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Background subtle animation */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.2), transparent);
            animation: pulse 8s infinite;
            z-index: -1;
        }

        @keyframes pulse {
            0% {
                opacity: 0.3;
                transform: scale(1);
            }

            50% {
                opacity: 0.5;
                transform: scale(1.05);
            }

            100% {
                opacity: 0.3;
                transform: scale(1);
            }
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            overflow: hidden;
            animation: zoomIn 0.6s ease-out;
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .card-header {
            background: linear-gradient(90deg, #2563eb, #1e3a8a);
            color: #fff;
            border-bottom: none;
            text-align: center;
            padding: 2rem 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.15), transparent);
            animation: shimmer 5s infinite;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .card-header h3 {
            font-weight: 800;
            font-size: 1.8rem;
            margin: 0;
            letter-spacing: 0.5px;
            position: relative;
        }

        .card-header p {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-top: 0.5rem;
            font-weight: 400;
        }

        .card-body {
            padding: 2rem;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            padding: 0.9rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 10px rgba(37, 99, 235, 0.3);
            background: #fff;
            outline: none;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            border-radius: 10px;
            padding: 0.9rem;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: 0.4s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
        }

        .form-check-input:checked {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .form-check-label {
            font-size: 0.9rem;
            color: #374151;
        }

        .login-footer {
            font-size: 0.9rem;
            text-align: center;
            margin-top: 1.5rem;
            color: #6b7280;
        }

        .login-footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .login-footer a:hover {
            color: #1e3a8a;
            text-decoration: underline;
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f1f5f9;
            border: 1px solid #e5e7eb;
            color: #374151;
            padding: 0.6rem 0.8rem;
        }

        .input-group {
            transition: transform 0.3s ease;
        }

        .input-group:hover {
            transform: translateY(-1px);
        }

        /* Mobile Responsive Design */
        @media (max-width: 576px) {
            .card {
                margin: 1rem;
                max-width: 90%;
                border-radius: 16px;
            }

            .card-header {
                padding: 1.5rem 1rem;
            }

            .card-body {
                padding: 1.5rem 1rem;
            }

            .card-header h3 {
                font-size: 1.5rem;
            }

            .card-header p {
                font-size: 0.85rem;
            }

            .form-control {
                padding: 0.8rem;
                font-size: 0.9rem;
            }

            .btn-primary {
                padding: 0.8rem;
                font-size: 0.95rem;
            }

            .input-group-text {
                padding: 0.5rem 0.7rem;
            }

            .form-check-label {
                font-size: 0.85rem;
            }

            .login-footer {
                font-size: 0.85rem;
                margin-top: 1rem;
            }
        }

        @media (max-width: 400px) {
            .card {
                max-width: 95%;
            }

            .card-header h3 {
                font-size: 1.3rem;
            }

            .card-header p {
                font-size: 0.8rem;
            }

            .form-control {
                padding: 0.7rem;
                font-size: 0.85rem;
            }

            .btn-primary {
                padding: 0.7rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="card-header">
            <h3>Triplex India Marketing</h3>
            <p>Sign in to Access Your Admin Dashboard</p>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="admin@triplexindia.com" required>

                    </div>
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="••••••••" required>

                    </div>
                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Sign In</button>
                </div>
            </form>

            <div class="login-footer">
                <a href="#">Forgot your password?</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
