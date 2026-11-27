@extends('layouts.main')

@section('title', 'Login')

@section('content')
<div class="form-container-card" style="max-width: 500px;">
    <div class="form-header">
        <h2>🔑 Account Login</h2>
        <p>Sign in to your account as a Customer or Bookstore Manager.</p>
    </div>

    <!-- Status Messages -->
    @if(session('warning'))
        <div class="alert alert-warning">
            <div>{{ session('warning') }}</div>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-warning">
            <div>{{ session('info') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    <!-- Login Form -->
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email Address <span style="color: var(--danger);">*</span></label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                placeholder="e.g., manager@bookstore.com"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Password <span style="color: var(--danger);">*</span></label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                placeholder="Enter your password"
                required
            >
        </div>

        <div class="form-buttons" style="justify-content: space-between; align-items: center;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">
                Log In
            </button>
        </div>

        <div style="margin-top: 1rem; text-align: center; font-size: 0.88rem;">
            New customer? <a href="{{ route('register') }}">Create an account here</a>
        </div>
    </form>
</div>
@endsection
