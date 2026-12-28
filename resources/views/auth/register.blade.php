@extends('layouts.app')
@section('title', 'Register')
@section('content')
    <div class="mx-auto w-full max-w-md">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Register</h1>
            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('register.submit') }}" method="POST" class="space-y-5">
                @csrf
                <x-form-input label="Name" name="name" :value="old('name')" autocomplete="name" required />
                <x-form-input label="Email" name="email" type="email" :value="old('email')" autocomplete="email" required />
                <x-form-input label="Password" name="password" type="password" autocomplete="new-password" required />
                <x-form-input label="Confirm Password" name="password_confirmation" type="password" autocomplete="new-password" required />
                <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Register
                </button>
            </form>
            <p class="mt-6 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700">Login</a>
            </p>
        </div>
    </div>
@endsection
