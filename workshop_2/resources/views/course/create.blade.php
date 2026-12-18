
@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">
            Create Course
        </h1>

        <p class="mt-2 text-slate-500">
            Add a new course to the institute.
        </p>
    </div>

    <section class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <form action="{{ route('courses.store') }}" method="POST">
            @include('course._form')
        </form>
    </section>
@endsection
