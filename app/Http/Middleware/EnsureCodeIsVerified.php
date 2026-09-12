<?php

namespace App\Http\Middleware;

use App\Models\Congregation;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCodeIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $congregationId = $request->cookie('verified_congregation_id');

        if (! $congregationId || ! Congregation::where('id', $congregationId)->exists()) {
            return redirect()->route('code.verify');
        }

        return $next($request);
    }
}