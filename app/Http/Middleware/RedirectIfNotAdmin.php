<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfNotAdmin
{
    public function handle(Request $request, Closure $next, $guard = 'admin')
    {
        if (!Auth::guard($guard)->check()) {
            // Return a redirect response with proper cache prevention headers
            return redirect()
                ->route('admin.login')
                ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate, private, no-transform')
                ->header('Pragma', 'no-cache')
                ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT')
                ->header('Surrogate-Control', 'no-store');
        }
        
        $response = $next($request);
        
        // Add cache prevention headers to the response
        return $response
            ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate, private, no-transform')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT')
            ->header('Surrogate-Control', 'no-store');
    }
}