@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="title">Available Jobs</h2>
        <a href="{{ route('jobs.index', ['high_value' => 1]) }}" class="btn btn-default">
            Show High Value Only (> $1000)
        </a>
    </div>

    <div class="grid grid-cols-3">
        @forelse ($jobs as $job)
            <div class="card">
                <div class="card-body">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="subtitle">
                            <a href="{{ route('jobs.show', $job) }}" class="nav-link" style="padding: 0; font-weight: 700;">
                                {{ $job->title }}
                            </a>
                        </h3>
                        <span class="badge {{ $job->budget > 1000 ? 'badge-green' : 'badge-blue' }}">
                            ${{ number_format($job->budget) }}
                        </span>
                    </div>
                    <p class="text-muted text-sm mb-4 line-clamp-3">
                        {{ $job->description }}
                    </p>
                    <div class="flex justify-between text-sm text-muted">
                        <span>Due: {{ \Carbon\Carbon::parse($job->deadline)->format('M d, Y') }}</span>
                        <span>{{ $job->comments_count ?? 0 }} Comments</span>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('jobs.show', $job) }}" style="color: var(--primary-color); text-decoration: none; font-weight: 500; font-size: 0.875rem;">
                        View Details &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 0;">
                <h3 class="subtitle">No jobs found</h3>
                <p class="text-muted text-sm mb-6">Get started by creating a new job posting.</p>
                <a href="{{ route('jobs.create') }}" class="btn btn-primary">
                    Post a Job
                </a>
            </div>
        @endforelse
    </div>
@endsection