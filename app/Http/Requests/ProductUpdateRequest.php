<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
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
            'name' => 'required|min:3',
            'sku' => 'required|unique:tbl_products,sku,' . $this->route('product')->id,
            'price' => 'required|numeric|min:0.1',
            'stock' => 'required|integer|min:0',
            'is_active' => 'boolean'
        ];
    }

}
