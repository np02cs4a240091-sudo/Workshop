@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
    <h1>Edit Student</h1>
    @include('partials.errors')
    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        <p>Name <input type="text" name="name" value="{{ old('name', $student->name) }}"></p>
        <p>Email <input type="email" name="email" value="{{ old('email', $student->email) }}"></p>
        <p>Phone <input type="text" name="phone" value="{{ old('phone', $student->phone) }}"></p>
        <p>Address <textarea name="address">{{ old('address', $student->address) }}</textarea></p>
        <p>Date of Birth <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"></p>
        <button type="submit">Update Student</button>
    </form>
    <a href="{{ route('students.index') }}">Back to Students</a>
@endsection