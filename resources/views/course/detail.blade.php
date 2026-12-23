@extends('layouts.app')
@section('title', 'Course Details')
@section('content')
    <h1>{{ $course->name }}</h1>
    <p>Description: {{ $course->description }}</p>
    <p>Duration: {{ $course->duration }} weeks</p>
    <p>Fee: {{ number_format($course->fee, 2) }}</p>
    <p>Difficulty: {{ $course->difficulty }}</p>
    <p>Active: {{ $course->is_active ? 'Yes' : 'No' }}</p>
    <a href="{{ route('courses.edit', $course) }}">Edit</a>
    <a href="{{ route('courses.index') }}">Back</a>
@endsection