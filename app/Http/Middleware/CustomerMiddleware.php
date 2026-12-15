<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Belum terautentikasi.',
                    'data' => null,
                ], 401);
            }

            return redirect()->route('login');
        }

        if (! $user->isCustomer()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Fitur ini khusus untuk pelanggan.',
                    'data' => null,
                ], 403);
            }

            abort(403, 'Akses ditolak. Halaman ini khusus untuk akun Pelanggan.');
        }

        return $next($request);
    }
}
