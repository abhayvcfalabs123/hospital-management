<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class AuthCheck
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
        if (!FacadesAuth::check()) {
            return redirect('/');
        }

        $user = FacadesAuth::user();

        // If admin -> allow everything
        if ($user->user_type == 1) {
            return $next($request);
        }
        // dd($currentRoute = $request->route()->getName());
        // If doctor -> restrict to allowed routes
        if ($user->user_type == 2) {
            $allowedRoutes = [
                'doctor.appointments',
                'reports.store',
                'medical_calendar.index',
                'logout',
                'download-appointment'
            ];

            $currentRoute = $request->route()->getName();

            if (in_array($currentRoute, $allowedRoutes)) {
                return $next($request);
            }
            return redirect()->route('medical_calendar.index')
                             ->with('error', 'You do not have access to this page.');
        }

        return redirect('/')->with('error', 'Unauthorized access.');
    }
}
