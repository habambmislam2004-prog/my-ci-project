<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function myTasks(Request $request)
    {
        return $request->user()->tasks()->with('status')->get();
    }

    public function updateStatus(Request $request, Task
    
    $task)
    {
        $task->update(['status_id' => $request->status_id]);
        return response()->json(['message' => 'status updated']);
    }
}