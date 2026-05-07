@extends('layouts.app')

@section('content')

<h4 class="mb-3">✏️ Edit Project</h4>

<form action="{{ route('projects.update',$project) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Project Name</label>
        <input type="text" name="name" value="{{ $project->name }}" class="form-control bg-dark text-white border-0">
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control bg-dark text-white border-0">
            <option {{ $project->status=='active'?'selected':'' }} value="active">Active</option>
            <option {{ $project->status=='completed'?'selected':'' }} value="completed">Completed</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Start Date</label>
        <input type="date" name="start_date" value="{{ $project->start_date }}" class="form-control bg-dark text-white border-0">
    </div>

    <div class="mb-3">
        <label class="form-label">End Date</label>
        <input type="date" name="end_date" value="{{ $project->end_date }}" class="form-control bg-dark text-white border-0">
    </div>

    <button class="btn-glass">Update</button>

</form>

@endsection