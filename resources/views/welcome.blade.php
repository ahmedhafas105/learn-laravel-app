@extends('layouts.app_layout')

@section('title', 'Home')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">

            <!-- Display a success message after login -->
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <h1 class="display-4 text-white">Welcome Back, {{ Auth::user()->name }}!</h1>
            <p class="lead" style="color: #ccc;">You are now logged into your dashboard.</p>
            <hr class="my-4" style="color: #444;">
            <p style="color: #999;">From here you can manage your products, view your profile, or explore other features.</p>

            <a class="btn btn-light mt-4" href="{{ route('products.index') }}" role="button">Go to Products</a>

        </div>
    </div>
</div>
@endsection
