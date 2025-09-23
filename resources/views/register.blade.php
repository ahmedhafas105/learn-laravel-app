@extends('layouts.app_layout')

@section('title', 'Sign Up')

@section('styles') <link rel="stylesheet" href="{{ asset('css/register.css') }}"> @endsection

@section('content')
<div class="split-screen-container">
        <!-- LEFT PANE: Image, Nav, and Welcome Message -->
        <div class="left-pane">

            <div class="welcome-text">
                <h1>Welcome!</h1>
            </div>
        </div>

        <!-- RIGHT PANE: Sign Up Form -->
        <div class="right-pane">
            <div class="signup-form-wrapper">
                <h2>Sign up</h2>
                <form method="POST" action="{{ route('user.register.post')}}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Full Name">
                        @error('name') <span class="text-danger mt-1" style="font-size: 0.9em;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="your@email.com">
                        @error('email') <span class="text-danger mt-1" style="font-size: 0.9em;">{{ $message }}</span> @enderror
                    </div>

                    <div class="password-row">
                        <div class="password-field">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            @error('password') <span class="text-danger mt-1" style="font-size: 0.9em;">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="password-field">
                            <label class="form-label" for="confirmPassword">Confirm Password</label>
                            <input type="password" id="confirmPassword" name="password_confirmation" class="form-control" placeholder="Confirm Password">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark py-3 px-4">Create Account</button>

                </form>

                    <div class="or-separator"><span>Or</span></div>

                    <a href="{{ route('user.login') }}" class="btn btn-light py-3 px-4">Log in</a>

            </div>
        </div>
    </div>
@endsection
