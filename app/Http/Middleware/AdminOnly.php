<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $request->session()->get('is_admin', false) || ! ($user instanceof User && $user->is_admin)) {
            return to_route('admin.login');
        }

        return $next($request);
    }
}
