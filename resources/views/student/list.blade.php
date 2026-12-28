@extends('layouts.app')
@section('title', 'Students')
@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Search, browse, and manage student records.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex cursor-pointer justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Add Student
        </a>
    </div>
    <div class="mb-6">
        <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
        >
    </div>
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Loading students...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div id="student-pagination" class="mt-5 flex flex-wrap items-center gap-3">
        <button type="button" id="student-previous" disabled class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
            Previous
        </button>
        <span id="student-page" class="text-sm font-medium text-gray-700">Page 1</span>
        <button type="button" id="student-next" disabled class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentTableBody = document.querySelector('#student-table-body');
        const studentDataUrl = @json(route('students.data'));

        function createStudentRow(student) {
            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50';
            [student.id, student.name, student.email, student.phone].forEach((value) => {
                const cell = document.createElement('td');
                cell.className = 'whitespace-nowrap px-4 py-3 text-gray-700';
                cell.textContent = value;
                row.appendChild(cell);
            });

            const actions = document.createElement('td');
            actions.className = 'whitespace-nowrap px-4 py-3';
            const viewLink = document.createElement('a');
            viewLink.href = `/students/${student.id}`;
            viewLink.textContent = 'View';
            viewLink.className = 'font-medium text-blue-600 hover:text-blue-700';
            actions.appendChild(viewLink);
            actions.appendChild(document.createTextNode(' '));

            const editLink = document.createElement('a');
            editLink.href = `/students/${student.id}/edit`;
            editLink.textContent = 'Edit';
            editLink.className = 'ml-3 font-medium text-blue-600 hover:text-blue-700';
            actions.appendChild(editLink);
            row.appendChild(actions);

            return row;
        }

        function renderStudents(data) {
            if (!Array.isArray(data.students) || data.students.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 5;
                cell.className = 'px-4 py-8 text-center text-gray-500';
                cell.textContent = 'No students found.';
                row.appendChild(cell);
                return row;
            }

            return document.createDocumentFragment();
        }

        function showStudentMessage(message) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 5;
            cell.className = 'px-4 py-8 text-center text-gray-500';
            cell.textContent = message;
            row.appendChild(cell);
            studentTableBody.replaceChildren(row);
        }

        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentPage === 1;
            nextButton.disabled = currentPage === lastPage;
            pageLabel.textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            studentController?.abort();
            studentController = new AbortController();

            const params = new URLSearchParams({
                search: document.querySelector('#student-search').value,
                page: String(page),
            });

            try {
                const response = await fetch(`${studentDataUrl}?${params}`, {
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}`);
                }

                const data = await response.json();
                if (!Array.isArray(data.students)) {
                    throw new Error('The student response was invalid.');
                }

                const fragment = renderStudents(data);
                if (data.students.length > 0) {
                    data.students.forEach((student) => fragment.appendChild(createStudentRow(student)));
                }
                studentTableBody.replaceChildren(fragment);

                currentStudentPage = Number(data.current_page);
                lastStudentPage = Number(data.last_page);
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                showStudentMessage('Unable to load students. Please try again.');
                console.error(error);
            }
        }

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

        document.querySelector('#student-search').addEventListener('input', function () {
            window.clearTimeout(studentSearchTimeout);
            studentSearchTimeout = window.setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
@endsection