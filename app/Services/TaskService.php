<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;

class TaskService
{
    public function assignUsers(Task $task, ?array $userIds)
    {
        if (empty($userIds)) {
            $task->users()->sync([]);
            return;
        }

        foreach ($userIds as $id) {
            $user = User::find($id);

            if (!$user) {
                continue;
            }

            if ($user->tasks()->count() >= 5) {
                throw new \Exception("User {$user->name} already has 5 tasks");
            }
        }

        $task->users()->sync($userIds);
    }
}