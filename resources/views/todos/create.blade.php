@extends('layouts.app')

@section('title','Add Todo')

@section('content')
    <h3>Add New Todo</h3>

    <form action="{{ route('todos.store') }}" method="POST">
        @csrf

        <input type="text" name="title" placeholder="Todo title" value="{{ old('title') }}">
        @error('title')
            <div style="color:red">{{ $message }}</div>
        @enderror

        <br><br>
        <button type="submit">Save</button>
        <a href="{{ route('todos.index') }}">Cancel</a>
    </form>
@endsection
