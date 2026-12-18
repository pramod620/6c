
@csrf

@if ($course->exists)
    @method('PUT')
@endif

<x-form-input
    name="name"
    label="Course Name"
    :value="$course->name"
    placeholder="Enter course name"
    required
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description"
    rows="4"
    placeholder="Enter course description"
/>

<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    :value="$course->duration"
    min="1"
    required
/>

<x-form-input
    name="fee"
    label="Course Fee"
    type="number"
    :value="$course->fee"
    min="0"
    step="0.01"
    required
/>

<div class="mb-5">
    <label for="difficulty"
           class="mb-2 block text-sm font-semibold text-slate-700">
        Difficulty
    </label>

    <select
        id="difficulty"
        name="difficulty"
        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
        required
    >
        <option value="">Select difficulty</option>

        @foreach (['Easy', 'Medium', 'Hard'] as $level)
            <option
                value="{{ $level }}"
                @selected(old('difficulty', $course->difficulty) === $level)
            >
                {{ $level }}
            </option>
        @endforeach
    </select>

    @error('difficulty')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-6 flex items-center gap-3">
    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
        @checked(old('is_active', $course->exists ? $course->is_active : true))
    >

    <label for="is_active" class="text-sm font-medium text-slate-700">
        Course is active
    </label>
</div>

<div class="flex flex-wrap gap-3 border-t border-slate-200 pt-5">
    <button
        type="submit"
        class="rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white transition hover:bg-blue-700"
    >
        {{ $course->exists ? 'Update Course' : 'Create Course' }}
    </button>

    <a
        href="{{ route('courses.index') }}"
        class="rounded-lg bg-slate-200 px-5 py-3 font-semibold text-slate-700 transition hover:bg-slate-300"
    >
        Cancel
    </a>
</div>
