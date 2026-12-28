@extends('layouts.app')
@section('title', 'Courses')
@section('content')
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}">Create Course</a>
    <div>
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name...">
    </div>
    <table border="1" cellpadding="10">
        <tr><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Active</th><th>Actions</th></tr>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const courseSearchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchUrl = @json(route('courses.search'));
        const courseCsrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        let courseSearchTimeout;
        let courseController = null;

        function createCourseRow(course) {
            const row = document.createElement('tr');
            const values = [
                course.name,
                `${course.duration} weeks`,
                `Rs. ${Number(course.fee).toFixed(2)}`,
                course.difficulty,
                course.is_active ? 'Yes' : 'No',
            ];

            values.forEach((value) => {
                const cell = document.createElement('td');
                cell.textContent = value;
                row.appendChild(cell);
            });

            const actions = document.createElement('td');
            const viewLink = document.createElement('a');
            viewLink.href = `/courses/${course.id}`;
            viewLink.textContent = 'View';
            actions.appendChild(viewLink);
            actions.appendChild(document.createTextNode(' '));

            const editLink = document.createElement('a');
            editLink.href = `/courses/${course.id}/edit`;
            editLink.textContent = 'Edit';
            actions.appendChild(editLink);
            actions.appendChild(document.createTextNode(' '));

            const form = document.createElement('form');
            form.action = `/courses/${course.id}`;
            form.method = 'POST';
            form.style.display = 'inline';
            form.addEventListener('submit', (event) => {
                if (!window.confirm('Are you sure you want to delete this record?')) {
                    event.preventDefault();
                }
            });

            const token = document.createElement('input');
            token.type = 'hidden';
            token.name = '_token';
            token.value = courseCsrfToken ?? '';
            form.appendChild(token);

            const method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';
            form.appendChild(method);

            const deleteButton = document.createElement('button');
            deleteButton.type = 'submit';
            deleteButton.textContent = 'Delete';
            form.appendChild(deleteButton);
            actions.appendChild(form);
            row.appendChild(actions);

            return row;
        }

        function showCourseMessage(message) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 6;
            cell.textContent = message;
            row.appendChild(cell);
            courseResults.replaceChildren(row);
        }

        async function searchCourses(search) {
            courseController?.abort();
            courseController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`${courseSearchUrl}?${params}`, {
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Search failed with status ${response.status}`);
                }

                const courses = await response.json();
                if (!Array.isArray(courses)) {
                    throw new Error('The search response was invalid.');
                }

                if (courses.length === 0) {
                    showCourseMessage('No courses found.');
                    return;
                }

                courseResults.replaceChildren(...courses.map(createCourseRow));
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                showCourseMessage('Unable to load courses. Please try again.');
                console.error(error);
            }
        }

        courseSearchInput.addEventListener('input', function () {
            window.clearTimeout(courseSearchTimeout);
            courseSearchTimeout = window.setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });
    </script>
@endsection