<x-layouts.app title="Courses">
    {{-- Page header: title, description and primary action --}}
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Courses</h1>
            <p class="mt-1 text-sm text-slate-500">View, search and manage all courses offered by the institute.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center self-start rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 md:self-auto">
            Create Course
        </a>
    </div>

    {{-- Workshop 5: search box --}}
    <div class="mb-6">
        <label for="course-search" class="mb-1 block text-sm font-medium text-slate-700">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
            class="block w-full max-w-md rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
        >
        <p id="course-search-status" class="mt-2 text-sm text-rose-600"></p>
    </div>

    {{-- Listing panel --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-indigo-50 text-indigo-800">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Active</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                {{-- The ID lets JavaScript replace the rows with search results --}}
                <tbody id="course-results" class="divide-y divide-slate-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-indigo-50/50">
                            <td class="px-4 py-3 text-slate-500">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-100">View</a>
                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-700">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-slate-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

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
                            <td colspan="7" class="px-4 py-6 text-center text-slate-500">No courses found.</td>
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
         * Build one <tr> for a course (same columns and styling as the Blade table above).
         */
        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
            const id = encodeURIComponent(course.id);

            return `
                <tr class="hover:bg-indigo-50/50">
                    <td class="px-4 py-3 text-slate-500">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 font-medium text-slate-900">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">${fee}</td>
                    <td class="px-4 py-3 text-slate-700">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 text-slate-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="/courses/${id}"
                               class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-100">View</a>
                            <a href="/courses/${id}/edit"
                               class="rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-700">Edit</a>
                            <form action="/courses/${id}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit"
                                        class="inline-flex items-center justify-center whitespace-nowrap rounded-lg bg-rose-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-rose-700 cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>