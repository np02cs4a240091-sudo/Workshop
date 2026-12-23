@extends('layouts.app')
@section('title', 'Create Course')
@section('content')
    <h1>Create Course</h1>
    @include('partials.errors')
    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        @include('course.form')
        <button type="submit">Create Course</button>
    </form>
@endsection