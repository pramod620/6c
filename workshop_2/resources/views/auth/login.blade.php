@extends('layouts.app')

@section('title', 'Login')

@section('content')

<h1>Login</h1>

<form action="{{ route('login.submit') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
        >

        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label>Password</label>
        <input
            type="password"
            name="password"
            required
        >

        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="btn">Login</button>
</form>

<p>
    Don't have an account?
    <a href="{{ route('register') }}">Register here</a>
</p>

@endsection
