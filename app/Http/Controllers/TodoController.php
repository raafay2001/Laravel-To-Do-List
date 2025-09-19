<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('todos.index', compact('todos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'editing_id' => 'nullable|integer|exists:todos,id',
        ]);

        // If editing_id is present, update instead of create
        if ($request->filled('editing_id')) {
            $todo = Todo::findOrFail((int) $request->input('editing_id'));
            $todo->title = $validated['title'];
            $todo->save();
        } else {
            Todo::create(['title' => $validated['title']]);
        }

        return redirect()->back();
    }

    public function update(Request $request, Todo $todo)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'is_completed' => 'nullable|boolean',
        ]);

        if ($request->has('title')) {
            $todo->title = (string) $request->input('title');
        }

        $todo->is_completed = $request->boolean('is_completed', $todo->is_completed);
        $todo->save();

        return redirect()->back();
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->back();
    }
}
