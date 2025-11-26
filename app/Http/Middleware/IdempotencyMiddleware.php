<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdempotencyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle($request, Closure $next)
{
    $key = $request->header('X-Idempotency-Key');
    if (!$key) return $next($request);

    if (Redis::exists('idemp:'.$key)) {
        return response()->json(['message'=>'Duplicate request'], 409);
    }

    $response = $next($request);

    if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
        Redis::setex('idemp:'.$key, 3600, '1');
    }

    return $response;
}

}
