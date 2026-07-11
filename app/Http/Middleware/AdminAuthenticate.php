<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('admin_id')) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized admin access.',
                ], 401);
            }
            return redirect()->route('admin.login');
        }

        $admin = Admin::find($request->session()->get('admin_id'));

        if (!$admin || $admin->status !== 'active') {
            $request->session()->forget('admin_id');
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin account suspended or disabled.',
                ], 403);
            }
            return redirect()->route('admin.login')->withErrors(['login' => 'Your admin account has been suspended.']);
        }

        // Share admin model on the request resolver
        $request->setUserResolver(fn() => $admin);
        view()->share('currentAdmin', $admin);

        return $next($request);
    }
}
