@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-7">
        <div class="card shadow-lg border-0 rounded-4">
            <!-- Header -->
            <div class="card-header text-white text-center py-4 rounded-top"
                 style="background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);">
                <h4 class="mb-0"><i class="bi bi-envelope-check-fill"></i> {{ __('Verify Your Email Address') }}</h4>
            </div>

            <!-- Body -->
            <div class="card-body p-5 text-center">
                @if (session('resent'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill"></i> 
                        {{ __('A fresh verification link has been sent to your email address.') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <p class="mb-3 text-muted">
                    {{ __('Before proceeding, please check your email for a verification link.') }}
                </p>
                <p class="mb-4 text-muted">
                    {{ __('If you did not receive the email') }},
                </p>

                <form method="POST" action="{{ route('verification.resend') }}">
                    @csrf
                    <button type="submit" class="btn btn-gradient px-4">
                        <i class="bi bi-arrow-repeat"></i> {{ __('Request Another Link') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Custom Gradient Button -->
<style>
    .btn-gradient {
        background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
        color: #fff;
        border: none;
    }
    .btn-gradient:hover {
        opacity: 0.9;
        color: #fff;
    }
</style>
@endsection
