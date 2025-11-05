@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 85vh;">
    <div class="col-md-7">
        <div class="card shadow-lg border-0 rounded-4">
            <!-- Header -->
            <div class="card-header text-white text-center py-4 rounded-top"
                 style="background: linear-gradient(90deg, #ff512f 0%, #dd2476 100%);">
                <h4 class="mb-0"><i class="bi bi-person-plus-fill"></i> {{ __('Create Your Account') }}</h4>
            </div>

            <!-- Body -->
            <div class="card-body p-5">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="form-label fw-semibold">
                            <i class="bi bi-person-fill text-primary"></i> {{ __('Name') }}
                        </label>
                        <input id="name" type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">
                            <i class="bi bi-envelope-fill text-success"></i> {{ __('Email Address') }}
                        </label>
                        <input id="email" type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               name="email" value="{{ old('email') }}" required autocomplete="email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">
                            <i class="bi bi-lock-fill text-danger"></i> {{ __('Password') }}
                        </label>
                        <input id="password" type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               name="password" required autocomplete="new-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password-confirm" class="form-label fw-semibold">
                            <i class="bi bi-shield-lock-fill text-warning"></i> {{ __('Confirm Password') }}
                        </label>
                        <input id="password-confirm" type="password" 
                               class="form-control" 
                               name="password_confirmation" required autocomplete="new-password">
                    </div>

                    <!-- Submit -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('login') }}" class="text-decoration-none">
                            <i class="bi bi-box-arrow-in-right"></i> {{ __('Already have an account? Login') }}
                        </a>
                        <button type="submit" class="btn btn-gradient px-4">
                            <i class="bi bi-person-check-fill"></i> {{ __('Register') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Custom Gradient Button -->
<style>
    .btn-gradient {
        background: linear-gradient(90deg, #ff512f 0%, #dd2476 100%);
        color: #fff;
        border: none;
    }
    .btn-gradient:hover {
        opacity: 0.9;
        color: #fff;
    }
</style>
@endsection
