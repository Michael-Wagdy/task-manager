<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        $task = $this->route('task');

        if ($this->user()->role === 'manager') {
            return true;
        }

        // Regular users can only update tasks assigned to them
        return $this->user()->role === 'user' && $task->assigned_to === $this->user()->id;
    }

    public function rules(): array
    {
        $user = $this->user();

        if ($user->role === 'manager') {
            return [
                'title'       => 'sometimes|string|max:255',
                'description' => 'nullable|string',
                'assigned_to' => 'sometimes|exists:users,id',
                'due_date'    => 'sometimes|date',
                'status'      => 'sometimes|in:pending,completed,canceled',
            ];
        }

        // Users can ONLY update status
        return [
            'status' => 'required|in:pending,completed,canceled',
        ];
    }
}
