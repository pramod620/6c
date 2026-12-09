
@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="page-header">
        <div>
            <h1>Courses</h1>
            <p>Manage available training courses.</p>
        </div>

        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            + Add Course
        </a>
    </div>

    {{-- Workshop 5: Search --}}
    <section class="card">
        <div class="form-group">
            <label for="course-search">Search Courses</label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
            >
        </div>
    </section>

    <section class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">
                    @forelse ($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->name }}</td>
                            <td>{{ $course->duration }} weeks</td>
                            <td>
                                {{ number_format((float) $course->fee, 2) }}
                            </td>
                            <td>{{ $course->difficulty }}</td>

                            <td>
                                <span class="status {{ $course->is_active ? 'active' : 'inactive' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="actions">
                                <a href="{{ route('courses.show', $course) }}"
                                   class="btn btn-secondary">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                   class="btn btn-primary">
                                    Edit
                                </a>

                                <x-delete-form
                                    :action="route('courses.destroy', $course)"
                                    message="Delete this course?"
                                />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    const searchUrl = @json(route('courses.search'));
    const csrfToken = @json(csrf_token());

    let searchTimeout;
    let courseController = null;

    // Escape HTML before inserting server-provided values.
    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function buildTableRow(course) {
        return `
            <tr>
                <td>${escapeHTML(course.id)}</td>

                <td>${escapeHTML(course.name)}</td>

                <td>${escapeHTML(course.duration)} weeks</td>

                <td>Rs. ${Number(course.fee).toFixed(2)}</td>

                <td>${escapeHTML(course.difficulty)}</td>

                <td>
                    <span class="status ${course.is_active ? 'active' : 'inactive'}">
                        ${course.is_active ? 'Active' : 'Inactive'}
                    </span>
                </td>

                <td class="actions">
                    <a href="/courses/${encodeURIComponent(course.id)}"
                       class="btn btn-secondary">
                        View
                    </a>

                    <a href="/courses/${encodeURIComponent(course.id)}/edit"
                       class="btn btn-primary">
                        Edit
                    </a>

                    <form action="/courses/${encodeURIComponent(course.id)}"
                          method="POST"
                          class="inline-form"
                          onsubmit="return confirm('Delete this course?')">

                        <input type="hidden"
                               name="_token"
                               value="${csrfToken}">

                        <input type="hidden"
                               name="_method"
                               value="DELETE">

                        <button type="submit" class="btn">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        `;
    }

    async function searchCourses(search) {

        // Cancel previous request.
        if (courseController) {
            courseController.abort();
        }

        courseController = new AbortController();

        const params = new URLSearchParams({
            search: search
        });

        try {

            const response = await fetch(
                `${searchUrl}?${params.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: courseController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Unable to search courses.');
            }

            const courses = await response.json();

            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                `;
                return;
            }

            courseResults.innerHTML = courses
                .map(course => buildTableRow(course))
                .join('');

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7">
                        Error loading courses. Please try again.
                    </td>
                </tr>
            `;
        }
    }

    // Debouncing
    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimeout);

        const search = this.value;

        searchTimeout = setTimeout(function () {
            searchCourses(search);
        }, 500);

    });
</script>
@endsection
