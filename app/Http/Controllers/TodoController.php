<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    // Show all todos
    public function index()
    {
        $todos = Todo::latest()->get();
        return view('todos.index', compact('todos'));
    }

    // Store new todo
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:2'
        ]);

        Todo::create([
            'title' => $request->title,
            'user_id' => auth()->id(), // assign to logged in user
        ]);

        return back();
    }

    // Mark as completed
    public function complete($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->completed = true;
        $todo->save();

        return redirect()->back();
    }

    // Delete todo
    public function destroy($id)
    {
        Todo::destroy($id);
        return redirect()->back();
    }
}
