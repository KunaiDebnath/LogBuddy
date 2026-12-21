<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\ApiKey;

class ApiKeyController extends Controller
{
    public function index(Request $request, string $projectId)
    {
        $project = $request->user()->projects()->findOrFail($projectId);

        return response()->json([
            'api_keys' => $project->apiKeys()->get([
                'id',
                'project_id',
                'name',
                'permission',
                'status',
                'last_used_at',
                'expires_at',
                'created_at'
            ])
        ]);
    }
    public function store(Request $request, string $projectId)
    {
        $project = $request->user()->projects()->findOrFail($projectId);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'permission' => 'required|in:read,write',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $plainKey = \Illuminate\Support\Str::random(64);

        $apiKey = $project->apiKeys()->create([
            'name' => $validated['name'],
            'key_hash' => hash('sha256', $plainKey),
            'permission' => $validated['permission'],
            'expires_at' => $validated['expires_at'] ?? null,
        ]);
        $apiKey->makeHidden('key_hash');

        return response()->json([
            'message' => 'API key created successfully',
            'api_key' => $apiKey,
            'plain_key' => $plainKey,
        ], 201);
    }
    public function destroy(Request $request, string $id)
    {
        $apiKey = ApiKey::whereHas('project', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })->findOrFail($id);

        $apiKey->update([
            'status' => 'revoked'
        ]);

        return response()->json([
            'message' => 'API key revoked successfully'
        ]);
    }
}
