<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Students</h1>
            <p class="mt-1 text-sm text-slate-500">View, search and manage all registered students.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 cursor-pointer self-start md:self-auto">Create Student</a>
    </div>

    {{-- 3.5 Search box --}}
    <div class="mb-6">
        <label for="student-search" class="mb-1 block text-sm font-medium text-slate-700">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students by name, email or phone..."
            autocomplete="off"
            class="block w-full max-w-md rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
        >
        <p id="student-status" class="mt-2 text-sm text-rose-600"></p>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-indigo-50 text-indigo-800">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                {{-- 3.4 No @foreach: the rows are created by JavaScript using the Fetch API --}}
                <tbody id="student-table-body" class="divide-y divide-slate-200">
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">Loading students...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- 3.6 Previous / Next buttons --}}
    <div id="student-pagination" class="mt-4 flex flex-wrap items-center gap-3">
        <button type="button" id="student-previous" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 cursor-pointer disabled:cursor-not-allowed disabled:opacity-50" disabled>
            Previous
        </button>

        <span id="student-page" class="text-sm text-slate-600">
            Page 1
        </span>

        <button type="button" id="student-next" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 cursor-pointer disabled:cursor-not-allowed disabled:opacity-50" disabled>
            Next
        </button>
    </div>

    <script>
        const studentDataUrl = @json(route('students.data'));
        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentStatus = document.querySelector('#student-status');

        // 3.7 Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;   // 3.13 AbortController for the current request
        let studentSearchTimeout;       // 3.12 for debouncing

        /**
         * 3.8 Load one page of students from the server using Fetch.
         */
        async function loadStudents(page = 1) {
            // Get the current search value
            const search = studentSearchInput.value.trim();

            // Build the URL: /students/data?page=1  or  /students/data?search=john&page=1
            const params = new URLSearchParams();
            if (search !== '') {
                params.set('search', search);
            }
            params.set('page', page);

            // 3.13 Abort the previous request, then create a new AbortController
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            studentStatus.textContent = '';

            try {
                // Send the Fetch request
                const response = await fetch(`${studentDataUrl}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                // Check whether the response was successful
                if (response.status === 401) {
                    throw new Error('Your session has expired. Please log in again.');
                }
                if (!response.ok) {
                    throw new Error(`Server error (${response.status}). Please try again.`);
                }

                // Convert the response to JSON
                const data = await response.json();

                // Render the students
                studentTableBody.innerHTML = renderStudents(data);

                // Update the pagination state and the controls
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage, data.total);
            } catch (error) {
                // A cancelled request is expected (we aborted it on purpose)
                if (error.name === 'AbortError') {
                    return;
                }

                // A genuine error: network failure or server error
                studentStatus.textContent = error instanceof TypeError
                    ? 'Network error: could not reach the server. Check your connection.'
                    : error.message;
            }
        }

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
         * Convert the student data to table rows (HTML).
         * Fixed: the PDF's version used "return;" here, so "No students found." never appeared.
         */
        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            let studentTableRows = '';

            data.students.forEach(student => {
                const id = encodeURIComponent(student.id);

                studentTableRows += `
                    <tr class="hover:bg-indigo-50/50">
                        <td class="px-4 py-3 text-slate-500">${escapeHtml(student.id)}</td>
                        <td class="px-4 py-3 font-medium text-slate-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-slate-700">${escapeHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-700">${escapeHtml(student.phone)}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="/students/${id}"
                                   class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-100">View</a>
                                <a href="/students/${id}/edit"
                                   class="rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-700">Edit</a>
                                <form action="/students/${id}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit"
                                            class="whitespace-nowrap rounded-lg bg-rose-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-rose-700 cursor-pointer">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        /**
         * Update the Previous / Next buttons and the page label.
         */
        function updateStudentPagination(currentStudentPage, lastStudentPage, total = null) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page
            pageLabel.textContent = total === null
                ? `Page ${currentStudentPage} of ${lastStudentPage}`
                : `Page ${currentStudentPage} of ${lastStudentPage} (${total} students)`;
        }

        // 3.9 Load the first page when the page has loaded
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // 3.10 Next button
        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // 3.11 Previous button
        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // 3.12 Debounced search: always starts again from page 1
        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>