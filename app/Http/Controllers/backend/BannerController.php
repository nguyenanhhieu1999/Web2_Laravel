<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreBannerRequest;
use App\Http\Requests\UpdateBannerRequest;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->paginate(5);

        return view('layouts.backend.pages.banner.index', [
            'banners' => $banners,
            'banner' => null,
        ]);
    }

    public function store(StoreBannerRequest $request)
    {
        $data = $request->validated();

        $data['slug'] = Str::slug($data['name']);
        $data['created_by'] = auth()->id() ?? 1;
        $data['status'] = $data['status'] ?? 1;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('banners', 'public');
        }

        Banner::create($data);

        return back()->with('success', 'Thêm banner thành công');
    }

    public function edit($id)
    {
        return view('layouts.backend.pages.banner.index', [
            'banner' => Banner::findOrFail($id),
            'banners' => Banner::latest()->paginate(5),
        ]);
    }

    public function update(UpdateBannerRequest $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $data = $request->validated();
        $data['updated_by'] = auth()->id() ?? 1;

        if ($request->hasFile('image')) {

            // XÓA ẢNH CŨ (đúng chuẩn)
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }

            // LƯU ẢNH MỚI (giữ nguyên path)
            $data['image'] = $request->file('image')->store('banners', 'public');
        }

        $banner->update($data);

        return back()->with('success', 'OK');
    }

    public function destroy($id)
    {
        Banner::findOrFail($id)->delete();

        return back()->with('success', 'Đưa vào thùng rác');
    }

    public function trash()
    {
        return view('layouts.backend.pages.banner.trash', [
            'banners' => Banner::onlyTrashed()->latest()->paginate(5)
        ]);
    }

    public function restore($id)
    {
        Banner::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Khôi phục thành công');
    }

    public function forceDelete($id)
    {
        $banner = Banner::onlyTrashed()->findOrFail($id);

        if ($banner->image) {
            Storage::disk('public')->delete($banner->image);
        }

        $banner->forceDelete();

        return back()->with('success', 'Xóa vĩnh viễn thành công');
    }

    public function status($id)
    {
        $banner = Banner::findOrFail($id);

        $banner->update([
            'status' => !$banner->status
        ]);

        return back()->with('success', 'Cập nhật trạng thái');
    }
}