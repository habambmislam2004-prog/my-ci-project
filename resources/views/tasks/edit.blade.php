@extends('layouts.app')

@section('content')

<h4 class="mb-3">✏️ Edit Task</h4>

<form action="{{ route('tasks.update',$task) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Task Title</label>
        <input type="text" name="title" value="{{ $task->title }}" class="form-control bg-dark text-white border-0">
    </div>
<div class="mb-3">
    <label class="form-label">status</label>
    <select name="status_id" class="form-control bg-dark text-white border-0">
    <option value="1" {{ $task->status_id == 1 ? 'selected' : '' }}>Pending</option>
    <option value="2" {{ $task->status_id == 2 ? 'selected' : '' }}>Done</option>
 </select>
    <div class="mb-3">
    <label class="form-label">Priority</label>
    <select name="priority" class="form-control bg-dark text-white border-0">
        <option value="1" {{ $task->priority == 1 ? 'selected' : '' }}>Low</option>
        <option value="2" {{ $task->priority == 2 ? 'selected' : '' }}>Medium</option>
        <option value="3" {{ $task->priority == 3 ? 'selected' : '' }}>High</option>
    </select>
</div>
<div class="mb-3">
        <label class="form-label"> Date</label>
        <input type="date" name="due_date" value="{{ $task->due_date }}" class="form-control bg-dark text-white border-0">
    </div>
    <div class="mb-3">
        <label class="form-label">Project</label>
        <select name="project_id" class="form-control bg-dark text-white border-0">
            @foreach($projects as $project)
                <option value="{{ $project->id }}" {{ $task->project_id==$project->id?'selected':'' }}>
                    {{ $project->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn-glass">Update Task</button>

</form>

@endsection