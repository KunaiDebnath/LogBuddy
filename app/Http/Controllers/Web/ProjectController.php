<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->user()->projects()
            ->withCount([
                'apiKeys as active_keys_count' => fn ($q) => $q->where('status', 'active'),
                'activities as activities_count',
            ])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('website_url', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->input('status'), ['active', 'inactive'], true)) {
            $query->where('status', $request->input('status'));
        }

        $projects = $query->get();

        return view('projects.index', compact('projects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'website_url' => ['required', 'url', 'max:255'],
        ]);

        $request->user()->projects()->create([
            'name' => $validated['name'],
            'website_url' => $validated['website_url'],
            'status' => 'active',
        ]);

        return redirect()->route('projects.index')->with('toast', 'Project created successfully.');
    }

    public function show(Request $request, Project $project): View
    {
        abort_unless($project->user_id === $request->user()->id, 404);

        $project->loadCount([
            'apiKeys as active_keys_count' => fn ($q) => $q->where('status', 'active'),
            'activities as activities_count',
        ]);

        $apiKeys = $project->apiKeys()->latest()->get();
        $activities = $project->activities()->orderByDesc('created_at')->limit(25)->get();

        $throughputSeries = [];
        $now = Carbon::now();
        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $count = $project->activities()
                ->whereBetween('created_at', [$day->copy()->startOfDay(), $day->copy()->endOfDay()])
                ->count();
            $throughputSeries[] = [
                'label' => $day->format('M j'),
                'count' => $count,
            ];
        }

        return view('projects.show', compact('project', 'apiKeys', 'activities', 'throughputSeries'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        abort_unless($project->user_id === $request->user()->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'website_url' => ['required', 'url', 'max:255'],
            'status' => ['sometimes', 'in:active,inactive'],
        ]);

        $project->update($validated);

        return back()->with('toast', 'Project updated successfully.');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        abort_unless($project->user_id === $request->user()->id, 404);

        $project->update(['status' => 'inactive']);

        return back()->with('toast', 'Project deactivated successfully.');
    }
}
