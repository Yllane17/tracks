<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MergeJsonApiRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->is('api/*')
            && str_starts_with((string) $request->headers->get('content-type'), 'application/json')
        ) {
            $data = json_decode($request->getContent(), true);

            if (is_array($data)) {
                $request->merge($data);
            }
        }

        return $next($request);
    }
}
