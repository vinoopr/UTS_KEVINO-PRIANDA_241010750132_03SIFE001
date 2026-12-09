<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class EnsureAdminSession
{
    public function handle(Request $request, Closure $next)
    {
        if (! User::whereKey($request->session()->get('admin_id'))->where('is_admin', true)->exists()) {
            $request->session()->forget('admin_id');
            return redirect()->guest(route('login'));
        }

        return $next($request);
    }
}
