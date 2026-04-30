<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // ID sản phẩm phải tồn tại trong bảng products
            'product_id' => 'required|exists:products,id',
            
            // Số lượng phải là số nguyên, tối thiểu là 1
            'quantity' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.exists' => 'Sản phẩm này không còn tồn tại.',
            'quantity.min' => 'Số lượng thấp nhất phải là 1.',
            'quantity.integer' => 'Số lượng phải là con số.',
        ];
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return response()->json(['success' => 'Đã xóa sản phẩm thành công!']);
        }
    }
}
