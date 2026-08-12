<?php

namespace App\Http\Middleware;

use App\Services\StatsService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TrackUserActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (Auth::check()) {
            app(StatsService::class)->trackVisit(Auth::id());
        }

        return $response;
    }
}