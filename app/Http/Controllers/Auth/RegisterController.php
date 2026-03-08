<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisterController extends Controller
{
   public function trangDangKy(): View
    {
        return view('auth.register');
    }

    public function dangKy(Request $request): RedirectResponse
    {
        $request->validate([
            'HoTen' => ['required', 'string', 'max:100'],
            'DiaChi' => ['required', 'string', 'max:255'],
            'SDT' => ['required', 'string', 'max:10', 'regex:/^0[0-9]{9}$/', 'unique:nguoidung,SDT'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255','regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/', 'unique:nguoidung,email'],
            'password' => ['required','min:8', Rules\Password::defaults()],
            'password_confirmation' => ['required', 'same:password'],
        ], [
            'HoTen.required' => 'Vui lòng nhập họ tên.',
            'HoTen.max' => 'Họ tên quá dài.',

            'DiaChi.required' => 'Vui lòng nhập địa chỉ.',
            'DiaChi.max' => 'Địa chỉ quá dài',

            'SDT.required' => 'Vui lòng nhập số điện thoại.',
            'SDT.max' => 'Số điện thoại không được quá 10 số.',
            'SDT.regex' => 'Số điện thoại không hợp lệ (bắt đầu bằng 0 và gồm 10 số).',
            'SDT.unique' => 'Số điện thoại đã được sử dụng.',

            'email.required' => 'Vui lòng nhập email.',
            'email.max' => 'Email quá dài.',
            'email.email' => 'Email không hợp lệ.',
            'email.lowercase' => 'Email phải viết thường.',
            'email.unique' => 'Email đã tồn tại.',
            'email.regex' => 'Email phải có định dạng @gmail.com.',

            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            
            'password_confirmation.required' => 'Vui lòng nhập lại mật khẩu.',
            'password_confirmation.same' => 'Mật khẩu xác nhận không khớp.',
        ]);

        $user = User::create([
            'HoTen' => $request->HoTen,
            'DiaChi' => $request->DiaChi,
            'SDT' => $request->SDT,
            'email' => $request->email,
            'TrangThai' => '1',
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('trangchu', absolute: false));
    }
}
