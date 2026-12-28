@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Edit Student</h1>
        @include('partials.errors')
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <div class="space-y-5">
                    <x-form-input label="Name" name="name" :value="old('name', $student->name)" required />
                    <x-form-input label="Email" name="email" type="email" :value="old('email', $student->email)" required />
                    <x-form-input label="Phone" name="phone" :value="old('phone', $student->phone)" required />
                    <x-form-textarea label="Address" name="address" :value="old('address', $student->address)" rows="4" />
                    <x-form-input label="Date of Birth" name="date_of_birth" type="date" :value="old('date_of_birth', $student->date_of_birth?->format('Y-m-d'))" />
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        Update Student
                    </button>
                    <a href="{{ route('students.show', $student) }}" class="rounded-md border border-gray-300 px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection