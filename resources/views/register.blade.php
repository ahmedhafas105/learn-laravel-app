@extends('layouts.app_layout')

@section('title', 'Sign Up')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
<div class="split-screen-container">
        <!-- LEFT PANE: Image, Nav, and Welcome Message -->
        <div class="left-pane">
            <nav class="main-nav">
                <div class="logo">Borcelle.</div>
                <ul>
                    <li><a href="#">HOME</a></li>
                    <li><a href="#">ABOUT US</a></li>
                    <li><a href="#">CONTACT</a></li>
                    <li><a href="#" class="active">SIGN UP</a></li>
                </ul>
            </nav>

            <div class="welcome-text">
                <h1>Welcome!</h1>
            </div>
        </div>

        <!-- RIGHT PANE: Sign Up Form -->
        <div class="right-pane">
            <div class="signup-form-wrapper">
                <h2>Sign up</h2>
                <form>
                    <div class="form-group">
                        <label class="form-label" for="fullName">Full Name</label>
                        <input type="text" id="fullName" class="form-control" placeholder="Daniel Gallego">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" class="form-control" placeholder="hello@reallygreatsite.com">
                    </div>

                    <div class="password-row">
                        <div class="password-field">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" class="form-control" placeholder="Password">
                            <i class="bi bi-eye-slash"></i>
                        </div>
                        <div class="password-field">
                            <label class="form-label" for="confirmPassword">Confirm Password</label>
                            <input type="password" id="confirmPassword" class="form-control" placeholder="Confirm Password">
                            <i class="bi bi-eye-slash"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark py-3 px-4">Create Account</button>
                    
                    <div class="or-separator"><span>Or</span></div>
                    
                    <a href="#" class="btn btn-light py-3 px-4">Log in</a>
                </form>
            </div>
        </div>
    </div>
@endsection