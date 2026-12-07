<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = $request->session()->get('admin_id');

        if (!$adminId) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = User::find($adminId);

        if (!$user || strtolower(trim($user->role ?? '')) !== 'admin') {
            $request->session()->forget('admin_id');

            return redirect()->route('login')
                ->with('error', 'Akses hanya diperbolehkan untuk admin.');
        }

        return $next($request);
    }
}