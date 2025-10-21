@extends('layouts.auth')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-right">
            <h3 class="auth-title">Confirm password</h3>
            <p class="auth-sub">Enter your password to proceed.</p>

            <form method="POST" action="{{ route('password.confirm') }}" novalidate>
                @csrf
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Current password" required autocomplete="current-password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button class="btn btn-auth w-100" type="submit">Confirm</button>
            </form>
        </div>
    </div>
</div>
@endsection
