<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SoloAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || !$request->user()->esAdmin()) {
            abort(403, 'Solo para administradores');
        }
        return $next($request);
    }
}
