<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class LogApiRequests
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(config('app.API_LOG')){
            $logData = [
                'url' => $request->path(),
                'token' => $request->header('authorization'),
                'method' => $request->method(),
                'headers' => $request->headers->all(),
                'body' => $request->all(),
            ];
            DB::table('api_logs')->insert([
                'url' => $logData['url'],
                'token' => $logData['token'],
                'method' => $logData['method'],
                'headers' => json_encode($logData['headers']),
                'body' => json_encode($logData['body']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        return $next($request);
    }
}
