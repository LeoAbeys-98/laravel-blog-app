@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="auth-container">
    <h1>✨ Join Us Today</h1>
    <p style="text-align: center; color: var(--text-muted); margin-bottom: 2rem;">
        Create an account to start sharing your stories
    </p>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Registration Failed</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">👤 Full Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" 
                   placeholder="John Doe" value="{{ old('name') }}" required autofocus>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">📧 Email Address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" 
                   placeholder="your@email.com" value="{{ old('email') }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">🔒 Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" 
                   placeholder="At least 8 characters" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">🔒 Confirm Password</label>
            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                   id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block w-100">
            🚀 Create Account
        </button>
    </form>

    <div class="auth-link">
        Already have an account? <a href="{{ route('login') }}">Sign in here</a>
    </div>
</div>
@endsection