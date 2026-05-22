<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request)
{
    $sort = $request->sort ?? 'desc';

    return Todo::where('title', 'like', "%{$request->search}%")
        ->orderBy('created_at', $sort)
        ->paginate(5);
}

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        return Todo::create([
            'title' => $request->title
        ]);
    }

    public function update(Request $request, Todo $todo)
    {
        $todo->update([
            'title' => $request->title ?? $todo->title,
            'completed' => $request->completed ?? $todo->completed
        ]);

        return $todo;
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();
        return response()->noContent();
    }
}
