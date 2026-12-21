<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ApiKeyController extends Controller
{
    public function index(Request $request): View
    {
        $projects = $request->user()->projects()->orderBy('name')->get();
        $projectIds = $projects->pluck('id');

        $apiKeys = ApiKey::with('project')
            ->whereIn('project_id', $projectIds)
            ->latest()
            ->get();

        return view('api-keys.index', compact('apiKeys', 'projects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'permission' => ['required', 'in:read,write'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $project = $request->user()->projects()->findOrFail($validated['project_id']);
        $plainKey = 'af_live_' . Str::random(48);

        $project->apiKeys()->create([
            'name' => $validated['name'],
            'key_hash' => hash('sha256', $plainKey),
            'permission' => $validated['permission'],
            'status' => 'active',
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()->route('api-keys.index')
            ->with('plain_key', $plainKey)
            ->with('toast', 'API key generated successfully.');
    }

    public function destroy(Request $request, ApiKey $apiKey): RedirectResponse
    {
        abort_unless($apiKey->project && $apiKey->project->user_id === $request->user()->id, 404);

        $apiKey->update(['status' => 'revoked']);

        return back()->with('toast', 'API key revoked.');
    }
}
