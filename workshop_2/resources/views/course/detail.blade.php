
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Course Details
            </h1>

            <p class="mt-2 text-slate-500">
                View the information for this course.
            </p>
        </div>

        <a
            href="{{ route('courses.edit', $course) }}"
            class="rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700"
        >
            Edit Course
        </a>
    </div>

    <section class="max-w-3xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="border-b border-slate-100 pb-3">
            <p class="text-sm text-slate-500">Course ID</p>
            <p class="font-semibold">{{ $course->id }}</p>
        </div>

        <div class="border-b border-slate-100 pb-3">
            <p class="text-sm text-slate-500">Course Name</p>
            <p class="font-semibold">{{ $course->name }}</p>
        </div>

        <div class="border-b border-slate-100 pb-3">
            <p class="text-sm text-slate-500">Description</p>
            <p>{{ $course->description ?: 'Not provided' }}</p>
        </div>

        <div class="border-b border-slate-100 pb-3">
            <p class="text-sm text-slate-500">Duration</p>
            <p class="font-semibold">{{ $course->duration }} weeks</p>
        </div>

        <div class="border-b border-slate-100 pb-3">
            <p class="text-sm text-slate-500">Fee</p>
            <p class="font-semibold">{{ number_format((float) $course->fee, 2) }}</p>
        </div>

        <div class="border-b border-slate-100 pb-3">
            <p class="text-sm text-slate-500">Difficulty</p>
            <p class="font-semibold">{{ $course->difficulty }}</p>
        </div>

        <div class="border-b border-slate-100 pb-3">
            <p class="text-sm text-slate-500">Status</p>

            @if ($course->is_active)
                <span class="inline-block rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-700">
                    Active
                </span>
            @else
                <span class="inline-block rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-600">
                    Inactive
                </span>
            @endif
        </div>

        <div>
            <p class="text-sm text-slate-500">Created</p>
            <p>{{ $course->created_at?->format('Y-m-d H:i') }}</p>
        </div>

        <a
            href="{{ route('courses.index') }}"
            class="inline-block rounded-lg bg-slate-200 px-5 py-3 font-semibold text-slate-700 hover:bg-slate-300"
        >
            Back to Courses
        </a>
    </section>
@endsection
