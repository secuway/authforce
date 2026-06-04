<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('app/admin/*') && !$request->user()->isAdmin() && !$request->is('app/admin/companies*')) {
            return redirect()->to('app/dashboard')->with('error', 'U bent niet geautoriseerd om deze pagina te bekijken.');
        }

        if ($request->is('app/usage') && !$request->user()->isFinancial() && !$request->user()->isAdmin()) {
            return redirect()->to('app/dashboard')->with('error', 'U bent niet geautoriseerd om deze pagina te bekijken.');
        }

        return $next($request);
    }
}
