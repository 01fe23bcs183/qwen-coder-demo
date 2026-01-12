@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>My Tasks</h1>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create New Task
            </a>
        </div>

        <!-- Task Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <h5>Filter Tasks</h5>
                <div class="btn-group" role="group">
                    <a href="{{ route('tasks.index') }}" class="btn {{ request()->routeIs('tasks.index') && !request()->segment(2) ? 'btn-primary' : 'btn-outline-secondary' }}">All</a>
                    <a href="{{ route('tasks.filter', 'pending') }}" class="btn {{ request()->segment(2) == 'filter' && request()->segment(3) == 'pending' ? 'btn-warning text-white' : 'btn-outline-secondary' }}">Pending</a>
                    <a href="{{ route('tasks.filter', 'in_progress') }}" class="btn {{ request()->segment(2) == 'filter' && request()->segment(3) == 'in_progress' ? 'btn-info text-white' : 'btn-outline-secondary' }}">In Progress</a>
                    <a href="{{ route('tasks.filter', 'completed') }}" class="btn {{ request()->segment(2) == 'filter' && request()->segment(3) == 'completed' ? 'btn-success' : 'btn-outline-secondary' }}">Completed</a>
                </div>
            </div>
        </div>

        <!-- Tasks List -->
        <div class="row">
            @forelse($tasks as $task)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 task-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title">{{ $task->title }}</h5>
                                <span class="badge bg-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning text-dark' : 'success') }}">
                                    {{ ucfirst($task->priority) }}
                                </span>
                            </div>
                            
                            <p class="card-text text-muted">
                                @if($task->description)
                                    {{ Str::limit($task->description, 100) }}
                                @else
                                    No description provided
                                @endif
                            </p>
                            
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt"></i> 
                                    Due: {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}
                                </small>
                            </div>
                            
                            <div class="mb-3">
                                <span class="badge bg-{{ $task->status === 'pending' ? 'warning text-dark' : ($task->status === 'in_progress' ? 'info' : 'success') }}">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-primary">
                                    View Details
                                </a>
                                
                                @if($task->status !== 'completed')
                                    <div class="btn-group">
                                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-secondary">
                                            Edit
                                        </a>
                                        <form action="{{ route('tasks.mark-complete', $task) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                Mark Complete
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                        <h4>No tasks found</h4>
                        <p class="text-muted">You don't have any tasks yet. Create your first task!</p>
                        <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create Task</a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $tasks->links() }}
        </div>
    </div>
</div>
@endsection