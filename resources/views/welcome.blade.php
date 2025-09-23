@extends('layouts.app_layout')

@section('title', 'Home')

@section('content')

@if (Auth::check())
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
                @include('components.alert')
            <h1 class="display-4 text-white">Welcome Back, {{ Auth::user()->name }}!</h1>
            <p class="lead" style="color: #ccc;">You are now logged into your dashboard.</p>
            <hr class="my-4" style="color: #444;">
            <p style="color: #999;">From here you can manage your products, view your profile, or explore other features.</p>

            <a class="btn btn-light mt-4" href="{{ route('products.index') }}" role="button">Go to Products</a>

        </div>
    </div>
</div>
@else
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <h1 class="display-4 text-white">Welcome Dear User!</h1>
            <p class="lead" style="color: #ccc;">Please logged into the system & enjoy it...</p>
            <hr class="my-4" style="color: #444;">

            <a class="btn btn-light mt-4" href="{{ route('user.login') }}" role="button">Go to Login</a>

        </div>
    </div>
</div>

@endif
@endsection
