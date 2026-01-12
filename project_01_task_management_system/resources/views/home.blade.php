@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="jumbotron bg-primary text-white rounded">
            <h1 class="display-4">Welcome, {{ Auth::user()->name }}!</h1>
            <p class="lead">Manage your tasks efficiently with our task management system.</p>
            <hr class="my-4">
            <p>You have {{ Auth::user()->tasks()->count() }} tasks in total.</p>
            <a class="btn btn-light btn-lg" href="{{ route('tasks.index') }}" role="button">View My Tasks</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Total Tasks</h5>
                <h2 class="text-primary">{{ Auth::user()->tasks()->count() }}</h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Pending Tasks</h5>
                <h2 class="text-warning">{{ Auth::user()->tasks()->where('status', 'pending')->count() }}</h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Completed Tasks</h5>
                <h2 class="text-success">{{ Auth::user()->tasks()->where('status', 'completed')->count() }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Your Recent Tasks</h5>
            </div>
            <div class="card-body">
                @if(Auth::user()->tasks()->exists())
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Due Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(Auth::user()->tasks()->latest()->take(5)->get() as $task)
                                    <tr>
                                        <td>{{ Str::limit($task->title, 30) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $task->status === 'pending' ? 'warning text-dark' : ($task->status === 'in_progress' ? 'info' : 'success') }}">
                                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning text-dark' : 'success') }}">
                                                {{ ucfirst($task->priority) }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $task->due_date ? $task->due_date->format('M d, Y') : 'N/A' }}
                                        </td>
                                        <td>
                                            <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-primary">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">You haven't created any tasks yet. <a href="{{ route('tasks.create') }}">Create your first task</a>.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection