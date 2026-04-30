<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // THÊM HÀM NÀY ĐỂ HẾT LỖI
    public function index()
    {
        return view('layouts.frontend.pages.user.login');
    }

    public function register()
    {
        return view('layouts.frontend.pages.user.register');
    }

    public function profile()
    {
        return view('layouts.frontend.pages.user.profile');
    }

    public function doregister(RegisterRequest $request) 
    {
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->username = $request->username;
        $user->password = Hash::make($request->password);
        $user->address = $request->address;
        $user->roles = 'user';
        $user->status = 1;
        $user->created_at = now();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            
            $file->storeAs('users', $filename, 'public'); 
            
            $user->image = $filename;
        }

        if($user->save()) {
            Auth::login($user); 
            return redirect()->route('site.home')->with('success', 'Đăng ký và đăng nhập thành công!');
        }

        return back()->with('error', 'Đăng ký thất bại.')->withInput();
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user(); // Lấy thông tin user hiện tại

        // Cập nhật thông tin cơ bản
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        // Xử lý upload ảnh
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            
            $file->storeAs('users', $filename, 'public'); 
        
            if ($user->image && \Storage::disk('public')->exists('users/' . $user->image)) {
                \Storage::disk('public')->delete('users/' . $user->image);
            }
        
            $user->image = $filename;
        }

        $user->save();

        return redirect()->back()->with('success', 'Cập nhật thông tin thành công!');
    }
    

}