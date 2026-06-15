<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with('client');

        if (! $this->isAdmin($request)) {
            $query->where('user_id', $this->authUserId($request));
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:ongoing,completed,cancelled',
            'start_date' => 'nullable|date',
            'deadline' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $client = Client::findOrFail($request->client_id);

        if (! $this->isAdmin($request) && $client->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden: client does not belong to you'], 403);
        }

        $project = Project::create([
            'user_id' => $this->authUserId($request),
            'client_id' => $client->id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->input('status', 'ongoing'),
            'start_date' => $request->start_date,
            'deadline' => $request->deadline,
        ]);

        return response()->json($project, 201);
    }

    public function show(Request $request, Project $project)
    {
        if (! $this->isAdmin($request) && $project->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        return response()->json($project->load(['client', 'milestones', 'invoices']));
    }

    public function update(Request $request, Project $project)
    {
        if (! $this->isAdmin($request) && $project->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'client_id' => 'sometimes|exists:clients,id',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:ongoing,completed,cancelled',
            'start_date' => 'nullable|date',
            'deadline' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $project->update($request->only([
            'client_id', 'title', 'description', 'status', 'start_date', 'deadline',
        ]));

        return response()->json($project);
    }

    public function destroy(Request $request, Project $project)
    {
        if (! $this->isAdmin($request) && $project->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $project->delete();

        return response()->json(['message' => 'Project deleted']);
    }
}
