<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header(config('app.API_KEY_NAME'));
        if(!empty($apiKey)){
            if (ApiKey::where([
                ['key', $apiKey],
                ['is_active', 1]
            ])->exists()) {
                return $next($request);
            }
        }

        return response()->json([
            'status' => false,
            'message' => 'Unauthorized'
        ], 401);
    }
}
