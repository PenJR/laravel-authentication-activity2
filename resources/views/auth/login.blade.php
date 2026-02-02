@extends('layouts.layout')

@section('title', 'Login')

@section('page-header')
Login
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<form action="{{ route('login') }}" method="POST">
    @csrf

    <label for="email">Email</label>
    <input type="email" name="email" placeholder="Enter your email" required>

    <label for="password">Password</label>
    <input type="password" name="password" placeholder="Enter your password" required>

    <button type="submit">Login</button>
</form>

<p class="auth-link">
    Don't have an account? <a href="{{ route('register') }}">Register here</a>
</p>

@endsection
