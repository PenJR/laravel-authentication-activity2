@extends('layouts.layout')

@section('title', 'Edit Profile')

@section('content')
    <h2>Edit Profile</h2>

    @if ($user->profile_image)
    <div class="profile-image-wrapper">
        <img
            src="{{ asset('storage/' . $user->profile_image) }}"
            alt="Profile Image"
            class="profile-avatar"
        >
    </div>
@endif


    <!-- Display success or error message -->
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ url('/profile') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('POST')

        <!-- Name -->
        <label for="name">Name</label>
        <input type="text" name="name" value="{{ $user->name }}" required>

        <!-- Email -->
        <label for="email">Email</label>
        <input type="email" name="email" value="{{ $user->email }}" required>

        <!-- Profile Image -->
        <label for="profile_image">Profile Image</label>
        <input type="file" name="profile_image" accept="image/*">

        @if ($user->profile_image)
            <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Profile Image" width="100">
        @endif

        <!-- Password -->
        <label for="password">New Password</label>
        <input type="password" name="password" placeholder="New Password">

        <!-- Confirm New Password -->
        <label for="password_confirmation">Confirm New Password</label>
        <input type="password" name="password_confirmation" placeholder="Confirm New Password">

        <button type="submit">Update Profile</button>
    </form>
@endsection
