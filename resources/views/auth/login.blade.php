@extends('layouts.app')
@section('title', 'Login')
@section('content')
    <h1>Login</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf
        <p>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </p>
        <p>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </p>
        <button type="submit">Login</button>
    </form>
@endsection
