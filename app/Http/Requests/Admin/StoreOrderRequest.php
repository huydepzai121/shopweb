<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'shipper_id' => 'nullable|exists:shippers,id',
            'shipping_address' => 'required|string|max:255',
            'shipping_district' => 'nullable|string|max:100',
            'shipping_city' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'shipping_fee' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required' => 'Vui lòng chọn khách hàng.',
            'customer_id.exists' => 'Khách hàng không tồn tại.',
            'shipper_id.exists' => 'Shipper không tồn tại.',
            'shipping_address.required' => 'Địa chỉ giao hàng là bắt buộc.',
            'shipping_address.max' => 'Địa chỉ không được vượt quá 255 ký tự.',
            'items.required' => 'Đơn hàng phải có ít nhất 1 sản phẩm.',
            'items.min' => 'Đơn hàng phải có ít nhất 1 sản phẩm.',
            'items.*.product_id.required' => 'Vui lòng chọn sản phẩm.',
            'items.*.product_id.exists' => 'Sản phẩm không tồn tại.',
            'items.*.quantity.required' => 'Số lượng là bắt buộc.',
            'items.*.quantity.min' => 'Số lượng phải lớn hơn 0.',
            'items.*.price.required' => 'Giá sản phẩm là bắt buộc.',
            'items.*.price.min' => 'Giá không được âm.',
            'shipping_fee.numeric' => 'Phí vận chuyển phải là số.',
            'shipping_fee.min' => 'Phí vận chuyển không được âm.',
            'discount.numeric' => 'Giảm giá phải là số.',
            'discount.min' => 'Giảm giá không được âm.',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_id' => 'khách hàng',
            'shipper_id' => 'shipper',
            'shipping_address' => 'địa chỉ giao hàng',
            'shipping_district' => 'quận/huyện',
            'shipping_city' => 'thành phố',
            'notes' => 'ghi chú',
            'items' => 'sản phẩm',
            'items.*.product_id' => 'sản phẩm',
            'items.*.quantity' => 'số lượng',
            'items.*.price' => 'giá',
            'shipping_fee' => 'phí vận chuyển',
            'discount' => 'giảm giá',
        ];
    }
}

