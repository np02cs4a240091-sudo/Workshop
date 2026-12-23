@extends('layouts.app')
@section('title', 'Edit Course')
@section('content')
    <h1>Edit Course</h1>
    @include('partials.errors')
    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')
        @include('course.form')
        <button type="submit">Update Course</button>
    </form>
@endsection