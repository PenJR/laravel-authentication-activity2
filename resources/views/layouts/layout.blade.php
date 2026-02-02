<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Todo App')</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', system-ui, sans-serif;
    color: #e5e7eb;
    line-height: 1.6;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background:
        repeating-linear-gradient(
            45deg,
            rgba(255,255,255,0.03),
            rgba(255,255,255,0.03) 1px,
            transparent 1px,
            transparent 12px
        ),
        linear-gradient(180deg, #020617, #000000);
}

/* NAVBAR */
nav {
    padding: 1.2rem 3rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

nav ul {
    list-style: none;
    display: flex;
    gap: 1.8rem;
}

nav a {
    color: #e5e7eb;
    text-decoration: none;
    font-weight: 600;
    position: relative;
    font-size: 0.95rem;
}

nav a::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: -6px;
    width: 0;
    height: 2px;
    background: #3b82f6;
    transition: width 0.3s ease;
}

nav a:hover::after {
    width: 100%;
}

.nav-right {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.user-badge {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    padding: 0.4rem 0.7rem;
    border-radius: 999px;
    font-size: 0.85rem;
    color: #e5e7eb;
}

/* WELCOME HEADER */
.hero-title {
    text-align: center;
    margin-top: 3rem;
    font-size: 2.8rem;
    font-weight: 700;
    color: #ffffff;
}

.container {
    max-width: 650px;
    width: 90%;
    min-height: 420px;
    margin: 3rem auto;
    padding: 2.5rem;

    background:
        repeating-linear-gradient(
            120deg,
            rgba(255,255,255,0.035),
            rgba(255,255,255,0.035) 1px,
            transparent 1px,
            transparent 18px
        ),
        repeating-linear-gradient(
            60deg,
            rgba(255,255,255,0.035),
            rgba(255,255,255,0.035) 1px,
            transparent 1px,
            transparent 18px
        ),
        rgba(15, 23, 42, 0.65);

    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.08);
    box-shadow:
        0 30px 60px rgba(0,0,0,0.6),
        inset 0 1px 0 rgba(255,255,255,0.05);

    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* FOOTER */
footer {
    margin-top: auto;
    text-align: center;
    padding: 2.5rem 1rem;
    color: #9ca3af;
    font-size: 0.9rem;
}

/* FORM ELEMENTS */
form {
    display: flex;
    flex-direction: column;
    gap: 1.4rem;
}

.profile-image-wrapper {
    display: flex;
    justify-content: center;
    margin: 1.5rem 0 2rem;
}

.profile-avatar {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid rgba(255,255,255,0.2);
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
}


.nav-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(255,255,255,0.25);
}


label {
    font-size: 0.85rem;
    color: #9ca3af;
    letter-spacing: 0.04em;
}

input {
    background: rgba(2, 6, 23, 0.6);
    border: 1px solid rgba(255,255,255,0.08);
    padding: 0.85rem 1rem;
    border-radius: 10px;
    color: #f9fafb;
    font-size: 0.95rem;
    outline: none;
    transition: border 0.2s ease, box-shadow 0.2s ease;
}

input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.2);
}

button {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    border: none;
    padding: 0.9rem;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 30px rgba(37,99,235,0.35);
}

/* LINKS */
.auth-link {
    text-align: center;
    font-size: 0.85rem;
    color: #9ca3af;
}

.auth-link a {
    color: #60a5fa;
    text-decoration: none;
}

.auth-link a:hover {
    text-decoration: underline;
}

/* ALERTS */
.alert {
    padding: 0.9rem 1rem;
    border-radius: 10px;
    font-size: 0.85rem;
}

.alert-error {
    background: rgba(239,68,68,0.15);
    color: #fca5a5;
}

.alert-success {
    background: rgba(34,197,94,0.15);
    color: #86efac;
}

/* TASK LIST */
.task-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.85rem 1rem;
    background: rgba(2, 6, 23, 0.6);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.06);
}

.task-actions {
    display: flex;
    gap: 0.6rem;
}

.task-actions a,
.task-actions button {
    background: none;
    border: none;
    color: #60a5fa;
    font-size: 0.85rem;
    cursor: pointer;
}

</style>
</head>
<body>

@php
    use App\Models\User;

    $navUser = null;
    if (session()->has('user_id')) {
        $navUser = User::find(session('user_id'));
    }
@endphp


{{-- NAVBAR --}}
<nav>
    <ul>
        <li><a href="{{ route('home') }}">Tasks</a></li>

        @if(session()->has('user_id'))
            <li><a href="{{ route('tasks.index') }}">Tasks</a></li>
            <li><a href="{{ route('profile.show') }}">Profile</a></li>
        @endif
    </ul>

    @if(session()->has('user_id'))
        <div class="nav-right">
            <div class="user-badge">
                @if($navUser && $navUser->profile_image)
                    <img
                        src="{{ asset('storage/' . $navUser->profile_image) }}"
                        alt="Profile"
                        class="nav-avatar"
                    >
                @else
                    {{ $navUser->name ?? 'User' }}
                @endif
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    style="
                        background:none;
                        border:1px solid rgba(255,255,255,0.15);
                        padding:0.45rem 0.9rem;
                        border-radius:10px;
                        color:#f87171;
                        font-size:0.85rem;
                        cursor:pointer;
                    "
                >
                    Logout
                </button>
            </form>
        </div>
    @endif
</nav>


{{-- OPTIONAL PAGE HEADER --}}
@hasSection('page-header')
    <h1 class="hero-title">@yield('page-header')</h1>
@endif

<div class="container">
    @yield('content')
</div>

<footer>
    <p>&copy; {{ date('Y') }} Todo App. All rights reserved.</p>
</footer>

</body>
</html>
