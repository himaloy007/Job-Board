@extends('layouts.app')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <h2 class="title">Edit Your Profile</h2>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="profile_photo" class="form-label">Profile Photo</label>
                        @if($user->profile_photo_path)
                            <div style="margin-bottom: 0.5rem;">
                                <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Current Profile"
                                    style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover;">
                            </div>
                        @endif
                        <input type="file" id="profile_photo" name="profile_photo" class="form-control" accept="image/*">
                        <p class="form-hint">Max 2MB. Leave empty to keep current photo.</p>
                        @error('profile_photo')<div class="error-message">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}"
                            required>
                        @error('name')<div class="error-message">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control"
                            value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="error-message">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="bio" class="form-label">Bio</label>
                        <textarea id="bio" name="bio" rows="4" class="form-control"
                            required>{{ old('bio', $user->bio ?? '') }}</textarea>
                        <p class="form-hint">Tell us a bit about yourself.</p>
                        @error('bio')<div class="error-message">{{ $message }}</div>@enderror
                    </div>

                    <div class="flex" style="justify-content: flex-end; margin-top: 1rem;">
                        <a href="{{ route('profile.show') }}" class="btn btn-secondary"
                            style="margin-right: 1rem;">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection