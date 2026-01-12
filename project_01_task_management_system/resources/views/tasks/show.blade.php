@extends('layouts.app')

@section('title', $task->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ $task->title }}</h4>
                <span class="badge bg-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning text-dark' : 'success') }}">
                    {{ ucfirst($task->priority) }}
                </span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted">Description</h6>
                    <p>
                        @if($task->description)
                            {{ $task->description }}
                        @else
                            <em>No description provided</em>
                        @endif
                    </p>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h6 class="text-muted">Status</h6>
                            <span class="badge bg-{{ $task->status === 'pending' ? 'warning text-dark' : ($task->status === 'in_progress' ? 'info' : 'success') }}">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h6 class="text-muted">Due Date</h6>
                            <p>
                                @if($task->due_date)
                                    {{ $task->due_date->format('F d, Y') }}
                                    @if($task->due_date->isPast() && $task->status !== 'completed')
                                        <span class="badge bg-danger ms-2">Overdue</span>
                                    @elseif($task->due_date->diffInDays(now()) <= 3 && $task->status !== 'completed')
                                        <span class="badge bg-warning text-dark ms-2">Due Soon</span>
                                    @endif
                                @else
                                    <em>No due date set</em>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h6 class="text-muted">Created At</h6>
                            <p>{{ $task->created_at->format('F d, Y \a\t g:i A') }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h6 class="text-muted">Updated At</h6>
                            <p>{{ $task->updated_at->format('F d, Y \a\t g:i A') }}</p>
                        </div>
                    </div>
                </div>
                
                @if($task->completed_at)
                <div class="mb-3">
                    <h6 class="text-muted">Completed At</h6>
                    <p>{{ $task->completed_at->format('F d, Y \a\t g:i A') }}</p>
                </div>
                @endif
            </div>
            
            <div class="card-footer d-flex justify-content-between">
                <div>
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Tasks
                    </a>
                </div>
                
                <div class="btn-group">
                    @if($task->status !== 'completed')
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('tasks.mark-complete', $task) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check-circle"></i> Mark Complete
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this task?')">
                            <i class="fas fa-trash-alt"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection