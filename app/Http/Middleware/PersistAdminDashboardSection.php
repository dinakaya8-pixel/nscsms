<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class PersistAdminDashboardSection
{
    public function handle(Request $request, Closure $next): Response
    {
        $section = $request->input('_section');

        if (is_string($section) && $section !== '') {
            $request->session()->flash('_section', $section);
        }

        return $next($request);
    }
}
