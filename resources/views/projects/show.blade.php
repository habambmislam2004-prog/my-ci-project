@extends('layouts.app')

@section('content')

<h4>📂 Project Details</h4>

<div class="mt-4">
    <h5>Name: {{ $project->name }}</h5>
    <p>Status: <span class="badge-glass">{{ $project->status }}</span></p>
    <p>Start Date: {{ $project->start_date }}</p>
    <p>End Date: {{ $project->end_date }}</p>
</div>

<a href="{{ route('projects.index') }}" class="btn-glass mt-3">Back</a>

@endsection