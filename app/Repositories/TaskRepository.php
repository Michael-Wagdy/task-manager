<?php

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

class TaskRepository
{
    /**
     * Retrieve tasks with eager loaded dependencies and specific filters.
     * * @param array $filters
     * @param int|null $userId
     * @return Collection
     */
    public function getAll(array $filters, ?int $userId = null): Collection
    {
        $query = Task::with(['dependencies', 'assignee']);

        // RBAC: If a userId is provided (regular user), restrict to their tasks
        if ($userId) {
            $query->where('assigned_to', $userId);
        }

        // Filtering by Status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filtering by Assigned User (Manager view)
        if (isset($filters['assigned_to']) && !$userId) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        // Filtering by Due Date Range
        if (!empty($filters['due_from'])) {
            $query->whereDate('due_date', '>=', $filters['due_from']);
        }

        if (!empty($filters['due_to'])) {
            $query->whereDate('due_date', '<=', $filters['due_to']);
        }

        return $query->latest()->get();
    }

    /**
     * Find a single task by ID with its dependencies.
     */
    public function findById(int $id): Task
    {
        return Task::with(['dependencies', 'assignee'])->findOrFail($id);
    }

    /**
     * Create a new task and attach dependencies if provided.
     */
    public function create(array $data): Task
    {
        $task = Task::create([
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'assigned_to' => $data['assigned_to'],
            'due_date'    => $data['due_date'],
            'status'      => $data['status'] ?? 'pending',
        ]);

        if (!empty($data['dependencies'])) {
            $task->dependencies()->attach($data['dependencies']);
        }

        return $task;
    }

    /**
     * Update an existing task.
     */
    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    /**
     * Business Logic: Check if all prerequisites for this task are 'completed'.
     */
    public function areDependenciesMet(Task $task): bool
    {
        // returns true if there are zero dependencies that are not completed
        return !$task->dependencies()
            ->where('status', '!=', 'completed')
            ->exists();
    }

    /**
     * Delete a task from the database.
     */
    public function delete(Task $task): bool
    {
        return $task->delete();
    }
}
