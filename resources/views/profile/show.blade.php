@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="card" style="max-width: 600px; margin: 4rem auto;">
        <div class="card-header" style="text-align: center;">
            @if($user->profile_photo_path)
                <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Profile"
                    style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 1rem;">
            @else
                <div
                    style="width: 100px; height: 100px; border-radius: 50%; background: var(--bg-light); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem; color: var(--text-color);">
                    <span style="font-size: 2rem;">{{ substr($user->name, 0, 1) }}</span>
                </div>
            @endif
            <h1>{{ $user->name }}</h1>
            <p class="text-muted">{{ $user->email }}</p>
        </div>

        <div class="card-body">
            <h3 class="title" style="font-size: 1.25rem; margin-bottom: 0.5rem;">About Me</h3>
            <p style="line-height: 1.6; color: var(--text-color);">
                {{ $user->bio ?: 'No bio provided yet.' }}
            </p>

            <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--border-color);">

            <div style="text-align: center;">
                <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
                <a href="{{ route('jobs.index') }}" class="btn btn-secondary">Back to Jobs</a>
            </div>
        </div>
    </div>
@endsection