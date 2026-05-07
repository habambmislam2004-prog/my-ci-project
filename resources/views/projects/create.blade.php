@extends('layouts.app')

@section('content')

<h4 class="mb-3">➕ Create New Project</h4>

<form action="{{ route('projects.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Project Name</label>
        <input type="text" name="name" class="form-control bg-dark text-white border-0" placeholder="alissar" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control bg-dark text-white border-0">
            <option value="active">Active</option>
            <option value="completed">Completed</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Start Date</label>
        <input type="date" name="start_date" class="form-control bg-dark text-white border-0">
    </div>

    <div class="mb-3">
        <label class="form-label">End Date</label>
        <input type="date" name="end_date" class="form-control bg-dark text-white border-0">
    </div>

    <button class="btn-glass">Save Project</button>

</form>

@endsection