@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <h2 class="title">Post a New Job</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('jobs.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="title" class="form-label">Job Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
                    @error('title')
                        <p class="error-msg">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="4" class="form-control" required>{{ old('description') }}</textarea>
                    @error('description')
                        <p class="error-msg">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="budget" class="form-label">Budget ($)</label>
                        <input type="number" name="budget" id="budget" class="form-control" value="{{ old('budget') }}" min="50" required>
                        <p class="form-hint">Minimum budget is $50.</p>
                        @error('budget')
                            <p class="error-msg">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="deadline" class="form-label">Deadline</label>
                        <input type="date" name="deadline" id="deadline" class="form-control" value="{{ old('deadline') }}" required>
                        <p class="form-hint">Must be a future date.</p>
                        @error('deadline')
                            <p class="error-msg">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex" style="justify-content: flex-end; margin-top: 1rem;">
                    <a href="{{ route('jobs.index') }}" class="btn btn-default mr-2">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Post Job
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection