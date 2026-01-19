<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\TaskRepository;
use Exception;

class TaskService
{
    public function __construct(protected TaskRepository $repository)
    {
    }

    /**
     * Handle the business logic for updating a task.
     * * @throws Exception
     */
    public function updateTask(Task $task, array $data): Task
    {
        // BUSINESS RULE: A task cannot be completed until all its dependencies are completed.
        if (isset($data['status']) && $data['status'] === 'completed') {
            if (!$this->repository->areDependenciesMet($task)) {
                throw new Exception("Cannot complete task: One or more dependencies are not yet completed.");
            }
        }

        // If rules pass, tell the repository to save the data
        return $this->repository->update($task, $data);
    }

    /**
     * Handle the creation of a task.
     */
    public function createNewTask(array $data): Task
    {
        return $this->repository->create($data);
    }

    /**
     * Handle the deletion logic.
     * We put this here so we can add "pre-deletion" checks later.
     */
    public function deleteTask(Task $task): bool
    {
        // Example of a future business rule:
        // if ($task->status === 'completed') throw new Exception("Cannot delete completed tasks.");

        return $this->repository->delete($task);
    }
}
