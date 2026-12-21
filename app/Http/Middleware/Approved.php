<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Approved
{
    public function handle(Request $request, Closure $next): Response
    {
        return $request->user()->approval_status === 'approved' ? $next($request) : redirect('/account-status');
    }
}
