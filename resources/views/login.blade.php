@extends('layouts.app_layout')

@section('title', 'Login')

@section('styles')
    {{-- Link to the login-page specific stylesheet --}}
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('content')
<div class="container">
    <div class="login-wrapper">
        <!-- Left Side -->
        <div class="left-side">
            <div class="welcome-text">
                <h1>Welcome Back!</h1>
            </div>
        </div>

        <!-- Right Side (Login Form) -->
        <div class="right-side">
            <div class="login-form">
                <h2>Log in</h2>
                <form>
                    <div class="input-group mb-4">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" placeholder="Username">
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" placeholder="Password">
                        <span class="input-group-text"><i class="bi bi-eye-slash"></i></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">
                                Remember Me
                            </label>
                        </div>
                        <a href="#" class="forgot-password">Forgot Password?</a>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-dark btn-log-in">Log in</button>
                    </div>
                    <div class="or-separator">
                        <span>Or</span>
                    </div>
                     <div class="d-grid">
                        <a href="{{ route('user.register') }}"><button type="button" class="btn btn-light btn-sign-up">Sign up</button></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection