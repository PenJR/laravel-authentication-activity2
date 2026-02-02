@extends('layouts.layout')

@section('title', 'Register')

@section('page-header')
Register
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('register') }}" method="POST">
    @csrf

    <label for="name">Name</label>
    <input type="text" name="name" placeholder="Enter your name" required>

    <label for="email">Email</label>
    <input type="email" name="email" placeholder="Enter your email" required>

    <label for="password">Password</label>
    <input type="password" name="password" placeholder="Enter your password" required>

    <label for="password_confirmation">Confirm Password</label>
    <input type="password" name="password_confirmation" placeholder="Confirm your password" required>

    <button type="submit">Register</button>
</form>

<p class="auth-link">
    Already have an account? <a href="{{ route('login') }}">Login here</a>
</p>

@endsection
