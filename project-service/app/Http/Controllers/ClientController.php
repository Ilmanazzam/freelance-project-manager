<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();

        if (! $this->isAdmin($request)) {
            $query->where('user_id', $this->authUserId($request));
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $client = Client::create([
            'user_id' => $this->authUserId($request),
            'name' => $request->name,
            'company' => $request->company,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json($client, 201);
    }

    public function show(Request $request, Client $client)
    {
        if (! $this->isAdmin($request) && $client->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        return response()->json($client->load('projects'));
    }

    public function update(Request $request, Client $client)
    {
        if (! $this->isAdmin($request) && $client->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $client->update($request->only(['name', 'company', 'email', 'phone']));

        return response()->json($client);
    }

    public function destroy(Request $request, Client $client)
    {
        if (! $this->isAdmin($request) && $client->user_id !== $this->authUserId($request)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $client->delete();

        return response()->json(['message' => 'Client deleted']);
    }
}
