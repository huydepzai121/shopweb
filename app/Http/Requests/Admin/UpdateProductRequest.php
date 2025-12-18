<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'sku')->ignore($this->route('product')),
            ],
            'name' => 'required|string|max:200',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:20',
            'category' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'sku.required' => 'Mã sản phẩm (SKU) là bắt buộc.',
            'sku.unique' => 'Mã sản phẩm này đã tồn tại.',
            'sku.max' => 'Mã sản phẩm không được vượt quá 50 ký tự.',
            'name.required' => 'Tên sản phẩm là bắt buộc.',
            'name.max' => 'Tên sản phẩm không được vượt quá 200 ký tự.',
            'price.required' => 'Giá bán là bắt buộc.',
            'price.numeric' => 'Giá bán phải là số.',
            'price.min' => 'Giá bán không được âm.',
            'cost.numeric' => 'Giá vốn phải là số.',
            'cost.min' => 'Giá vốn không được âm.',
            'quantity.required' => 'Số lượng tồn kho là bắt buộc.',
            'quantity.integer' => 'Số lượng phải là số nguyên.',
            'quantity.min' => 'Số lượng không được âm.',
            'image.image' => 'File phải là hình ảnh.',
            'image.max' => 'Hình ảnh không được vượt quá 2MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'sku' => 'mã sản phẩm',
            'name' => 'tên sản phẩm',
            'description' => 'mô tả',
            'price' => 'giá bán',
            'cost' => 'giá vốn',
            'quantity' => 'số lượng',
            'unit' => 'đơn vị',
            'category' => 'danh mục',
            'image' => 'hình ảnh',
            'is_active' => 'trạng thái',
        ];
    }
}

