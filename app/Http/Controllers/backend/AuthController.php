<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    // --- HIỂN THỊ FORM ---

    public function loginAdmin()
    {
        // Nếu đã login rồi mà là admin thì vào thẳng dashboard
        if (Auth::check() && Auth::user()->roles === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('layouts.backend.login'); 
    }

    public function loginUser()
    {
        // Nếu đã login rồi
        if (Auth::check()) {
            // Nếu là admin đang cố vào trang login user, hãy cho họ về admin dashboard
            if (Auth::user()->roles === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            // Nếu là user bình thường đã login thì về home
            return redirect()->route('site.home');
        }
        
        return view('layouts.frontend.pages.user.login'); 
    }

    // --- XỬ LÝ ĐĂNG NHẬP ---

    public function dologin(Request $request)
    {
        $username = $request->username;
        $password = $request->password;
        $remember = $request->has('remember');

        // 1. QUAN TRỌNG: Nếu đang có ai đó đăng nhập (ví dụ Admin), hãy đăng xuất ngay
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken(); // Làm mới CSRF token để tránh lỗi 419
        }

        $fieldType = filter_var($username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // 2. Thực hiện đăng nhập với điều kiện status = 1
        if (Auth::attempt([$fieldType => $username, 'password' => $password, 'status' => 1], $remember)) {
            $user = Auth::user();
            
            // Tái tạo lại session id sau khi đăng nhập thành công (Bảo mật)
            $request->session()->regenerate();

            // 3. Phân luồng điều hướng dựa trên role
            if ($user->roles === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Chào Quản trị viên!');
            }
            
            return redirect()->route('site.home')->with('success', 'Đăng nhập thành công!');
        }

        return back()->with('error', 'Tài khoản hoặc mật khẩu không chính xác!')->withInput();
    }

    // --- ĐĂNG XUẤT ---

    public function logout()
    {
        // Lưu lại role trước khi xóa session để redirect đúng chỗ
        $isAdmin = (Auth::check() && Auth::user()->roles === 'admin');

        Auth::logout();

        session()->invalidate();
        session()->regenerateToken();

        if ($isAdmin) {
            return redirect()->route('admin.login')->with('info', 'Quản trị viên đã đăng xuất.');
        }

        return redirect()->route('site.home')->with('success', 'Bạn đã đăng xuất thành công.');
    }
}