<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Freelance Job Board</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-links">
                <a href="{{ route('jobs.index') }}" class="brand">JobBoard</a>
                <a href="{{ route('jobs.index') }}" class="nav-link active">Jobs</a>
            </div>
            <div class="nav-links">
                <a href="{{ route('jobs.create') }}" class="btn btn-primary">Post a Job</a>

                @auth
                    <div style="display: flex; align-items: center; gap: 1rem; margin-left: 1rem;">
                        @if(auth()->user()->profile_photo_path)
                            <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="Profile"
                                style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                        @endif
                        <span class="text-muted" style="font-size: 0.875rem;">{{ auth()->user()->name }}</span>
                        <a href="{{ route('profile.edit') }}" class="nav-link">Profile</a>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-secondary"
                                style="font-size: 0.875rem; padding: 0.25rem 0.5rem;">Logout</button>
                        </form>
                    </div>
                @else
                    <div style="display: flex; gap: 0.5rem; margin-left: 1rem;">
                        <a href="{{ route('login') }}" class="btn btn-secondary">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container">
        @if (session('status'))
            <div class="alert alert-success">
                <p>{{ session('status') }}</p>
            </div>
        @endif

        @yield('content')
    </main>
</body>

</html>