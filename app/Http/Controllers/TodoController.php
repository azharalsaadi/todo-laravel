<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('todos.index', compact('todos'));
    }

    public function create()
    {
        return view('todos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255'
        ]);

        Todo::create([
            'title' => $request->title,
            'is_completed' => false
        ]);

        return redirect()->route('todos.index')->with('success', 'Todo created!');
    }

    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, Todo $todo)
    {
        $request->validate([
            'title' => 'required|max:255'
        ]);

        $todo->update([
            'title' => $request->title,
            'is_completed' => $request->has('is_completed')
        ]);

        return redirect()->route('todos.index')->with('success', 'Todo updated!');
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->route('todos.index')->with('success', 'Todo deleted!');
    }
}
