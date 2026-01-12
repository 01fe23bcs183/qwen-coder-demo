<?php

namespace App\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController
{
    public function index()
    {
        $tasks = Task::with(['assignee', 'project'])
                     ->where('assigned_to', Auth::id())
                     ->orWhere('created_by', Auth::id())
                     ->orderBy('due_date', 'asc')
                     ->paginate(15);

        return view('tasks.index', compact('tasks'));
    }

    public function show($id)
    {
        $task = Task::with(['assignee', 'creator', 'project', 'attachments', 'comments.user'])->findOrFail($id);

        // Check if user can view this task (assignee, creator, or project member)
        if ($task->assigned_to != Auth::id() && 
            $task->created_by != Auth::id() && 
            !$task->project->members->contains(Auth::id())) {
            abort(403);
        }

        return view('tasks.show', compact('task'));
    }

    public function create()
    {
        $projects = Auth::user()->projects;
        $users = \App\Models\User::all();

        return view('tasks.create', compact('projects', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'project_id' => 'required|exists:projects,id',
            'due_date' => 'required|date',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:todo,in-progress,review,completed'
        ]);

        $validated['created_by'] = Auth::id();

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    public function edit($id)
    {
        $task = Task::findOrFail($id);
        $projects = Auth::user()->projects;
        $users = \App\Models\User::all();

        // Only allow creator or assignee to edit
        if ($task->created_by != Auth::id() && $task->assigned_to != Auth::id()) {
            abort(403);
        }

        return view('tasks.edit', compact('task', 'projects', 'users'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        // Only allow creator or assignee to update
        if ($task->created_by != Auth::id() && $task->assigned_to != Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'project_id' => 'required|exists:projects,id',
            'due_date' => 'required|date',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:todo,in-progress,review,completed'
        ]);

        $task->update($validated);

        return redirect()->route('tasks.show', $task->id)->with('success', 'Task updated successfully!');
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        // Only allow creator to delete
        if ($task->created_by != Auth::id()) {
            abort(403);
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }
}