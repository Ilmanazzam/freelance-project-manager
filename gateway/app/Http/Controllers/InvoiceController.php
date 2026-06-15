<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function store(Request $request, string $projectId)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:unpaid,paid,overdue',
            'issued_date' => 'nullable|date',
            'due_date' => 'nullable|date',
        ]);

        $response = $this->projectApi()->post("/projects/{$projectId}/invoices", $validated);

        if ($response->failed()) {
            return back()->withErrors(['error' => 'Gagal menambah invoice.']);
        }

        return redirect()->route('projects.show', $projectId)->with('success', 'Invoice ditambahkan.');
    }

    public function edit(string $projectId, string $invoiceId)
    {
        $project = $this->projectApi()->get("/projects/{$projectId}")->json();
        $invoice = collect($project['invoices'] ?? [])->firstWhere('id', (int) $invoiceId);

        if (! $invoice) {
            abort(404);
        }

        return view('invoices.edit', ['project' => $project, 'invoice' => $invoice]);
    }

    public function update(Request $request, string $projectId, string $invoiceId)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:unpaid,paid,overdue',
            'issued_date' => 'nullable|date',
            'due_date' => 'nullable|date',
        ]);

        $response = $this->projectApi()->put("/projects/{$projectId}/invoices/{$invoiceId}", $validated);

        if ($response->failed()) {
            return back()->withErrors(['error' => 'Gagal mengubah invoice.']);
        }

        return redirect()->route('projects.show', $projectId)->with('success', 'Invoice diubah.');
    }

    public function destroy(string $projectId, string $invoiceId)
    {
        $this->projectApi()->delete("/projects/{$projectId}/invoices/{$invoiceId}");

        return redirect()->route('projects.show', $projectId)->with('success', 'Invoice dihapus.');
    }
}
