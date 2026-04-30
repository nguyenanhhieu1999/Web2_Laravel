<?php
namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $query = Brand::query()->latest();

        // SEARCH
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // STATUS
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $brands = $query->paginate(5)->withQueryString();

        return view('layouts.backend.pages.brand.index', [
            'brands' => $brands,
            'brand' => null,
            'trash' => Brand::onlyTrashed()->latest()->paginate(5),
        ]);
    }

    public function store(StoreBrandRequest $request)
    {
        $data = $request->validated();

        $data['slug'] = Str::slug($data['name']);
        $data['status'] = $data['status'] ?? 1;

        if ($request->hasFile('image')) {
            $data['image'] = basename(
                $request->file('image')->store('brands', 'public')
            );
        }

        Brand::create($data);

        return redirect()->route('admin.brand.index')
            ->with('success', 'Thêm thương hiệu thành công');
    }

    public function edit($id)
    {
        return view('layouts.backend.pages.brand.index', [
            'brand' => Brand::findOrFail($id),
            'brands' => Brand::latest()->paginate(5),
            'trash' => Brand::onlyTrashed()->paginate(5),
        ]);
    }

    public function update(UpdateBrandRequest $request, $id)
    {
        $brand = Brand::findOrFail($id);
        $data = $request->validated();

        $data['slug'] = Str::slug($data['name']);

        if ($request->hasFile('image')) {

            if ($brand->image) {
                Storage::disk('public')->delete('brands/' . $brand->image);
            }

            $data['image'] = basename(
                $request->file('image')->store('brands', 'public')
            );
        }

        $brand->update($data);

        return redirect()->route('admin.brand.index')
            ->with('success', 'Cập nhật thành công');
    }

    public function destroy($id)
    {
        Brand::findOrFail($id)->delete();

        return back()->with('success', 'Đã đưa vào thùng rác');
    }

    public function trash()
    {
        return view('layouts.backend.pages.brand.trash', [
            'brands' => Brand::onlyTrashed()->latest()->paginate(5)
        ]);
    }

    public function restore($id)
    {
        Brand::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Khôi phục thành công');
    }

    public function forceDelete($id)
    {
        $brand = Brand::onlyTrashed()->findOrFail($id);

        if ($brand->image) {
            Storage::disk('public')->delete('brands/' . $brand->image);
        }

        $brand->forceDelete();

        return back()->with('success', 'Xóa vĩnh viễn thành công');
    }

    public function status($id)
    {
        $brand = Brand::findOrFail($id);

        $brand->update([
            'status' => !$brand->status
        ]);

        return back()->with('success', 'Cập nhật trạng thái thành công');
    }
}