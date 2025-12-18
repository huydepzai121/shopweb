<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShipperRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|regex:/^[0-9]{10,}$/',
            'email' => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('shippers', 'email')->ignore($this->route('shipper')),
            ],
            'address' => 'nullable|string|max:255',
            'license_plate' => 'nullable|string|max:20',
            'vehicle_type' => 'nullable|string|max:50',
            'status' => 'required|in:active,delivering,on_leave,blocked',
            'working_areas' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên shipper là bắt buộc.',
            'name.max' => 'Tên shipper không được vượt quá 100 ký tự.',
            'phone.required' => 'Số điện thoại là bắt buộc.',
            'phone.regex' => 'Số điện thoại phải có ít nhất 10 chữ số.',
            'email.email' => 'Email không hợp lệ.',
            'email.unique' => 'Email này đã được sử dụng.',
            'status.required' => 'Trạng thái là bắt buộc.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'tên shipper',
            'phone' => 'số điện thoại',
            'email' => 'email',
            'address' => 'địa chỉ',
            'license_plate' => 'biển số xe',
            'vehicle_type' => 'loại xe',
            'status' => 'trạng thái',
            'working_areas' => 'khu vực hoạt động',
        ];
    }
}

