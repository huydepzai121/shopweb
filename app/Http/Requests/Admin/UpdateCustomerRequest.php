<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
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
                Rule::unique('customers', 'email')->ignore($this->route('customer')),
            ],
            'address' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'type' => 'required|in:individual,company',
            'tax_code' => 'nullable|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên khách hàng là bắt buộc.',
            'name.max' => 'Tên khách hàng không được vượt quá 100 ký tự.',
            'phone.required' => 'Số điện thoại là bắt buộc.',
            'phone.regex' => 'Số điện thoại phải có ít nhất 10 chữ số.',
            'email.email' => 'Email không hợp lệ.',
            'email.unique' => 'Email này đã được sử dụng.',
            'type.required' => 'Loại khách hàng là bắt buộc.',
            'type.in' => 'Loại khách hàng không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'tên khách hàng',
            'phone' => 'số điện thoại',
            'email' => 'email',
            'address' => 'địa chỉ',
            'district' => 'quận/huyện',
            'city' => 'thành phố',
            'type' => 'loại khách hàng',
            'tax_code' => 'mã số thuế',
        ];
    }
}

