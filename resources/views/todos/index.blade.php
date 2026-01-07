@extends('layouts.app')

@section('title','All Todos')

@section('content')
    <a href="{{ route('todos.create') }}">➕ Add New Todo</a>

    @forelse ($todos as $todo)
        <div class="todo">
            <div class="{{ $todo->is_completed ? 'completed' : '' }}">
                {{ $todo->title }}
            </div>

            <div>
                <a href="{{ route('todos.edit', $todo->id) }}">Edit</a>

                <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p>No todos yet.</p>
    @endforelse
@endsection
