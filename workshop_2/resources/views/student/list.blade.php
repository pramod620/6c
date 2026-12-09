
<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    {{-- Workshop 5: Student Search --}}
    <div class="form-group">

        <label for="student-search">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
        >

    </div>

    {{-- Student Table --}}
    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        {{-- JavaScript loads student rows here --}}
        <tbody id="student-table-body">

            <tr>
                <td colspan="5">Loading students...</td>
            </tr>

        </tbody>

    </table>

    {{-- Pagination --}}
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

    </div>

    <script>

        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;

        // Abort controller
        let studentController = null;

        // Debounce timeout
        let studentSearchTimeout;

        const studentSearch =
            document.querySelector('#student-search');

        const studentTableBody =
            document.querySelector('#student-table-body');

        const studentDataUrl =
            @json(route('students.data'));

        // Escape HTML before rendering student data.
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

        // Render students.
        function renderStudents(data) {

            let studentTableRows = '';

            if (data.students.length === 0) {

                studentTableRows = `
                    <tr>
                        <td colspan="5">
                            No students found.
                        </td>
                    </tr>
                `;

                studentTableBody.innerHTML = studentTableRows;

                return;
            }

            data.students.forEach(student => {

                studentTableRows += `

                    <tr>

                        <td>${escapeHTML(student.id)}</td>

                        <td>${escapeHTML(student.name)}</td>

                        <td>${escapeHTML(student.email)}</td>

                        <td>${escapeHTML(student.phone)}</td>

                        <td>

                            <a href="/students/${encodeURIComponent(student.id)}">
                                View
                            </a>

                            <a href="/students/${encodeURIComponent(student.id)}/edit">
                                Edit
                            </a>

                        </td>

                    </tr>

                `;

            });

            studentTableBody.innerHTML = studentTableRows;
        }

        // Update pagination controls.
        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {

            const previousButton =
                document.querySelector('#student-previous');

            const nextButton =
                document.querySelector('#student-next');

            const pageLabel =
                document.querySelector('#student-page');

            // Disable Previous on first page.
            previousButton.disabled =
                currentStudentPage === 1;

            // Disable Next on last page.
            nextButton.disabled =
                currentStudentPage === lastStudentPage;

            // Display current page.
            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Load students using Fetch API.
        async function loadStudents(page = 1) {

            // Abort previous request.
            if (studentController) {
                studentController.abort();
            }

            // Create new controller.
            studentController = new AbortController();

            const search = studentSearch.value;

            // Build request URL.
            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `${studentDataUrl}?${params.toString()}`;

            try {

                const response = await fetch(url, {

                    headers: {
                        'Accept': 'application/json'
                    },

                    signal: studentController.signal

                });

                // Check response.
                if (!response.ok) {
                    throw new Error('Unable to load students.');
                }

                // Convert response to JSON.
                const data = await response.json();

                // Render students.
                renderStudents(data);

                // Update pagination variables.
                currentStudentPage = data.current_page;

                lastStudentPage = data.last_page;

                // Update pagination buttons.
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Ignore cancelled requests.
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">
                            Error loading students. Please try again.
                        </td>
                    </tr>
                `;

            }
        }

        // Initial page load.
        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

        });

        // Next button.
        document
            .querySelector('#student-next')
            .addEventListener('click', function () {

                if (currentStudentPage < lastStudentPage) {

                    loadStudents(currentStudentPage + 1);

                }

            });

        // Previous button.
        document
            .querySelector('#student-previous')
            .addEventListener('click', function () {

                if (currentStudentPage > 1) {

                    loadStudents(currentStudentPage - 1);

                }

            });

        // Debounced student search.
        studentSearch.addEventListener('input', function () {

            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function () {

                // Search always starts from page 1.
                loadStudents(1);

            }, 500);

        });

    </script>

</x-layouts.app>
