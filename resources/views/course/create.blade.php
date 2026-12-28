@extends('layouts.app')
@section('title', 'Create Course')
@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Create Course</h1>
        @include('partials.errors')
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <form action="{{ route('courses.store') }}" method="POST" class="space-y-6">
                @csrf
                @include('course.form')
                <div class="flex flex-col gap-3 sm:flex-row">
                    <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        Create Course
                    </button>
                    <a href="{{ route('courses.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection