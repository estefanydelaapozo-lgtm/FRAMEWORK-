<?php
namespace App\Http\Middleware;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class TokenAuth {
    public function handle(Request $request, Closure $next) {
        $token = $request->bearerToken();
        $user = $token ? User::where('api_token', hash('sha256', $token))->first() : null;
        abort_unless($user, 401, 'No autenticado');
        $request->setUserResolver(fn () => $user);
        return $next($request);
    }
}
