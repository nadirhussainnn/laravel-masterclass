@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <h1 class="mb-2 text-2xl font-bold">Welcome</h1>
    <p class="mb-4 text-gray-600">A small todo app to learn Laravel step by step.</p>

    <a href="{{ route('todos.index') }}" class="underline">My todos</a>
@endsection
