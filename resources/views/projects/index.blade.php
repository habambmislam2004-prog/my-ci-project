@extends('layouts.app')

@section('content')

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card-stat blue">
            <h5>Total Projects</h5>
            <h2>{{ $projects->count() }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-stat green">
            <h5>Active Projects</h5>
            <h2>{{ $projects->where('status','active')->count() }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-stat orange">
            <h5>Completed</h5>
            <h2>{{ $projects->where('status','completed')->count() }}</h2>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>All Projects</h4>
    <a href="{{ route('projects.create') }}" class="btn-glass">
        <i class="bi bi-plus-circle"></i> New Project
    </a>
</div>

<table class="table table-hover">
    <thead>
        <tr>
            <th>Name</th>
            <th>Status</th>
            <th>Start</th>
            <th>End</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($projects as $project)
        <tr>
            <td>{{ $project->name }}</td>
            <td>
                <span class="badge-glass">{{ $project->status }}</span>
            </td>
            <td>{{ $project->start_date }}</td>
            <td>{{ $project->end_date }}</td>
            <td>
                <a href="{{ route('projects.edit',$project) }}" class="btn-glass">Edit</a>
                <form action="{{ route('projects.destroy',$project) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn-glass">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection