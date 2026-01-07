@extends('layouts.app')

@section('title','Edit Todo')

@section('content')
    <h3>Edit Todo</h3>

    <form action="{{ route('todos.update', $todo->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ old('title', $todo->title) }}">

        @error('title')
            <div style="color:red">{{ $message }}</div>
        @enderror

        <br><br>

        <label>
            <input type="checkbox" name="is_completed" {{ $todo->is_completed ? 'checked' : '' }}>
            Completed
        </label>

        <br><br>
        <button type="submit">Update</button>
        <a href="{{ route('todos.index') }}">Cancel</a>
    </form>
@endsection
