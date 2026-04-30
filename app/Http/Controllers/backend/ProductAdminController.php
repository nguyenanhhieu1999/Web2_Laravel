<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->latest();

        // SEARCH NAME
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // STATUS FILTER
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // CATEGORY FILTER
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // BRAND FILTER
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        $products = $query->paginate(5)->withQueryString();

        return view('layouts.backend.pages.products.index', [
            'products' => $products,
            'product' => null,
            'categories' => Category::all(),
            'brands' => Brand::all(),
            'trash' => Product::onlyTrashed()->latest()->paginate(5),
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['created_by'] = auth()->id() ?? 1;
        $data['status'] = $data['status'] ?? 1;

        // IMAGE
        if ($request->hasFile('image')) {
            $data['image'] = basename(
                $request->file('image')->store('products', 'public')
            );
        }

        Product::create($data);

        return back()->with('success', 'Thêm sản phẩm thành công');
    }

    public function edit($id)
    {
        return view('layouts.backend.pages.products.index', [
            'product' => Product::findOrFail($id),
            'products' => Product::latest()->paginate(5),
            'categories' => Category::all(),
            'brands' => Brand::all(),
            'trash' => Product::onlyTrashed()->paginate(5),
        ]);
    }

    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validated();

        // FIX PRICE LOGIC
        if ($data['price_sale'] >= $data['price_buy']) {
            $data['price_sale'] = null;
        }

        $data['slug'] = Str::slug($data['name']);
        $data['updated_by'] = auth()->id() ?? 1;

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            if ($product->image) {
                Storage::disk('public')->delete('products/' . $product->image);
            }

            $data['image'] = basename(
                $request->file('image')->store('products', 'public')
            );
        }

        $product->update($data);

        return redirect()->route('admin.product.index')
            ->with('success', 'Cập nhật thành công');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return back()->with('success', 'Đã đưa vào thùng rác');
    }

    public function trash()
    {
        return view('layouts.backend.pages.products.trash', [
            'products' => Product::onlyTrashed()->latest()->paginate(5)
        ]);
    }

    public function restore($id)
    {
        Product::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Khôi phục thành công');
    }

    public function forceDelete($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete('products/' . $product->image);
        }

        $product->forceDelete();

        return back()->with('success', 'Xóa vĩnh viễn thành công');
    }

    public function status($id)
    {
        $product = Product::findOrFail($id);

        $product->update([
            'status' => !$product->status
        ]);

        return back()->with('success', 'Cập nhật trạng thái thành công');
    }
}