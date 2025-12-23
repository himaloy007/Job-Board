@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="auth-container">
        <div class="auth-card animate-fade-in" style="max-width: 400px;">
            <div class="auth-header">
                <h1>Welcome Back</h1>
                <p class="text-muted">Sign in to your account</p>
            </div>

            <div class="auth-body">
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="auth-input" value="{{ old('email') }}" required
                            autofocus placeholder="name@company.com">
                        @error('email')
                            <div class="error-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="auth-input" required
                            placeholder="••••••••">
                    </div>

                    <div class="form-group" style="margin-top: 2rem;">
                        <button type="submit" class="auth-btn">Sign In</button>
                    </div>
                </form>
            </div>

            <div class="auth-footer">
                <p style="margin-bottom: 0.5rem;">Don't have an account? <a href="{{ route('register') }}"
                        class="auth-link">Create one</a></p>
                <p>Just browsing? <a href="{{ route('jobs.index') }}" class="auth-link">Skip & Browse Jobs</a></p>
            </div>
        </div>
    </div>
@endsection