<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'external_user_id' => 'required|string|max:255',
            'event' => 'required|string|max:255',
            'description' => 'nullable|string',
            'metadata' => 'nullable|array',
        ]);

        $project = $request->attributes->get('project');

        $activity = $project->activities()->create([
            ...$validated,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $activity->refresh();

        return response()->json([
            'message' => 'Activity recorded successfully',
            'activity' => $activity
        ], 201);
    }
    public function index(Request $request)
    {
        $project = $request->attributes->get('project');

        $activities = $project->activities()
            ->when($request->event, function ($query, $event) {
                $query->where('event', $event);
            })
            ->latest('created_at')
            ->paginate(20);

        return response()->json([
            'activities' => $activities
        ]);
    }
    public function show(Request $request, string $id)
    {
        $project = $request->attributes->get('project');

        $activity = $project->activities()->findOrFail($id);

        return response()->json([
            'activity' => $activity
        ]);
    }
    public function userActivities(Request $request, string $externalUserId)
    {
        $project = $request->attributes->get('project');

        $activities = $project->activities()
            ->where('external_user_id', $externalUserId)
            ->latest('created_at')
            ->paginate(20);

        return response()->json([
            'external_user_id' => $externalUserId,
            'activities' => $activities
        ]);
    }
    public function analytics(Request $request)
    {
        $project = $request->attributes->get('project');

        $totalActivities = $project->activities()->count();

        $todayActivities = $project->activities()
            ->whereDate('created_at', today())
            ->count();

        $eventStats = $project->activities()
            ->selectRaw('event, COUNT(*) as total')
            ->groupBy('event')
            ->orderByDesc('total')
            ->get();

        return response()->json([
            'total_activities' => $totalActivities,
            'today_activities' => $todayActivities,
            'event_statistics' => $eventStats
        ]);
    }
}
