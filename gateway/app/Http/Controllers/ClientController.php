<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $response = $this->projectApi()->get('/clients');

        if ($response->status() === 401) {
            return $this->forceLogout();
        }

        return view('clients.index', ['clients' => $response->json() ?? []]);
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        $response = $this->projectApi()->post('/clients', $validated);

        if ($response->failed()) {
            return back()->withErrors(['error' => 'Gagal membuat client.'])->withInput();
        }

        return redirect()->route('clients.index')->with('success', 'Client berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $response = $this->projectApi()->get("/clients/{$id}");

        if ($response->failed()) {
            abort($response->status());
        }

        return view('clients.edit', ['client' => $response->json()]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        $response = $this->projectApi()->put("/clients/{$id}", $validated);

        if ($response->failed()) {
            return back()->withErrors(['error' => 'Gagal mengubah client.'])->withInput();
        }

        return redirect()->route('clients.index')->with('success', 'Client berhasil diubah.');
    }

    public function destroy(string $id)
    {
        $this->projectApi()->delete("/clients/{$id}");

        return redirect()->route('clients.index')->with('success', 'Client berhasil dihapus.');
    }
}
