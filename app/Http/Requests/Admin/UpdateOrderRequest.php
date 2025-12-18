<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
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
            'status' => 'required|in:pending,confirmed,processing,shipping,delivered,cancelled',
            'shipping_address' => 'required|string|max:255',
            'shipping_district' => 'nullable|string|max:100',
            'shipping_city' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
            'shipping_fee' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'items' => 'nullable|array',
            'items.*.product_id' => 'required_with:items|exists:products,id',
            'items.*.quantity' => 'required_with:items|integer|min:1',
            'items.*.price' => 'required_with:items|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required' => 'Vui lòng chọn khách hàng.',
            'customer_id.exists' => 'Khách hàng không tồn tại.',
            'shipper_id.exists' => 'Shipper không tồn tại.',
            'status.required' => 'Trạng thái đơn hàng là bắt buộc.',
            'status.in' => 'Trạng thái đơn hàng không hợp lệ.',
            'shipping_address.required' => 'Địa chỉ giao hàng là bắt buộc.',
            'shipping_address.max' => 'Địa chỉ không được vượt quá 255 ký tự.',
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
            'status' => 'trạng thái',
            'shipping_address' => 'địa chỉ giao hàng',
            'shipping_district' => 'quận/huyện',
            'shipping_city' => 'thành phố',
            'notes' => 'ghi chú',
            'shipping_fee' => 'phí vận chuyển',
            'discount' => 'giảm giá',
        ];
    }
}

