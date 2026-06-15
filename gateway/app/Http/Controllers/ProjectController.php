<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $response = $this->projectApi()->get('/projects');

        if ($response->status() === 401) {
            return $this->forceLogout();
        }

        return view('projects.index', ['projects' => $response->json() ?? []]);
    }

    public function create()
    {
        $clients = $this->projectApi()->get('/clients')->json() ?? [];

        return view('projects.create', ['clients' => $clients]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:ongoing,completed,cancelled',
            'start_date' => 'nullable|date',
            'deadline' => 'nullable|date',
        ]);

        $response = $this->projectApi()->post('/projects', $validated);

        if ($response->failed()) {
            return back()->withErrors(['error' => 'Gagal membuat project.'])->withInput();
        }

        return redirect()->route('projects.index')->with('success', 'Project berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $response = $this->projectApi()->get("/projects/{$id}");

        if ($response->failed()) {
            abort($response->status());
        }

        return view('projects.show', ['project' => $response->json()]);
    }

    public function edit(string $id)
    {
        $project = $this->projectApi()->get("/projects/{$id}")->json();
        $clients = $this->projectApi()->get('/clients')->json() ?? [];

        return view('projects.edit', ['project' => $project, 'clients' => $clients]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'client_id' => 'required',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:ongoing,completed,cancelled',
            'start_date' => 'nullable|date',
            'deadline' => 'nullable|date',
        ]);

        $response = $this->projectApi()->put("/projects/{$id}", $validated);

        if ($response->failed()) {
            return back()->withErrors(['error' => 'Gagal mengubah project.'])->withInput();
        }

        return redirect()->route('projects.index')->with('success', 'Project berhasil diubah.');
    }

    public function destroy(string $id)
    {
        $this->projectApi()->delete("/projects/{$id}");

        return redirect()->route('projects.index')->with('success', 'Project berhasil dihapus.');
    }
}
