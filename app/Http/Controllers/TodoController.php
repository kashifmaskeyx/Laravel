<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request)
    {

        $filter = $request->query('filter', 'all');


        $todos = Todo::query()

        ->when($filter === 'active', fn ($query) => $query->where('is_done', false))

        ->when($filter === 'done' ,  fn ($query) => $query->where('is_done', true))

        ->latest()
        ->get();


        $total = Todo::count();

        $doneCount = Todo::where('is_done', true)->count();

        $remaining = $total - $doneCount;


        return view('todos.index', [
            'filter' => $filter,
            'total' => $total,
            'doneCount' => $doneCount,
            'todos' => $todos,
            'remaining' => $remaining,
            ]);
    }

    public function store(Request $request)
    {
        Todo::create($this->validated($request));

        return redirect()
            ->route('todos.index')
            ->with('success', 'Todo added!');
    }

    public function edit(Todo $todo)
    {
        return view('todos.edit', ['todo' => $todo]);
    }

    public function update(Request $request, Todo $todo)
    {
        $todo->update($this->validated($request));

        return redirect()
            ->route('todos.index')
            ->with('success', 'Todo updated!');
    }

    public function toggle(Todo $todo)
    {
        $todo->is_done = ! $todo->is_done;
        $todo->save();

        return back();
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()
            ->route('todos.index')
            ->with('success', 'Todo deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);
    }

    public function clearCompleted()
    {
        Todo::where('is_done', true)->delete();

        return redirect()
            ->route('todos.index')
            ->with('success', 'Completed todos cleared.');
    }
}
