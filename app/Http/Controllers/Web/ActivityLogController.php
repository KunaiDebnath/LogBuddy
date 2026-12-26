<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $projects = $request->user()->projects()->orderBy('name')->get();
        $projectIds = $projects->pluck('id');

        $query = Activity::with('project')
            ->whereIn('project_id', $projectIds)
            ->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('event', 'like', "%{$search}%")
                    ->orWhere('external_user_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->integer('project_id'));
        }

        if ($request->filled('external_user_id')) {
            $query->where('external_user_id', 'like', '%' . $request->string('external_user_id')->toString() . '%');
        }

        if ($request->filled('event')) {
            $query->where('event', $request->string('event')->toString());
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->string('from')->toString());
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->string('to')->toString());
        }

        $perPage = $request->integer('per_page', 20);
        if ($perPage < 1 || $perPage > 100) {
            $perPage = 20;
        }

        $activities = $query->paginate($perPage)->withQueryString();

        $eventTypes = Activity::whereIn('project_id', $projectIds)
            ->select('event')
            ->distinct()
            ->orderBy('event')
            ->pluck('event');

        return view('activity-logs.index', compact('activities', 'projects', 'eventTypes', 'perPage'));
    }
}
