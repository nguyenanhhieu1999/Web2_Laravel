<?php
namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Banner;
class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('status', 1)
            ->whereNotNull('slug')
            ->whereNotNull('price_sale')
            ->where('price_sale', '>', 0)
            ->whereColumn('price_sale', '<', 'price_buy')
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        $banners = Banner::where('status', 1)
            ->orderBy('position', 'asc')
            ->get();

        return view('layouts.frontend.pages.home', compact('products', 'banners'));
    }
}