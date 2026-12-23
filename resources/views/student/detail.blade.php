@extends('layouts.app')
@section('title', 'Student Details')
@section('content')
    <h1>Student Details</h1>
    <p>ID: {{ $student->id }}</p>
    <p>Name: {{ $student->name }}</p>
    <p>Email: {{ $student->email }}</p>
    <p>Phone: {{ $student->phone }}</p>
    <p>Address: {{ $student->address }}</p>
    <p>Date of Birth: {{ $student->date_of_birth?->format('d M Y') }}</p>
    <p>Age: {{ $student->age ?? 'Not available' }}</p>
    <a href="{{ route('students.edit', $student) }}">Edit</a>
    <a href="{{ route('students.index') }}">Back</a>
@endsection