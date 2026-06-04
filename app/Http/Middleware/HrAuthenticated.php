<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HrAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('hr_authenticated')) {
            return redirect()->route('login')
                ->with('info', 'Please log in to access the HR panel.');
        }
        return $next($request);
    }
}
