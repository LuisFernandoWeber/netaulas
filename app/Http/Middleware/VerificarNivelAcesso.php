<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarNivelAcesso
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $nivel): mixed
    {
        $user = $request->user();

        if (!$user || $user->nivelAcesso?->nome !== $nivel){
            abort(403, 'Acesso não autorizado.');
        }
    
        return $next($request);
    }
}
