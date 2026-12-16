<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends www. visits to the same page without www., so Google sees one website (with one site icon), not two copies.
 */
class RedirectToMainAddress
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethodSafe() && str_starts_with($request->getHost(), 'www.')) {
            return redirect()->away('https://'.Str::after($request->getHost(), 'www.').$request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
