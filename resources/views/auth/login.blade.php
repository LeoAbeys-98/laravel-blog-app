@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-container">
    <h1>🔑 Welcome Back</h1>
    <p style="text-align: center; color: var(--text-muted); margin-bottom: 2rem;">
        Sign in to your account to manage your stories
    </p>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Login Failed</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">📧 Email Address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" 
                   placeholder="your@email.com" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">🔒 Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" 
                   placeholder="Enter your password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block w-100">
            🚀 Sign In
        </button>
    </form>

    <div class="auth-link">
        Don't have an account? <a href="{{ route('register') }}">Create one now</a>
    </div>
</div>
@endsection