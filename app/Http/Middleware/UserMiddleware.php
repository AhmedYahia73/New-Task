<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if (!$user || $user->role !== 'user') {
            return response()->json([
                "errors" => "You must log as user"
            ], 403);
        }
        $from = $user->from;
        $to = $user->to;
        $trail_days = $user->trail_days;
        $from = $from ? Carbon::parse($user->from) : now();
        $to = $to ? Carbon::parse($user->to) : now();
        $trail_days = !empty($trail_days) ? Carbon::parse($user->to ?? now())->addDays($trail_days) 
        : now();
        $allowed_request = ["api/user/packages", "api/user/packages/*"]; 
        if((($from <= now() && $to > now()) || ($trail_days > now() && !empty($user->to))) 
        || $request->is($allowed_request)){
            return $next($request);
        }

        return response()->json([
            "errors" => "You must renew your package"
        ], 403);
    }
}
