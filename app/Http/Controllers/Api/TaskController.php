<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $status = $request->query('status');

        if ($status !== null && ! in_array($status, ['pending', 'completed'], true)) {
            return $this->error('VALIDATION_ERROR', 'Status must be pending or completed', 400);
        }

        $query = Task::query()->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        $tasks = $query->get()->map(fn (Task $task) => $task->toApiArray())->values();

        return response()->json(['data' => $tasks], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
        ], [
            'title.required' => 'Title is required',
            'priority.required' => 'Priority is required',
            'priority.in' => 'Priority must be low, medium, or high',
        ]);

        if ($validator->fails()) {
            return $this->error('VALIDATION_ERROR', $validator->errors()->first(), 400);
        }

        $task = Task::create([
            'id' => Task::generateId(),
            'title' => $validator->validated()['title'],
            'priority' => $validator->validated()['priority'],
            'status' => 'pending',
        ]);

        return response()->json(['data' => $task->toApiArray()], 201);
    }

    public function show(string $id): JsonResponse
    {
        $task = Task::find($id);

        if (! $task) {
            return $this->error('NOT_FOUND', 'Task not found', 404);
        }

        return response()->json(['data' => $task->toApiArray()], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $task = Task::find($id);

        if (! $task) {
            return $this->error('NOT_FOUND', 'Task not found', 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:pending,completed',
        ], [
            'title.required' => 'Title is required',
            'priority.required' => 'Priority is required',
            'priority.in' => 'Priority must be low, medium, or high',
            'status.required' => 'Status is required',
            'status.in' => 'Status must be pending or completed',
        ]);

        if ($validator->fails()) {
            return $this->error('VALIDATION_ERROR', $validator->errors()->first(), 400);
        }

        $task->update($validator->validated());

        return response()->json(['data' => $task->fresh()->toApiArray()], 200);
    }

    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $task = Task::find($id);

        if (! $task) {
            return $this->error('NOT_FOUND', 'Task not found', 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,completed',
        ], [
            'status.required' => 'Status is required',
            'status.in' => 'Status must be pending or completed',
        ]);

        if ($validator->fails()) {
            return $this->error('VALIDATION_ERROR', $validator->errors()->first(), 400);
        }

        $task->update(['status' => $validator->validated()['status']]);

        return response()->json(['data' => $task->fresh()->toApiArray()], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $task = Task::find($id);

        if (! $task) {
            return $this->error('NOT_FOUND', 'Task not found', 404);
        }

        $task->delete();

        return response()->json([
            'data' => [
                'message' => 'Task deleted successfully',
            ],
        ], 200);
    }

    private function error(string $code, string $message, int $status): JsonResponse
    {
        return response()->json([
            'error' => [
                'code' => $code,
                'message' => $message,
            ],
        ], $status);
    }
}
