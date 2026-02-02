<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('user_id', Session::get('user_id'))
                     ->orderBy('created_at', 'desc')
                     ->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        Task::create([
            'user_id' => Session::get('user_id'),
            'title' => $request->title,
            'description' => $request->description,
            'completed' => false
        ]);

        return redirect('/tasks')->with('success', 'Task created successfully!');
    }

    public function edit($id)
    {
        $task = Task::where('id', $id)
                    ->where('user_id', Session::get('user_id'))
                    ->firstOrFail();
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::where('id', $id)
                    ->where('user_id', Session::get('user_id'))
                    ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'completed' => $request->has('completed')
        ]);

        return redirect('/tasks')->with('success', 'Task updated successfully!');
    }

    public function destroy($id)
    {
        $task = Task::where('id', $id)
                    ->where('user_id', Session::get('user_id'))
                    ->firstOrFail();
        $task->delete();

        return redirect('/tasks')->with('success', 'Task deleted successfully!');
    }
}