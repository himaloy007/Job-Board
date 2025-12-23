@extends('layouts.app')

@section('content')
    <div class="max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('jobs.index') }}"
                style="color: var(--primary-color); text-decoration: none; font-weight: 500;">
                &larr; Back to Jobs
            </a>
        </div>

        <div class="card mb-6">
            <div class="card-header">
                <h3 class="subtitle">{{ $job->title }}</h3>
                <p class="text-muted text-sm" style="margin-top: 0.25rem;">
                    Posted on {{ $job->created_at->format('F j, Y') }}
                </p>
            </div>
            <div>
                <div class="dl-grid">
                    <div class="text-sm text-muted font-bold">Budget</div>
                    <div class="text-sm font-bold">${{ number_format($job->budget) }}</div>
                </div>
                <div class="dl-grid">
                    <div class="text-sm text-muted font-bold">Deadline</div>
                    <div class="text-sm">{{ \Carbon\Carbon::parse($job->deadline)->format('F j, Y') }}</div>
                </div>
                <div class="dl-grid">
                    <div class="text-sm text-muted font-bold">Description</div>
                    <div class="text-sm" style="white-space: pre-line;">{{ $job->description }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="subtitle mb-4">Comments</h4>

                <div class="mb-6">
                    @forelse ($job->comments as $comment)
                        <div class="comment">
                            <div class="avatar">
                                @if($comment->user->profile_photo_path)
                                    <img src="{{ asset('storage/' . $comment->user->profile_photo_path) }}"
                                        alt="{{ $comment->user->name }}"
                                        style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                @else
                                    {{ substr($comment->user->name, 0, 1) }}
                                @endif
                            </div>
                            <div>
                                <div class="text-sm" style="margin-bottom: 0.25rem;">
                                    <span class="font-bold">{{ $comment->user->name }}</span>
                                    <span class="text-muted">&middot; {{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="text-sm">
                                    <p>{{ $comment->body }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-sm italic">No comments yet.</p>
                    @endforelse
                </div>

                <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 1.5rem 0;">

                <h5 class="subtitle mb-4 text-sm">Add a Comment</h5>
                <form action="{{ route('jobs.comments.store', $job) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="body"
                            style="position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); border: 0;">Comment
                            body</label>
                        <textarea id="body" name="body" rows="3" class="form-control"
                            placeholder="Ask a question or place a bid..." required></textarea>
                    </div>
                    <div class="flex" style="justify-content: flex-end; margin-top: 0.75rem;">
                        <button type="submit" class="btn btn-primary">
                            Post Comment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection