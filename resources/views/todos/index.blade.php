@extends('layouts.app')

@section('title', 'Todos')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Todos</h1>

    <ul class="space-y-2">
        @forelse ($todos as $todo)
            <x-todo-item :todo="$todo" />
        @empty
            <li class="text-gray-500">No todos yet.</li>
        @endforelse
    </ul>
@endsection