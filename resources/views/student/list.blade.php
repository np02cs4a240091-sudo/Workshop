@extends('layouts.app')
@section('title', 'Students')
@section('content')
    <h1>Students</h1>
    <a href="{{ route('students.create') }}">Create Student</a>
    <div>
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students...">
    </div>
    <table border="1" cellpadding="10">
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
        <tbody id="student-table-body">
            <tr><td colspan="5">Loading students...</td></tr>
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" disabled>Next</button>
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
            [student.id, student.name, student.email, student.phone].forEach((value) => {
                const cell = document.createElement('td');
                cell.textContent = value;
                row.appendChild(cell);
            });

            const actions = document.createElement('td');
            const viewLink = document.createElement('a');
            viewLink.href = `/students/${student.id}`;
            viewLink.textContent = 'View';
            actions.appendChild(viewLink);
            actions.appendChild(document.createTextNode(' '));

            const editLink = document.createElement('a');
            editLink.href = `/students/${student.id}/edit`;
            editLink.textContent = 'Edit';
            actions.appendChild(editLink);
            row.appendChild(actions);

            return row;
        }

        function renderStudents(data) {
            if (!Array.isArray(data.students) || data.students.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 5;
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