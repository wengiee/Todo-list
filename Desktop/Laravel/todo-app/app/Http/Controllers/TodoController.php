<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    // READ: Display all todos
    public function index()
    {
        // Get all todos from database, ordered by latest first
        $todos = Todo::orderBy('created_at', 'desc')->get();
        
        // Return the view with todos data
        return view('todos.index', compact('todos'));
    }
    // Show the form to create a new todo
    public function create()
    {
        return view('todos.create');
    }

    // Store a new todo in the database
    public function store(Request $request)
    {
        // Validate the input
        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required',
            'deadline' => 'required'
        ]);

        // Create the todo in the database
        Todo::create([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline
        ]);

        // Redirect back with success message
        return redirect()->route('todos.index')->with('success', 'Todo created successfully!');
        
    }

    // UPDATE: Show the form to edit a todo
    public function edit(Todo $todo)
    {
        // Return the edit view with the todo data
        return view('todos.edit', compact('todo'));
    }

    // UPDATE: Update the todo in the database
    public function update(Request $request, Todo $todo)
    {
        // Validate the input
        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required',
            'deadline' => 'required'
        ]);

        // Update the todo in the database
        $todo->update([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline
        ]);

        // Redirect to index page with success message
        return redirect()->route('todos.index')->with('success', 'Todo updated successfully!');
    }
    // DELETE: Remove the todo from the database
    public function destroy(Todo $todo)
    {
        // Delete the todo
        $todo->delete();
        
        // Redirect to index page with success message
        return redirect()->route('todos.index')->with('success', 'Todo deleted successfully!');
    }
}
