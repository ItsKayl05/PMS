<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use App\Models\Comment;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class CommentController extends Controller
{
    /**
     * Display a listing of comments for a task.
     */
    public function index(Project $project, Task $task): JsonResponse
    {
        $comments = $task->comments()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        return response()->json($comments);
    }

    /**
     * Store a newly created comment in storage.
     */
    public function store(Request $request, Project $project, Task $task): JsonResponse
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'user_id' => 'required|exists:users,id',
        ]);

        $validated['task_id'] = $task->id;
        $comment = Comment::create($validated);

        return response()->json($comment->load('user'), 201);
    }

    /**
     * Display the specified comment.
     */
    public function show(Project $project, Task $task, Comment $comment): JsonResponse
    {
        return response()->json($comment->load('user', 'task'));
    }

    /**
     * Update the specified comment in storage.
     */
    public function update(Request $request, Project $project, Task $task, Comment $comment): JsonResponse
    {
        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $comment->update($validated);

        return response()->json($comment->load('user'));
    }

    /**
     * Remove the specified comment from storage.
     */
    public function destroy(Project $project, Task $task, Comment $comment): JsonResponse
    {
        $comment->delete();

        return response()->json(['message' => 'Comment deleted successfully']);
    }
}
