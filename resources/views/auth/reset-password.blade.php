@extends('layouts.auth')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-right">
            <h3 class="auth-title">Reset password</h3>
            <p class="auth-sub">Enter your new password below.</p>

            <form method="POST" action="{{ route('password.store') }}" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ request()->route('token') }}">

                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                    </div>
                    <input id="email" type="email" name="email" value="{{ old('email', request('email')) }}" class="form-control @error('email') is-invalid @enderror" placeholder="Email address" required autofocus autocomplete="username">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="New password" required autocomplete="new-password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Confirm password" required autocomplete="new-password">
                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-auth w-100">Reset Password</button>
            </form>
        </div>
    </div>
</div>
@endsection
