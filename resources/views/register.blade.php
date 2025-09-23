@extends('layouts.auth_layout')

@section('title', 'Sign Up')

@section('styles') <link rel="stylesheet" href="{{ asset('css/auth.css') }}"> @endsection

@section('content')

<div class="auth-container">
    <div class="auth-form-wrapper">
        <h2>Sign Up</h2>
        <form method="POST" action="{{ route('user.register.post')}}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="fullName">Full Name</label>
                <input type="text" id="fullName" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Full Name" required>
                @error('name') <span class="text-danger mt-1" style="font-size: 0.9em;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="your@email.com" required>
                @error('email') <span class="text-danger mt-1" style="font-size: 0.9em;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required>
                @error('password') <span class="text-danger mt-1" style="font-size: 0.9em;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
            </div>
            <button type="submit" class="btn btn-dark">Create Account</button>
        </form>

        <!-- Link to switch to the login page -->
        <p class="auth-switch-link">
            Already have an account? <a href="{{ route('user.login') }}">Log In</a>
        </p>
    </div>
</div>
@endsection
