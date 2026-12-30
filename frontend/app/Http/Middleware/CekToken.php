<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class CekToken
{
    public function handle(Request $request, Closure $next)
    {
        return session('token') ? $next($request) : redirect('/login');
    }
}