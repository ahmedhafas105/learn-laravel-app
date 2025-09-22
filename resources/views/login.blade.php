@extends('layouts.app_layout')

@section('title', 'Log In')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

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
                <h2>Log In</h2>
                <form>                    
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
                    </div> 
                    <button type="submit" class="btn btn-dark py-3 px-4">Submit</button>
                    
                    <div class="or-separator"><span>Or</span></div>

                    <a href="{{ route('user.register') }}" class="btn btn-light py-3 px-4">Sign Up</a>
                </form>
            </div>
        </div>
    </div>
@endsection