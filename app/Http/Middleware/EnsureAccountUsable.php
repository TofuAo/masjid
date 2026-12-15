<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountUsable
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            if ($user->status === 'ditolak') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('status', 'Akaun ditolak. Sila hubungi admin.');
            }

            if ($user->must_change_password
                && ! $request->routeIs('password.change', 'logout')
                && ! $request->is('livewire/*')) {
                return redirect()->route('password.change');
            }
        }

        return $next($request);
    }
}