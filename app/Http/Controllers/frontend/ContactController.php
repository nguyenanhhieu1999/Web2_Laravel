<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function index()
    {
        return view('layouts.frontend.pages.contact.index'); 
    }

    public function store(Request $request)
    {
        if ($request->email !== $request->email_confirmation) {
            return back()->with('error', 'Email xác nhận không khớp!')->withInput();
        }

        $contact = new Contact();
        
        if (Auth::check()) {
            $user = Auth::user();
            $contact->user_id = $user->id;
            $contact->name = $user->name;
            $contact->phone = $user->phone;
        } else {
            $contact->user_id = null;
            $contact->name = "Khách vãng lai";
            $contact->phone = "N/A";
        }

        $contact->email = $request->email;
        
        $contact->title = "Vấn đề: " . ucfirst($request->issue); 
        $contact->content = $request->content;
        
        $contact->replay_id = 0; 
        $contact->status = 1;
        $contact->created_at = date('Y-m-d H:i:s');

        if ($contact->save()) {
            return back()->with('success', 'Thông tin của bạn đã được gửi đi thành công!');
        } else {
            return back()->with('error', 'Có lỗi xảy ra khi gửi thông tin, vui lòng thử lại.');
        }
    }
}