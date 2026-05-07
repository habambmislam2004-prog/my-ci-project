<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Status;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }
    public function nPlusOne()
{
    $tasks = Task::all(); // ❌ خطأ

    foreach ($tasks as $task) {
        echo $task->project->name . "<br>";
    }
}
   public function nPlusOneFixed()
{
    $tasks = Task::with('project')->get(); // ✅ صحيح

    foreach ($tasks as $task) {
        echo $task->project->name . "<br>";
    }
}
    public function index()
    {
        $tasks = Task::with(['project','status','users'])->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create', [
            'projects' => Project::all(),
            'statuses' => Status::all(),
            'users' => User::all(),
        ]);
    }

    public function store(Request $request)
    {
       //dd($request->all());
        $task = Task::create([
            'title' => $request->title,
            'status_id' => $request->status_id,
            'priority' => $request->priority, 
            'project_id' => $request->project_id,
            'due_date'=>$request->due_date
        ]);
        $userIds=$request->input('user_ids',[]);
        $this->taskService->assignUsers($task, $userIds);
        return redirect()->route('tasks.index');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', [
            'task' => $task,
            'projects' => Project::all(),
            'statuses' => Status::all(),
            'users' => User::all(),
        ]);
    }

    public function update(Request $request, Task $task)
    {
        $task->update($request->all());
        $this->taskService->assignUsers($task, $request->users);
        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back();
    }
}