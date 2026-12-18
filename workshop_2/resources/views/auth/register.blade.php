
@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="mx-auto mt-10 max-w-md rounded-xl border border-gray-200 bg-white p-8 shadow-md">

    <h1 class="mb-6 text-2xl font-bold text-gray-800">Register</h1>

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <div class="mb-5">
            <label for="name" class="mb-2 block font-medium text-gray-700">
                Name
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
                class="block w-full rounded-md border border-gray-400 bg-white px-3 py-2 text-gray-900 shadow-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200"
            >

            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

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

        <div class="mb-5">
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

        <div class="mb-6">
            <label for="password_confirmation" class="mb-2 block font-medium text-gray-700">
                Confirm Password
            </label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                required
                class="block w-full rounded-md border border-gray-400 bg-white px-3 py-2 text-gray-900 shadow-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <button
            type="submit"
            class="w-full rounded-md bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-400"
        >
            Register
        </button>
    </form>

    <p class="mt-5 text-center text-gray-600">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:underline">
            Login here
        </a>
    </p>
</div>
@endsection
