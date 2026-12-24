<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuickStartController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $projectIds = $user->projects()->pluck('id');

        $hasProject = $projectIds->isNotEmpty();
        $hasApiKey = ApiKey::whereIn('project_id', $projectIds)->where('status', 'active')->exists();
        $hasActivity = Activity::whereIn('project_id', $projectIds)->exists();

        return view('quick-start.index', compact('hasProject', 'hasApiKey', 'hasActivity'));
    }
}
