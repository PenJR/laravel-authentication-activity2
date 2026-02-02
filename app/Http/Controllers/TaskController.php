<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::withTrashed()
    ->where('user_id', Session::get('user_id'))
    ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);

        Task::create([
            'user_id' => Session::get('user_id'),
            'title' => $request->title
        ]);

        return back();
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $task->update([
            'title' => $request->title
        ]);

        return redirect('/tasks');
    }

    public function destroy(Task $task)
{
    $task->delete(); // Soft delete the task
    return back()->with('success', 'Task deleted');
    
}
    public function restore($taskId)
{
    $task = Task::withTrashed()->find($taskId);
    if ($task) {
        $task->restore();
        return back()->with('success', 'Task restored successfully');
    }

    return back()->with('error', 'Task not found');
}


}
