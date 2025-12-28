<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTodoRequest;
use App\Http\Requests\UpdateTodoRequest;
use App\Models\Todo;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    public function index()
    {
        /**
         * @var App\Models\User $user
         */
        $user = Auth::user();
        $todos = $user->todos()->latest()->get();
        return view('todos.index', compact('todos'));
    }
    public function indexTrashed()
    {
        /**
         * @var App\Models\User $user
         */
        $user = Auth::user();
        $todos = $user->todos()->onlyTrashed()->latest()->get();
        return view('todos.bin', compact('todos'));
    }
    public function store(StoreTodoRequest $request)
    {
        /**
         * @var App\Models\User $user
         */
        $user = Auth::user();

        $user->todos()->create([
            'task'    => $request->task,
            'user_id' => $user->id,
        ]);

        return redirect()->back()
            ->with('success', "Task added successfully!");
    }
    public function update(UpdateTodoRequest $request, Todo $todo)
    {
        $this->authorize('update', $todo);
        $todo->update($request->validated());
        return redirect()->back();
    }
    public function destroy(Todo $todo)
    {
        $this->authorize('delete', $todo);
        $todo->delete();
        return redirect()->back()->with('success', "Task added to bin successfully!");
    }
    public function restore(int $id)
    {
        $todo = Todo::withTrashed()->findOrFail($id);
        $this->authorize('forceDelete', $todo);
        $todo->restore();
        return redirect()->back()->with('success', "Task restored successfully!");
    }
    public function forceDelete(int $id)
    {
        $todo = Todo::withTrashed()->findOrFail($id);
        $this->authorize('forceDelete', $todo);
        $todo->forceDelete();
        return redirect()->back()->with('success', "Task deleted permanently!");
    }
    public function deleteAll()
    {
        /**
         * @var App\Models\User $user
         */
        $user = Auth::user();
        $user->todos()->onlyTrashed()->forceDelete();
        return redirect()->back()->with('success', "Task deleted permanently!");
    }
}
