@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
<div class="auth-container" style="max-width: 700px;">
    <h1>✏️ Edit Your Story</h1>
    
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('posts.update', $post) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">📌 Story Title</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" 
                   value="{{ old('title', $post->title) }}" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">📝 Your Story</label>
            <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" required>{{ old('content', $post->content) }}</textarea>
            @error('content')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary flex-grow-1">
                ✅ Save Changes
            </button>
            <a href="{{ route('posts.show', $post) }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection