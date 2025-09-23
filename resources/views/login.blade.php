@extends('layouts.auth_layout')

@section('title', 'Log In')
@section('styles') <link rel="stylesheet" href="{{ asset('css/auth.css') }}"> @endsection

@section('content')
<div class="auth-container">
    <div class="auth-form-wrapper">
        <h2>Log In</h2>

        @include('components.alert')

        <form method="POST" action="{{ route('user.login.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="hello@email.com" required>
                @error('email') <span class="text-danger mt-1" style="font-size: 0.9em;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required>
                @error('password') <span class="text-danger mt-1" style="font-size: 0.9em;">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="btn btn-dark">Submit</button>
        </form>
        <!-- Link to switch to the registration page -->
        <p class="auth-switch-link">
            Don't have an account? <a href="{{ route('user.register') }}">Sign Up</a>
        </p>
    </div>
</div>
@endsection
