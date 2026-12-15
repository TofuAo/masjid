<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Blocks pages that need an approved account. Pending users go back to the home screen. */
class EnsureApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || in_array($user->status, ['menunggu', 'ditolak'], true)) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}