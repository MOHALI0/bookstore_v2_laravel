@extends('layouts.main')

@section('title', 'Register')

@section('content')
<div class="form-container-card" style="max-width: 540px;">
    <div class="form-header">
        <h2>📝 Create Customer Account</h2>
        <p>Register as a student or customer to purchase books and track your orders.</p>
    </div>

    <!-- Validation Error Messages -->
    @if($errors->any())
        <div class="alert alert-danger">
            <div>
                <div class="alert-title">⚠️ Please fix the following errors:</div>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Registration Form -->
    <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <div class="form-group">
            <label for="name">Full Name <span style="color: var(--danger);">*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                placeholder="e.g., Ali Ahmed"
                value="{{ old('name') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Email Address <span style="color: var(--danger);">*</span></label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                placeholder="e.g., student@jazanu.edu.sa"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="password">Password <span style="color: var(--danger);">*</span></label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Min 6 characters"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password <span style="color: var(--danger);">*</span></label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Re-enter password"
                    required
                >
            </div>
        </div>

        <div class="form-buttons">
            <button type="submit" class="btn btn-primary" style="flex: 1;">
                Create Account
            </button>
        </div>

        <div style="margin-top: 1rem; text-align: center; font-size: 0.88rem;">
            Already have an account? <a href="{{ route('login') }}">Sign in here</a>
        </div>
    </form>
</div>
@endsection
