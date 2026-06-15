<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MilestoneController extends Controller
{
    public function store(Request $request, string $projectId)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,done',
        ]);

        $response = $this->projectApi()->post("/projects/{$projectId}/milestones", $validated);

        if ($response->failed()) {
            return back()->withErrors(['error' => 'Gagal menambah milestone.']);
        }

        return redirect()->route('projects.show', $projectId)->with('success', 'Milestone ditambahkan.');
    }

    public function edit(string $projectId, string $milestoneId)
    {
        $project = $this->projectApi()->get("/projects/{$projectId}")->json();
        $milestone = collect($project['milestones'] ?? [])->firstWhere('id', (int) $milestoneId);

        if (! $milestone) {
            abort(404);
        }

        return view('milestones.edit', ['project' => $project, 'milestone' => $milestone]);
    }

    public function update(Request $request, string $projectId, string $milestoneId)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,done',
        ]);

        $response = $this->projectApi()->put("/projects/{$projectId}/milestones/{$milestoneId}", $validated);

        if ($response->failed()) {
            return back()->withErrors(['error' => 'Gagal mengubah milestone.']);
        }

        return redirect()->route('projects.show', $projectId)->with('success', 'Milestone diubah.');
    }

    public function destroy(string $projectId, string $milestoneId)
    {
        $this->projectApi()->delete("/projects/{$projectId}/milestones/{$milestoneId}");

        return redirect()->route('projects.show', $projectId)->with('success', 'Milestone dihapus.');
    }
}
