<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks for a project.
     */
    public function index(Project $project): JsonResponse
    {
        $tasks = $project->tasks()
            ->with('assignee', 'comments.user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($tasks);
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request, Project $project): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'status' => 'nullable|in:todo,in_progress,review,done',
            'priority' => 'nullable|in:low,medium,high,critical',
            'due_date' => 'nullable|date',
            'story_points' => 'nullable|integer',
        ]);

        $validated['project_id'] = $project->id;
        $task = Task::create($validated);

        return response()->json($task->load('assignee'), 201);
    }

    /**
     * Display the specified task.
     */
    public function show(Project $project, Task $task): JsonResponse
    {
        return response()->json(
            $task->load('assignee', 'project', 'comments.user')
        );
    }

    /**
     * Update the specified task in storage.
     */
    public function update(Request $request, Project $project, Task $task): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'status' => 'nullable|in:todo,in_progress,review,done',
            'priority' => 'nullable|in:low,medium,high,critical',
            'due_date' => 'nullable|date',
            'story_points' => 'nullable|integer',
        ]);

        $task->update($validated);

        return response()->json($task->load('assignee'));
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Project $project, Task $task): JsonResponse
    {
        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}
