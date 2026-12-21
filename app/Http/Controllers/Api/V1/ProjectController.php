<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'projects' => $request->user()->projects
        ]);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'website_url' => 'required|url|max:255',
        ]);

        $project = $request->user()->projects()->create($validated);

        return response()->json([
            'message' => 'Project created successfully',
            'project' => $project
        ], 201);
    }
    public function show(Request $request, string $id)
    {
        $project = $request->user()->projects()->findOrFail($id);

        return response()->json([
            'project' => $project
        ]);
    }
    public function update(Request $request, string $id)
    {
        $project = $request->user()->projects()->findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'website_url' => 'sometimes|required|url|max:255',
        ]);

        $project->update($validated);

        return response()->json([
            'message' => 'Project updated successfully',
            'project' => $project
        ]);
    }
    public function destroy(Request $request, string $id)
    {
        $project = $request->user()->projects()->findOrFail($id);

        $project->update([
            'status' => 'inactive'
        ]);

        return response()->json([
            'message' => 'Project deactivated successfully'
        ]);
    }
}
