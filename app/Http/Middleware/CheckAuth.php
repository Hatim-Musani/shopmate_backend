<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('sanctum')->check()) {
            if(apiUser()->is_active == 0){
                return response()->json([
                    'status' => false,
                    'message' => 'Your account is not active, please verify first.',
                ], 401);
            }
            if(apiUser()->is_suspend == 1){
                return response()->json([
                    'status' => false,
                    'message' => 'Your account is suspended, please contact admin.',
                ], 401);
            }

            return $next($request);
        }

        return response()->json([
            'status' => false,
            'message' => 'Unauthenticated. Please log in to continue.',
        ], 401);
    }
}
