@extends('layouts.app')
@section('title', 'Courses')
@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage the institute's courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Add Course
        </a>
    </div>
    <div class="mb-6">
        <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
        >
    </div>
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Active</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:text-blue-700">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="ml-3 font-medium text-blue-600 hover:text-blue-700">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ml-3 cursor-pointer font-medium text-red-600 hover:text-red-700">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No courses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const courseSearchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchUrl = @json(route('courses.search'));
        const courseCsrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        let courseSearchTimeout;
        let courseController = null;

        function createCourseRow(course) {
            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50';
            const values = [
                course.name,
                `${course.duration} weeks`,
                `Rs. ${Number(course.fee).toFixed(2)}`,
                course.difficulty,
                course.is_active ? 'Yes' : 'No',
            ];

            values.forEach((value) => {
                const cell = document.createElement('td');
                cell.className = 'whitespace-nowrap px-4 py-3 text-gray-700';
                cell.textContent = value;
                row.appendChild(cell);
            });

            const actions = document.createElement('td');
            actions.className = 'whitespace-nowrap px-4 py-3';
            const viewLink = document.createElement('a');
            viewLink.href = `/courses/${course.id}`;
            viewLink.textContent = 'View';
            viewLink.className = 'font-medium text-blue-600 hover:text-blue-700';
            actions.appendChild(viewLink);
            actions.appendChild(document.createTextNode(' '));

            const editLink = document.createElement('a');
            editLink.href = `/courses/${course.id}/edit`;
            editLink.textContent = 'Edit';
            editLink.className = 'ml-3 font-medium text-blue-600 hover:text-blue-700';
            actions.appendChild(editLink);
            actions.appendChild(document.createTextNode(' '));

            const form = document.createElement('form');
            form.action = `/courses/${course.id}`;
            form.method = 'POST';
            form.className = 'inline';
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
            deleteButton.className = 'ml-3 cursor-pointer font-medium text-red-600 hover:text-red-700';
            form.appendChild(deleteButton);
            actions.appendChild(form);
            row.appendChild(actions);

            return row;
        }

        function showCourseMessage(message) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 6;
            cell.className = 'px-4 py-8 text-center text-gray-500';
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