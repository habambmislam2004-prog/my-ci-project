@extends('layouts.app')

@section('content')

<h4>📋 Task Details</h4>

<div class="mt-4">
    <h5>Title: {{ $task->title }}</h5>
    <p>Status: <span class="badge-glass">{{ $task->status }}</span></p>
    <p>Project: {{ $task->project->name ?? '' }}</p>
</div>

<a href="{{ route('tasks.index') }}" class="btn-glass mt-3">Back</a>

@endsection