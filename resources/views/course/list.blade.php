<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    {{-- Workshop 5: search box --}}
    <div class="form-group" style="margin: 15px 0;">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
            style="width: 100%; max-width: 400px; padding: 8px;"
        >
        <p id="course-search-status" style="margin: 6px 0; color: #c0392b;"></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        {{-- The ID lets JavaScript replace the rows with search results --}}
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const searchUrl = @json(route('courses.search'));
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const searchStatus = document.querySelector('#course-search-status');

        let searchTimeout;           // for debouncing
        let courseController = null; // for aborting old requests

        /**
         * Ask the server for courses matching the search term, then redraw the table.
         */
        async function searchCourses(search) {
            // 2.7 Abort the previous request (if it is still running)
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            // 2.4 Build the URL: /courses/search?search=...
            const params = new URLSearchParams({ search: search.trim() });

            searchStatus.textContent = '';

            // 2.8 Handle network failures and server errors
            try {
                const response = await fetch(`${searchUrl}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal,
                });

                if (response.status === 401) {
                    throw new Error('Your session has expired. Please log in again.');
                }
                if (!response.ok) {
                    throw new Error(`Server error (${response.status}). Please try again.`);
                }

                const data = await response.json();

                // Update the table with the returned data
                if (data.courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;
                } else {
                    courseResults.innerHTML = data.courses.map(buildTableRow).join('');
                }
            } catch (error) {
                // A cancelled request is expected, not an error
                if (error.name === 'AbortError') {
                    return;
                }

                // fetch() throws a TypeError when the network is down
                searchStatus.textContent = error instanceof TypeError
                    ? 'Network error: could not reach the server. Check your connection.'
                    : error.message;
            }
        }

        // 2.6 Debounced search: wait until the user stops typing for 300 ms
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });

        /**
         * Escape text before putting it into HTML (prevents XSS).
         */
        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        /**
         * Build one <tr> for a course (same columns as the Blade table above).
         */
        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
            const id = encodeURIComponent(course.id);

            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>${fee}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${id}">View</a>
                        <a href="/courses/${id}/edit">Edit</a>
                        <form action="/courses/${id}" method="POST" style="display: inline;"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>