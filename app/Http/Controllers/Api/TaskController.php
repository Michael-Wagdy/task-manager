<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Repositories\TaskRepository;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    public function __construct(
        protected TaskRepository $repository,
        protected TaskService $taskService
    ) {
    }

    /**
     * List all tasks with filters.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->only(['status', 'due_from', 'due_to', 'assigned_to']);

        // RBAC: Users only see their own tasks
        $userId = ($request->user()->role === 'user') ? $request->user()->id : null;

        $tasks = $this->repository->getAll($filters, $userId);

        return TaskResource::collection($tasks);
    }

    /**
     * Store a new task.
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = $this->taskService->createNewTask($request->validated());

        return response()->json([
            'message' => 'Task created successfully',
            'data' => new TaskResource($task->load('dependencies'))
        ], 201);
    }

    /**
     * Update the task status or details.
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        try {
            // HERE IS WHERE THE SERVICE METHOD IS USED
            $updatedTask = $this->taskService->updateTask($task, $request->validated());

            return response()->json([
                'message' => 'Task updated successfully',
                'data' => new TaskResource($updatedTask)
            ]);
        } catch (\Exception $e) {
            // Catch the "Dependencies not met" exception from the Service
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * View a single task.
     */
    public function show(Task $task): JsonResponse
    {
        // RBAC: Ensure user can only see their own task
        if (auth()->user()->role === 'user' && $task->assigned_to !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json(new TaskResource($task->load(['dependencies', 'assignee'])));
    }

    public function destroy(Task $task): JsonResponse
    {
        // RBAC: Only managers can delete tasks
        if (auth()->user()->role !== 'manager') {
            return response()->json([
                'message' => 'Unauthorized. Only managers can delete tasks.'
            ], 403);
        }

        $this->repository->delete($task);

        return response()->json([
            'message' => 'Task deleted successfully'
        ], 200);
    }
}
