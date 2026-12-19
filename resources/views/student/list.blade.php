<x-layouts.app title="Students">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">Students</h1>
            <p class="text-sm text-gray-500">Browse, search and manage all registered students.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="inline-block text-center bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700">Create Student</a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <div class="max-w-md">
                <label for="student-search" class="block mb-1 text-sm font-medium text-gray-700">Search Students</label>
                <input type="search" id="student-search" placeholder="Search students..."
                       class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-sm text-left">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination"
             class="flex items-center justify-between gap-2 p-4 border-t border-gray-200">
            <button type="button" id="student-previous"
                    class="inline-block text-center bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-blue-600"
                    disabled>Previous</button>
            <span id="student-page" class="text-sm text-gray-500">Page 1</span>
            <button type="button" id="student-next"
                    class="inline-block text-center bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-blue-600">Next</button>
        </div>
    </div>

    <script>
        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearch = document.querySelector('#student-search');

        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentTimeout;

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        async function loadStudents(page = 1) {
            // Current search value + page become ?search=...&page=...
            const params = new URLSearchParams({
                search: studentSearch.value,
                page: page
            });

            // Abort the previous request, then create a new controller
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            try {
                const response = await fetch(`{{ route('students.data') }}?${params}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }

                const data = await response.json();

                renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                studentTableBody.innerHTML =
                    '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Could not load students. Please try again.</td></tr>';
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                studentTableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
                return;
            }

            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap">${student.id}</td>
                        <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <a href="/students/${student.id}" class="text-blue-600 hover:underline">View</a>
                                <a href="/students/${student.id}/edit" class="text-blue-600 hover:underline">Edit</a>
                            </div>
                        </td>
                    </tr>
                `;
            });

            studentTableBody.innerHTML = studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        // Load the first page once the HTML is ready
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced search, always restarts from page 1
        studentSearch.addEventListener('input', function () {
            clearTimeout(studentTimeout);
            studentTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>