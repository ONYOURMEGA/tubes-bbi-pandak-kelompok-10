<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
    abort_unless(
        in_array($request->user()->role, $roles),
        403,
        'Anda tidak berhak mengakses halaman ini'
    );

    return $next($request);
    }
}
