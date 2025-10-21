@extends('layouts.auth')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-right">
            <h3 class="auth-title">Sign up</h3>
            <p class="auth-sub">Let's get you set up. It's quick and easy.</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" novalidate>
                @csrf

                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <div class="input-group-text"><span class="fas fa-user"></span></div>
                    </div>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Full name" required autocomplete="name" autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                    </div>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Email address" required autocomplete="username">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required autocomplete="new-password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Confirm password" required autocomplete="new-password">
                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="form-check m-0">
                        <input type="checkbox" id="agree_terms" class="form-check-input" required>
                        <label for="agree_terms" class="form-check-label">I agree to the terms</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-auth w-100 mb-3">Create account</button>

                <div class="small text-center">Already have an account? <a href="{{ route('login') }}">Log in</a></div>
            </form>
        </div>
    </div>
</div>
@endsection
