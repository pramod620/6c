
@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="mx-auto mt-10 max-w-md rounded-xl border border-gray-200 bg-white p-8 shadow-md">

    <h1 class="mb-6 text-2xl font-bold text-gray-800">Login</h1>

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <div class="mb-5">
            <label for="email" class="mb-2 block font-medium text-gray-700">
                Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                class="block w-full rounded-md border border-gray-400 bg-white px-3 py-2 text-gray-900 shadow-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200"
            >

            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="password" class="mb-2 block font-medium text-gray-700">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                required
                class="block w-full rounded-md border border-gray-400 bg-white px-3 py-2 text-gray-900 shadow-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200"
            >

            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full rounded-md bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-400"
        >
            Login
        </button>
    </form>

    <p class="mt-5 text-center text-gray-600">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold text-blue-700 hover:underline">
            Register here
        </a>
    </p>
</div>
@endsection
