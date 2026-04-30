<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LoginAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Kiểm tra xem đã đăng nhập chưa
        if (!Auth::check()) {
            return redirect()->route('admin.login')->with('error', 'Vui lòng đăng nhập!');
        }

        // 2. Kiểm tra vai trò (role) của người dùng
        $user = Auth::user();
        if ($user->roles !== 'admin') { 
            // Nếu ĐÃ login nhưng KHÔNG PHẢI admin thì đá về Home
            return redirect()->route('site.home')->with('error', 'Bạn không có quyền truy cập!');
        }

        return $next($request);
    }
}