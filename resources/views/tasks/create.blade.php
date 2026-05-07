@extends('layouts.app')

@section('content')

<h4 class="mb-3">➕ Create New Task</h4>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Task Title</label>
        <input type="text" name="title" class="form-control bg-dark text-white border-0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status_id" class="form-control bg-dark text-white border-0">
            <option value="1">Pending</option>
            <option value="2">Done</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Project</label>
        <select name="project_id" class="form-control bg-dark text-white border-0">
            @foreach($projects as $project)
                <option value="{{ $project->id }}">{{ $project->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
    <label class="form-label">Priority</label>
    <select name="priority" class="form-control bg-dark text-white border-0">
        <option value="1">Low</option>
        <option value="2">Medium</option>
        <option value="3">High</option>
    </select>
</div>
 <div class="mb-3">
        <label class="form-label"> Date</label>
        <input type="date" name="due_date" class="form-control bg-dark text-white border-0">
    </div>
    <button class="btn-glass">Save Task</button>

</form>

@endsection