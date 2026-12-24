<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiKey
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $plainKey = $request->bearerToken();

        if (!$plainKey) {
            return response()->json([
                'message' => 'API key is required'
            ], 401);
        }

        $apiKey = ApiKey::with('project')
            ->where('key_hash', hash('sha256', $plainKey))
            ->first();

        if (
            !$apiKey ||
            $apiKey->status !== 'active' ||
            $apiKey->project->status !== 'active' ||
            ($apiKey->expires_at && $apiKey->expires_at->isPast())
        ) {
            return response()->json([
                'message' => 'Invalid or expired API key'
            ], 401);
        }

        if ($apiKey->permission !== $permission) {
            return response()->json([
                'message' => 'Insufficient API key permission'
            ], 403);
        }

        $apiKey->update([
            'last_used_at' => now()
        ]);

        $request->attributes->set('project', $apiKey->project);
        $request->attributes->set('apiKey', $apiKey);

        return $next($request);
    }
}