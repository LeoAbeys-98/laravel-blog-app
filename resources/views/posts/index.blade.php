@extends('layouts.app')

@section('title', 'Blog Posts')

@section('content')
<div class="hero">
    <h1>📚 Explore Stories</h1>
    <p>Discover insightful articles and thoughts shared by our community</p>
    @auth
        <a href="{{ route('posts.create') }}" class="btn btn-light" style="color: var(--primary-color); font-weight: 600;">
            ➕ Write a Story
        </a>
    @endauth
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        ✅ {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($posts->count() > 0)
    <div class="row">
        @foreach($posts as $post)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                        </h5>
                        <p class="card-meta">
                            👤 <strong>{{ $post->user->name }}</strong> • 📅 {{ $post->created_at->format('M d, Y') }}
                        </p>
                        <p class="card-text flex-grow-1">
                            {{ Str::limit($post->content, 150) }}
                        </p>
                        <a href="{{ route('posts.show', $post) }}" class="btn btn-primary btn-sm mt-2">
                            Read More →
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <h2>📭 No Posts Yet</h2>
        <p>Be the first to share your thoughts and stories with our community.</p>
        @guest
            <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
        @endguest
    </div>
@endif
@endsection