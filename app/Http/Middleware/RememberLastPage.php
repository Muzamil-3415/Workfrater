<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RememberLastPage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->method() === 'GET' && !$request->ajax() && !$request->is('login') && !$request->is('logout')) {
        cookie()->queue(cookie('last_page', $request->path(), 60 * 24 * 30)); // Store for 30 days
    }

    return $next($request);
    }
}
