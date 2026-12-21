<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ApiKey;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $range = $request->string('range', '7d')->toString();
        $now = Carbon::now();

        [$startDate, $endDate, $days] = match ($range) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay(), 1],
            '30d' => [$now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay(), 30],
            'custom' => [
                $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : $now->copy()->subDays(6)->startOfDay(),
                $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : $now->copy()->endOfDay(),
                7,
            ],
            default => [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay(), 7],
        };

        $projectIds = $user->projects()->pluck('id');

        $totalProjects = $user->projects()->count();
        $activeProjects = $user->projects()->where('status', 'active')->count();
        $archivedProjects = $totalProjects - $activeProjects;

        $totalActivities = Activity::whereIn('project_id', $projectIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $activeApiKeys = ApiKey::whereIn('project_id', $projectIds)
            ->where('status', 'active')
            ->count();
        $writeKeys = ApiKey::whereIn('project_id', $projectIds)
            ->where('status', 'active')
            ->where('permission', 'write')
            ->count();
        $readKeys = $activeApiKeys - $writeKeys;

        $activitiesToday = Activity::whereIn('project_id', $projectIds)
            ->where('created_at', '>=', $now->copy()->startOfDay())
            ->count();

        // Build daily volume series (last 7 buckets or range buckets up to 7 points for clean SVG)
        $chartDays = min($days, 7);
        if ($range === 'today') {
            $chartDays = 7;
        }
        $volumeSeries = [];
        for ($i = $chartDays - 1; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $count = Activity::whereIn('project_id', $projectIds)
                ->whereBetween('created_at', [$day->copy()->startOfDay(), $day->copy()->endOfDay()])
                ->count();
            $volumeSeries[] = [
                'label' => $day->format('M j'),
                'count' => $count,
            ];
        }

        // Top 4 events for donut chart
        $rawEvents = Activity::whereIn('project_id', $projectIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('event', DB::raw('count(*) as total'))
            ->groupBy('event')
            ->orderByDesc('total')
            ->limit(4)
            ->get();

        $eventTotal = max($rawEvents->sum('total'), 1);
        $palette = ['#4F46E5', '#0369A1', '#15803D', '#B45309'];
        $eventDistribution = $rawEvents->values()->map(function ($row, $idx) use ($eventTotal, $palette) {
            return [
                'event' => $row->event,
                'count' => (int) $row->total,
                'percent' => (int) round(($row->total / $eventTotal) * 100),
                'color' => $palette[$idx % count($palette)],
            ];
        });

        $recentActivities = Activity::with('project')
            ->whereIn('project_id', $projectIds)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('dashboard.overview', compact(
            'range',
            'totalProjects',
            'activeProjects',
            'archivedProjects',
            'totalActivities',
            'activeApiKeys',
            'writeKeys',
            'readKeys',
            'activitiesToday',
            'volumeSeries',
            'eventDistribution',
            'recentActivities'
        ));
    }
}
