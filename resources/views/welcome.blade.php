@extends('layouts.app_layout')
@section('title', 'Home Page')
@section('content')
    <div class="container text-center py-5">

        @include('components.alert')

        <h1 class="display-4 text-white">Welcome Back, {{ $user->name }}!</h1>
        <p class="lead text-white-50">You have successfully logged in.</p>

    </div>
@endsection
