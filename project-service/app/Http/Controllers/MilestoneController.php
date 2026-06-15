<?php

namespace App\Http\Controllers;

use App\Models\Milestone;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MilestoneController extends Controller
{
    public function index(Request $request, Project $project)
    {
        if (! $this->isAdmin($request) && $project->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        return response()->json($project->milestones);
    }

    public function store(Request $request, Project $project)
    {
        if (! $this->isAdmin($request) && $project->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => 'sometimes|in:pending,in_progress,done',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $milestone = $project->milestones()->create([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status' => $request->input('status', 'pending'),
        ]);

        return response()->json($milestone, 201);
    }

    public function update(Request $request, Project $project, Milestone $milestone)
    {
        if (! $this->isAdmin($request) && $project->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        if ($milestone->project_id !== $project->id) {
            return response()->json(['error' => 'Milestone not found in this project'], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => 'sometimes|in:pending,in_progress,done',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $milestone->update($request->only(['title', 'description', 'due_date', 'status']));

        return response()->json($milestone);
    }

    public function destroy(Request $request, Project $project, Milestone $milestone)
    {
        if (! $this->isAdmin($request) && $project->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        if ($milestone->project_id !== $project->id) {
            return response()->json(['error' => 'Milestone not found in this project'], 404);
        }

        $milestone->delete();

        return response()->json(['message' => 'Milestone deleted']);
    }
}
