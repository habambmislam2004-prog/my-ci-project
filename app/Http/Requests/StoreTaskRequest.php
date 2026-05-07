<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function rules()
    {
        return [
            'project_id' => 'required|exists:projects,id',
            'status_id' => 'required|exists:statuses,id',
            'title' => 'required|max:255',
            'priority' => 'required|integer|min:1|max:5',
            'due_date' => 'required|date|after:today',
            'users' => 'required|array',
            'users.*' => 'exists:users,id'
        ];
    }
}