@extends('layouts.auth')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-right text-center">
            
            <div class="mb-4">
                <i class="fas fa-envelope-open-text" style="font-size: 64px; color: var(--auth-primary); opacity: 0.8;"></i>
            </div>
            
            <h3 class="auth-title">Verify Your Email</h3>
            <p class="auth-sub">Thanks for signing up! Please verify your email address by clicking the link we sent to your inbox.</p>

            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>
                    A new verification link has been sent to your email address!
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
                @csrf
                <button type="submit" class="btn btn-auth w-100">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Resend Verification Email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link text-muted">
                    <i class="fas fa-sign-out-alt mr-1"></i>
                    Log Out
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
