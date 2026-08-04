<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOrSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        
        if (!$user || (!$user->isSuperAdmin() && !$user->isAdmin())) {
            return response()->json([
                'success' => false,
                'message' => 'Доступ запрещен. Требуются права администратора.'
            ], 403);
        }

        return $next($request);
    }
}