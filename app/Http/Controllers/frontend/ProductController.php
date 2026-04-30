<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;


class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('status',1)->get();
        $brands = Brand::where('status',1)->get();

        $query = Product::with(['category:id,name','brand:id,name'])
            ->select(
                'id',
                'image',
                'name',
                'slug',
                'price_buy',
                'price_sale', 
                'category_id',
                'brand_id',
                'status'
            )
            ->where('status',1)
            ->orderBy('created_at','desc');

        if($request->category_id){
            $query->where('category_id', $request->category_id);
        }
        if($request->brand_id){
            $brandIds = is_array($request->brand_id)
                ? $request->brand_id
                : explode(',', $request->brand_id);

            $query->whereIn('brand_id', $brandIds);
        }

        if($request->price_max){
            $query->where(function($q) use ($request) {
        
                // sản phẩm có sale
                $q->where(function($sub) use ($request){
                    $sub->whereNotNull('price_sale')
                        ->whereColumn('price_sale','<','price_buy')
                        ->where('price_sale','<=',$request->price_max);
                })
        
                ->orWhere(function($sub) use ($request){
                    $sub->where(function($x){
                            $x->whereNull('price_sale')
                              ->orWhereColumn('price_sale','>=','price_buy');
                        })
                        ->where('price_buy','<=',$request->price_max);
                });
        
            });
        }

        $products = $query->paginate(8)->withQueryString();

        if($request->ajax()){
            return view('layouts.frontend.pages.products.partials.product_list', compact('products'))->render();
        }

        return view('layouts.frontend.pages.products.index', compact('products','categories','brands'));
    }

    public function filterByCategory($categoryId)
    {
        $products = Product::with(['category:id,name','brand:id,name'])
            ->where('status', 1)
            ->where('category_id', $categoryId)
            ->orderBy('created_at','desc')
            ->paginate(8);

        return view('layouts.frontend.pages.products.partials.product_list', compact('products'))->render();
    }

    // Chi tiết sản phẩm
    public function detail($slug)
    {
        $product = Product::where('slug', $slug)->where('status', 1)->firstOrFail();

        $related_products = Product::where('status', 1)
            ->where('category_id', $product->category_id) 
            ->where('id', '!=', $product->id)             
            ->orderBy('created_at', 'desc')
            ->limit(4)                                   
            ->get();

        return view('layouts.frontend.pages.products.detail', compact('product', 'related_products'));
    }

    public function modal($id)
    {
        $product = Product::with('category')->findOrFail($id);

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $id)
            ->take(4)
            ->get();

        
        return view('layouts.frontend.pages.products.product-modal', compact('product', 'relatedProducts'));
    }

    public function search(Request $request)
    {
        $key = $request->input('key');

        // 1. Lấy danh sách danh mục để hiển thị ở sidebar (để tránh lỗi undefined)
        $categories = Category::where('status', 1)->orderBy('sort_order', 'asc')->get();

        $brands = Brand::where('status', 1)->orderBy('sort_order', 'asc')->get();

        // 2. Tìm kiếm sản phẩm theo tên và slug
        $products = Product::where('status', 1)
            ->where(function($query) use ($key) {
                $query->where('name', 'like', "%$key%")
                    ->orWhere('slug', 'like', "%$key%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        // 3. Truyền thêm $categories vào View
        return view('layouts.frontend.pages.products.index', compact('products', 'key', 'categories','brands'));
    }
}