<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class RoleMiddleware {
    public function handle(Request $request, Closure $next, string ...$roles) {
        abort_unless(in_array($request->user()->role, $roles), 403, 'Tu rol no permite esta acción');
        return $next($request);
    }
}
