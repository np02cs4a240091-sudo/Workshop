@extends('layouts.app')
@section('title', 'Training Institute')
@section('content')
    <h1>Training Institute</h1>
    <p>Welcome to the Workshop 4 authentication and authorization application.</p>
    @guest
        <p><a href="{{ route('register') }}">Register</a> or <a href="{{ route('login') }}">Login</a> to continue.</p>
    @endguest
@endsection
