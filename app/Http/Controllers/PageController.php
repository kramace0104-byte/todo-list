<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class PageController extends Controller
{
    // Display all todos
    public function index()
    {
        $todos = Todo::latest()->get();

        return view('todos.index', compact('todos'));
    }

    // Store a new todo
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        Todo::create([
            'title' => $request->title,
            'completed' => false,
        ]);

        return redirect('/');
    }

    // Show the edit page
    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    // Update the todo title
    public function update(Request $request, Todo $todo)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        $todo->update([
            'title' => $request->title,
        ]);

        return redirect('/')->with('success', 'Task updated successfully.');
    }

    // Mark a todo as completed
    public function done(Todo $todo)
    {
        $todo->update([
            'completed' => true,
        ]);

        return redirect('/');
    }

    // Delete a todo
    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect('/');
    }
}