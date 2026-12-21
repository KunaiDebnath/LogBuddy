<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $range = $request->string('range', '30d')->toString();
        $days = match ($range) {
            '7d' => 7,
            '90d' => 90,
            default => 30,
        };

        $now = Carbon::now();
        $startDate = $now->copy()->subDays($days - 1)->startOfDay();
        $projects = $user->projects()->get();
        $projectIds = $projects->pluck('id');

        $totalActivities = Activity::whereIn('project_id', $projectIds)
            ->where('created_at', '>=', $startDate)
            ->count();

        $dailyAverage = (int) round($totalActivities / max($days, 1));

        $uniqueExternalUsers = Activity::whereIn('project_id', $projectIds)
            ->where('created_at', '>=', $startDate)
            ->distinct('external_user_id')
            ->count('external_user_id');

        $activeProjectsCount = $projects->where('status', 'active')->count();

        // Last 7 days trend bars
        $dailyTrends = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $count = Activity::whereIn('project_id', $projectIds)
                ->whereBetween('created_at', [$day->copy()->startOfDay(), $day->copy()->endOfDay()])
                ->count();
            $dailyTrends[] = [
                'day' => $day->format('D'),
                'count' => $count,
            ];
        }

        // Project comparison
        $projectStats = $projects->map(function ($project) use ($startDate) {
            $count = $project->activities()->where('created_at', '>=', $startDate)->count();

            return [
                'name' => $project->name,
                'count' => $count,
            ];
        })->sortByDesc('count')->values();

        $maxProjectCount = max($projectStats->max('count') ?? 1, 1);
        $projectColors = ['bg-light-primary-container', 'bg-info', 'bg-success', 'bg-warning'];
        $projectComparison = $projectStats->map(function ($item, $idx) use ($maxProjectCount, $projectColors) {
            return [
                'name' => $item['name'],
                'count' => $item['count'],
                'percent' => max((int) round(($item['count'] / $maxProjectCount) * 100), $item['count'] > 0 ? 4 : 0),
                'color' => $projectColors[$idx % count($projectColors)],
            ];
        });

        // Most active external users
        $topUsers = Activity::whereIn('project_id', $projectIds)
            ->where('created_at', '>=', $startDate)
            ->select('external_user_id', DB::raw('count(*) as total'), DB::raw('MAX(event) as top_event'), DB::raw('MAX(project_id) as primary_project_id'))
            ->groupBy('external_user_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get()
            ->map(function ($row) use ($projects) {
                $project = $projects->firstWhere('id', $row->primary_project_id);

                return [
                    'external_user_id' => $row->external_user_id,
                    'top_event' => $row->top_event,
                    'project_name' => $project?->name ?? '—',
                    'total' => (int) $row->total,
                ];
            });

        return view('analytics.index', compact(
            'range',
            'days',
            'totalActivities',
            'dailyAverage',
            'uniqueExternalUsers',
            'activeProjectsCount',
            'dailyTrends',
            'projectComparison',
            'topUsers'
        ));
    }
}
