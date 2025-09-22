@extends('layouts.masterLayout')

@section('content')
<style>
    .profile-section {
        background-color: #fff;
        border-radius: 10px;
        padding: 40px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
    }

    .section-title {
        display: flex;
        align-items: center;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 25px;
        color: #333;
        border-bottom: 1px solid #eaeaea;
        padding-bottom: 10px;
    }

    .section-title i {
        font-size: 22px;
        color: #2874f0;
        margin-right: 10px;
    }

    .form-label {
        font-weight: 500;
        color: #555;
    }

    .form-control {
        border-radius: 8px;
        height: 44px;
    }

    .btn-update {
        background-color: #2874f0;
        color: #fff;
        font-weight: 500;
        border-radius: 8px;
        padding: 10px 25px;
        transition: 0.3s ease;
    }

    .btn-update:hover {
        background-color: #0d6efd;
    }

    @media (max-width: 768px) {
        .profile-section {
            padding: 25px;
        }
    }
</style>

<div class="container py-5">
    <div class="profile-section">

        {{-- ✅ Section: Profile Info --}}
        <div class="section-title">
            <i class="bi bi-person-circle"></i> My Profile
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('user.profile.update') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label">Mobile Number</label>
                    <input type="text" name="mobile" value="{{ old('mobile', $user->mobile) }}" class="form-control" required maxlength="10">
                    @error('mobile') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-update">Save Changes</button>
        </form>

        {{-- ✅ Section: Change Password --}}
        <div class="section-title mt-5">
            <i class="bi bi-shield-lock-fill"></i> Change Password
        </div>

        @if(session('password_success'))
            <div class="alert alert-success">{{ session('password_success') }}</div>
        @endif

        <form method="POST" action="{{ route('user.changePassword') }}">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control" required>
                    @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                    @error('new_password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="new_password_confirmation" class="form-control" required>
                    @error('new_password_confirmation') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-update">Change Password</button>
        </form>

    </div>
</div>
@endsection
