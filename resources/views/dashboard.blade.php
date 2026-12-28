@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="mx-auto w-full max-w-4xl">
        <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Dashboard</h1>
        <p class="mt-2 text-gray-600">Welcome, {{ auth()->user()->name }}.</p>
        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
            <a href="{{ route('courses.index') }}" class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm hover:border-blue-300 hover:bg-blue-50">
                <h2 class="text-lg font-semibold text-gray-900">Courses</h2>
                <p class="mt-2 text-sm text-gray-600">Browse, create, edit, and manage courses.</p>
            </a>
            <a href="{{ route('students.index') }}" class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm hover:border-blue-300 hover:bg-blue-50">
                <h2 class="text-lg font-semibold text-gray-900">Students</h2>
                <p class="mt-2 text-sm text-gray-600">Search and manage student records.</p>
            </a>
        </div>
        <p class="mt-5 text-sm text-gray-500">Account role: {{ auth()->user()->role }}</p>
    </div>
@endsection
