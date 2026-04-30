<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    // Cho phép thực hiện request này
    public function authorize(): bool
    {
        return true; 
    }

    // Định nghĩa các quy tắc kiểm tra (Rules)
    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'username' => 'required|string|unique:user,username|max:255',
            'email'    => 'required|email|unique:user,email|max:255',
            'phone'    => 'required',
            'password' => 'required|min:6',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    // Tùy chỉnh thông báo lỗi tiếng Việt
    public function messages(): array
    {
        return [
            'name.required'     => 'Vui lòng nhập họ tên.',
            'username.required' => 'Tên đăng nhập không được để trống.',
            'username.unique'   => 'Tên đăng nhập này đã tồn tại.',
            'email.required'    => 'Vui lòng nhập địa chỉ email.',
            'email.email'       => 'Email không đúng định dạng.',
            'email.unique'      => 'Email này đã được sử dụng.',
            'phone.required'    => 'Vui lòng nhập số điện thoại.',
            'password.required' => 'Mật khẩu là bắt buộc.',
            'password.min'      => 'Mật khẩu phải từ 6 ký tự trở lên.',
        ];
    }
}