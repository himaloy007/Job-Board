<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileIsComplete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            // Force refresh from DB to ensure we have latest data
            $user = $request->user()->fresh();

            if (empty($user->bio)) {
                \Illuminate\Support\Facades\Log::info('Redirecting incomplete profile', ['user_id' => $user->id, 'bio' => $user->bio]);
                return redirect()->route('profile.edit');
            }
        }

        return $next($request);
    }
}
