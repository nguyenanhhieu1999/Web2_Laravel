<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Cho phép request chạy
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Rules validate
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:1000',
                Rule::unique('products', 'name')->ignore($this->route('product')),
            ],

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'category_id' => 'required|integer|exists:categories,id',

            'brand_id' => 'required|integer|exists:brand,id',

            'price_buy' => 'required|numeric|min:0',

            'price_sale' => 'nullable|numeric|min:0|lt:price_buy',

            'qty' => 'required|integer|min:0',

            'detail' => 'nullable|string',

            'description' => 'nullable|string',

            'status' => 'required|integer|in:0,1',
        ];
    }

    /**
     * Custom message
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống',
            'numeric' => ':attribute phải là số',
            'integer' => ':attribute phải là số nguyên',
            'image' => ':attribute phải là hình ảnh',
            'mimes' => ':attribute phải là định dạng jpg, jpeg, png, webp',
            'max' => ':attribute vượt quá kích thước cho phép',
            'exists' => ':attribute không tồn tại',
            'unique' => ':attribute đã tồn tại',
            'price_sale.lt' => 'Giá khuyến mãi phải nhỏ hơn giá nhập',
        ];
    }

    /**
     * Tên hiển thị đẹp
     */
    public function attributes(): array
    {
        return [
            'category_id' => 'Danh mục',
            'brand_id' => 'Thương hiệu',
            'name' => 'Tên sản phẩm',
            'price_buy' => 'Giá nhập',
            'price_sale' => 'Giá khuyến mãi',
            'image' => 'Hình ảnh',
            'qty' => 'Số lượng',
            'detail' => 'Chi tiết',
            'description' => 'Mô tả',
            'status' => 'Trạng thái',
        ];
    }
}