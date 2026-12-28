@extends('layouts.app')
@section('title', 'Training Institute')
@section('content')
    <div class="mx-auto max-w-3xl py-8 text-center sm:py-12">
        <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">Training Institute Management System</h1>
        <p class="mt-4 text-base text-gray-600 sm:text-lg">Manage courses and students from one consistent, responsive application.</p>
        @guest
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ route('register') }}" class="rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                    Register
                </a>
                <a href="{{ route('login') }}" class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Login
                </a>
            </div>
        @endguest
    </div>
@endsection
