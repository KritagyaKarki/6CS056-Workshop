<x-layouts.app title="Students">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    {{-- 3.5 Search box --}}
    <div class="form-group" style="margin: 15px 0;">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students by name, email or phone..."
            autocomplete="off"
            style="width: 100%; max-width: 400px; padding: 8px;"
        >
        <p id="student-status" style="margin: 6px 0; color: #c0392b;"></p>
    </div>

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
        {{-- 3.4 No @foreach: the rows are created by JavaScript using the Fetch API --}}
        <tbody id="student-table-body">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    {{-- 3.6 Previous / Next buttons --}}
    <div id="student-pagination" style="display: flex; align-items: center; gap: 12px; margin-top: 15px;">
        <button type="button" id="student-previous" class="btn" disabled>
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button type="button" id="student-next" class="btn" disabled>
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
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            let studentTableRows = '';

            data.students.forEach(student => {
                const id = encodeURIComponent(student.id);

                studentTableRows += `
                    <tr>
                        <td>${escapeHtml(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${id}">View</a>
                            <a href="/students/${id}/edit">Edit</a>
                            <form action="/students/${id}" method="POST" style="display: inline;"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
                            </form>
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