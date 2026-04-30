<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Trang giỏ hàng
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('layouts.frontend.pages.cart.index', compact('cart', 'total'));
    }

    /**
     * Thêm vào giỏ hàng
     */
    public function add($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Sản phẩm không tồn tại!');
        }

        if ($product->qty <= 0) {
            return redirect()->back()->with('error', 'Sản phẩm này hiện đang hết hàng!');
        }

        $cart = session()->get('cart', []);
        $priceValue = ($product->price_sale > 0) ? $product->price_sale : $product->price_buy;

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $priceValue,
                "image" => $product->image,
                "slug" => $product->slug
            ];
        }

        session()->put('cart', $cart);
        
        return redirect()->back()->with('success', 'Đã thêm ' . $product->name . ' vào giỏ hàng!');
    }

    /**
     * Cập nhật qua AJAX
     */
    public function update(Request $request)
    {
        if ($request->id && $request->quantity) {
            $product = Product::find($request->id);
            $cart = session()->get('cart');

            if ($request->quantity > $product->qty) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ còn ' . $product->qty . ' sản phẩm trong kho.'
                ], 400);
            }

            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);

            $subtotal = $cart[$request->id]['price'] * $cart[$request->id]['quantity'];
            
            $totalAmount = 0;
            foreach ($cart as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }

            return response()->json([
                'success' => true,
                'subtotal' => number_format($subtotal) . ' vnđ',
                'total' => number_format($totalAmount) . ' vnđ'
            ]);
        }
    }

    /**
     * Xóa sản phẩm
     */
    public function destroy(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart');
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }

            $totalAmount = 0;
            foreach ($cart as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }

            return response()->json([
                'success' => true,
                'total' => number_format($totalAmount) . ' vnđ'
            ]);
        }
    }

    public function checkout(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('site.user.login')->with('error', 'Vui lòng đăng nhập để thanh toán!');
        }

        $user = Auth::user(); 
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Giỏ hàng trống!');
        }

        $order = new Order();
        $order->user_id = $user->id; 
        $order->name = $request->name;
        $order->email = $user->email;
        $order->phone = $request->phone;
        $order->address = $request->address;
        $order->note = $request->note;
        $order->created_at = date('Y-m-d H:i:s');
        $order->status = 1;

        if ($order->save()) {
            foreach ($cart as $id => $item) {
                $orderDetail = new OrderDetail();
                $orderDetail->order_id = $order->id;
                $orderDetail->product_id = $id;
                $orderDetail->qty = $item['quantity']; 
                $orderDetail->price = $item['price'];
                $orderDetail->amount = $item['quantity'] * $item['price'];
                $orderDetail->save();
            }
            session()->forget('cart');
            return redirect()->route('site.cart.thanks')->with('success', 'Thanh toán thành công!');
        }
    }

    public function thanks()
    {
        return view("layouts.frontend.pages.cart.thanks"); 
    }
}