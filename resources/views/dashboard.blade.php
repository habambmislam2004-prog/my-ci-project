@extends('layouts.app')

@section('content')

<h3 class="mb-4">📊 Dashboard Overview</h3>

<div class="row mb-4">

    <div class="col-md-3">
        <div class="card-stat blue">
            <h6>Total Projects</h6>
            <h2>{{ $totalProjects }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-stat green">
            <h6>Total Tasks</h6>
            <h2>{{ $totalTasks }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-stat orange">
            <h6>Completed Tasks</h6>
            <h2>{{ $completedTasks }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-stat blue">
            <h6>Pending Tasks</h6>
            <h2>{{ $pendingTasks }}</h2>
        </div>
    </div>

</div>

<div class="glass p-4">
    <h5>📁 Latest Projects</h5>

    <table class="table table-hover mt-3">
        <thead>
            <tr>
                <th>Name</th>
                <th>Status</th>
                <th>Start</th>
                <th>End</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\Project::latest()->take(5)->get() as $project)
            <tr>
                <td>{{ $project->name }}</td>
                <td><span class="badge-glass">{{ $project->status }}</span></td>
                <td>{{ $project->start_date }}</td>
                <td>{{ $project->end_date }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection