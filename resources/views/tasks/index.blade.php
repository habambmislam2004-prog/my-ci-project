@extends('layouts.app')

@section('content')

<h4 class="mb-3">📋 Tasks List</h4>

<a href="{{ route('tasks.create') }}" class="btn-glass mb-3">➕ New Task</a>

<table class="table table-hover">
<thead>
<tr>
    <th>Task</th>
    <th>Status</th>
    <th>Priority</th>
    <th>Project</th>
    <th>Actions</th>

</tr>
</thead>
<tbody>
@foreach($tasks as $task)
<tr>
    <td>{{ $task->title }}</td>

<td>
    <span class="badge-glass">{{ $task->status }}</span>
</td>

<td>
    @if($task->priority == 1)
        <span class="badge bg-success">Low</span>
    @elseif($task->priority == 2)
        <span class="badge bg-warning text-dark">Medium</span>
    @elseif($task->priority == 3)
        <span class="badge bg-danger">High</span>
    @else
        <span class="badge bg-secondary">-</span>
    @endif
</td>
<td>{{ $task->due_date }}</td>

<td>{{ $task->project->name ?? '' }}</td>
    <td>
        <a href="{{ route('tasks.edit',$task) }}" class="btn-glass">Edit</a>
        <form action="{{ route('tasks.destroy',$task) }}" method="POST" style="display:inline">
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