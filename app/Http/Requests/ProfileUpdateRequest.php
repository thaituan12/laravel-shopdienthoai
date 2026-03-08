<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'HoTen' => ['required', 'string', 'max:100'],
            'DiaChi' => ['required', 'string', 'max:255'],
            'SDT' => ['required','digits:10','regex:/^0[0-9]{9}$/',Rule::unique('nguoidung', 'SDT')->ignore($this->user()->id)],
        ];
    }

    public function messages()
{
    return [
        'HoTen.max' => 'Tên bạn quá dài, hãy nhập tên khác.',
        'HoTen.required' => 'Vui lòng nhập tên của bạn.',
        'DiaChi.required' => 'Vui lòng nhập địa chỉ.',
        'DiaChi.max' => 'Địa chỉ quá dài, hãy nhập địa chỉ khác.',
        'SDT.required' => 'Vui lòng nhập số điện thoại.',
        'SDT.digits' => 'Số điện thoại phải có 10 chữ số.',
        'SDT.regex' => 'Số điện thoại không hợp lệ. ',
        'SDT.unique' => 'Số điện thoại này đã được sử dụng bởi một người dùng khác.',
    ];
}
}
