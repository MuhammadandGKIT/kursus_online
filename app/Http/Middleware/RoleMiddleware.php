<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Log;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user();
    
        // Log info untuk debug
        Log::info('RoleMiddleware dipanggil');
        Log::info('User ID: ' . optional($user)->id);
        Log::info('User role: ' . optional($user)->role);
        Log::info('Role yang dicek: ' . $role);
    
        if (!$user || $user->role !== $role) {
            return response()->json(['message' => 'Forbidden, insufficient role'], 403);
        }
    
        return $next($request);
    }
    
}
