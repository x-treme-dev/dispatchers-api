<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
 

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        if (!in_array($request->user()->role, $roles)) {
            return response()->json([
                'message' => 'Access denied. Required roles: ' . implode(', ', $roles)
            ], 403);
        }
        

        // Запрещаем админу создавать супер-админа
        if ($request->user()->role === 'admin' && 
            $request->input('role') === 'super_admin') {
            return response()->json([
                 'message' => 'Access denied. Admin cannot create super super_admin'
            ], Response::HTTP_FORBIDDEN);
        }


        return $next($request);
    }
}