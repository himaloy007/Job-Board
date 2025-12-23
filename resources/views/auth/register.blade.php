@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="auth-container">
        <div class="auth-card animate-fade-in" style="max-width: 500px;">
            <div class="auth-header">
                <h1>Create Account</h1>
                <p class="text-muted">Join our community of freelancers</p>
            </div>

            <div class="auth-body">
                <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" class="auth-input" value="{{ old('name') }}" required
                            autofocus placeholder="Habib">
                        @error('name')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="auth-input" value="{{ old('email') }}" required
                            placeholder="ce22002@mbstu.ac.bd">
                        @error('email')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>

                    <div class="grid grid-cols-2" style="gap: 1rem; display: grid; grid-template-columns: 1fr 1fr;">
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="auth-input" required
                                placeholder="••••••••">
                            @error('password')<div class="error-msg">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Confirm</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="auth-input" required placeholder="••••••••">
                        </div>
                    </div>

                    <hr style="margin: 1.5rem 0; border: 0; border-top: 1px solid var(--border-color);">

                    <div class="form-group">
                        <label for="profile_photo" class="form-label">Profile Photo <span class="text-muted"
                                style="font-weight: normal;">(Optional)</span></label>
                        <input type="file" id="profile_photo" name="profile_photo" class="auth-input" accept="image/*"
                            style="padding: 0.5rem;">
                        @error('profile_photo')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="bio" class="form-label">Bio</label>
                        <textarea id="bio" name="bio" class="auth-input" rows="3" required
                            placeholder="Tell us a bit about yourself...">{{ old('bio') }}</textarea>
                        @error('bio')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group" style="margin-top: 2rem; margin-bottom: 0;">
                        <button type="submit" class="auth-btn">Register</button>
                    </div>
                </form>
            </div>

            <div class="auth-footer">
                <span class="text-muted">Already have an account? <a href="{{ route('login') }}" class="auth-link">Sign
                        In</a></span>
            </div>
        </div>
    </div>
@endsection