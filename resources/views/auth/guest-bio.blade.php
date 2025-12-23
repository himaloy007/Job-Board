@extends('layouts.app')

@section('title', 'Quick Profile')

@section('content')
    <div class="auth-container">
        <div class="auth-card animate-fade-in" style="max-width: 500px;">
            <div class="auth-header">
                <h1>Almost There!</h1>
                <p class="text-muted">To post a job, we just need a quick bio from you.</p>
            </div>

            <div class="auth-body">
                <form action="{{ route('guest.bio.store') }}" method="POST">
                    @csrf

                    <div class="alert"
                        style="background-color: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1.5rem; font-size: 0.9rem;">
                        <span>You are posting as a <strong style="font-weight: 700;">Guest</strong>. A temporary account
                            will be created for you.</span>
                    </div>

                    <div class="form-group">
                        <label for="bio" class="form-label">Your Bio</label>
                        <textarea id="bio" name="bio" class="auth-input" rows="4" required
                            placeholder="Describe your experience or company..." autofocus>{{ old('bio') }}</textarea>
                        @error('bio')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group" style="margin-top: 1.5rem;">
                        <button type="submit" class="auth-btn">Continue to Post Job</button>
                    </div>
                </form>
            </div>

            <div class="auth-footer">
                <a href="{{ route('login') }}" class="auth-link">Actually, I want to login</a>
            </div>
        </div>
    </div>
@endsection