@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1>Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name }}.</p>
    <p>Your account role is: {{ auth()->user()->role }}.</p>
    <p>Use the navigation above to manage courses and students.</p>
@endsection
