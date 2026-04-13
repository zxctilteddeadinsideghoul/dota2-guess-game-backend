@extends('admin.layout')

@section('content')
    <section class="panel">
        <h1>Admin Login</h1>
        <p class="muted">Use a backend admin account to open the user management page.</p>

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">

            <button type="submit">Sign in</button>
        </form>
    </section>
@endsection
