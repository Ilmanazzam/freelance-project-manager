<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InvoiceController extends Controller
{
    public function index(Request $request, Project $project)
    {
        if (! $this->isAdmin($request) && $project->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        return response()->json($project->invoices);
    }

    public function store(Request $request, Project $project)
    {
        if (! $this->isAdmin($request) && $project->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0',
            'status' => 'sometimes|in:unpaid,paid,overdue',
            'issued_date' => 'nullable|date',
            'due_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $invoice = $project->invoices()->create([
            'amount' => $request->amount,
            'status' => $request->input('status', 'unpaid'),
            'issued_date' => $request->issued_date,
            'due_date' => $request->due_date,
        ]);

        return response()->json($invoice, 201);
    }

    public function update(Request $request, Project $project, Invoice $invoice)
    {
        if (! $this->isAdmin($request) && $project->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        if ($invoice->project_id !== $project->id) {
            return response()->json(['error' => 'Invoice not found in this project'], 404);
        }

        $validator = Validator::make($request->all(), [
            'amount' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:unpaid,paid,overdue',
            'issued_date' => 'nullable|date',
            'due_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only(['amount', 'status', 'issued_date', 'due_date']);

        if (($request->status ?? null) === 'paid' && ! $invoice->paid_at) {
            $data['paid_at'] = now();
        }

        $invoice->update($data);

        return response()->json($invoice);
    }

    public function destroy(Request $request, Project $project, Invoice $invoice)
    {
        if (! $this->isAdmin($request) && $project->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        if ($invoice->project_id !== $project->id) {
            return response()->json(['error' => 'Invoice not found in this project'], 404);
        }

        $invoice->delete();

        return response()->json(['message' => 'Invoice deleted']);
    }
}
