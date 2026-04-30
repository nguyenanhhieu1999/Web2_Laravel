<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBannerRequest extends FormRequest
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
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'link' => 'nullable|string|max:255',
            'position' => 'nullable|integer',
            'description' => 'nullable|string',

            'image' => 'sometimes|image|mimes:jpg,png,jpeg|max:2048',

            'status' => 'required|in:0,1'
        ];
    }
}
