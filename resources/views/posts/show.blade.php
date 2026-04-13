@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="post-header">
    <h1>{{ $post->title }}</h1>
    <div class="post-meta">
        <span>👤 <strong>{{ $post->user->name }}</strong></span>
        <span>📅 {{ $post->created_at->format('F d, Y') }}</span>
        <span>⏱️ {{ round(str_word_count($post->content) / 200) }} min read</span>
    </div>
</div>

<div class="post-content">
    {!! nl2br(e($post->content)) !!}
</div>

@if(auth() && $post->user_id == auth()->id())
    <div class="post-actions">
        <a href="{{ route('posts.edit', $post) }}" class="btn btn-primary">
            ✏️ Edit Post
        </a>
        <form method="POST" action="{{ route('posts.destroy', $post) }}" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this post? This action cannot be undone.')">
                🗑️ Delete Post
            </button>
        </form>
    </div>
@endif

<div style="text-align: center; margin-top: 3rem;">
    <a href="{{ route('posts.index') }}" class="btn btn-secondary">
        ← Back to Posts
    </a>
</div>
@endsection