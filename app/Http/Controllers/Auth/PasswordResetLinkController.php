<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function trangDatLaiMatKhau(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function guiMail(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ],
        [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
        ]);
        $status = Password::sendResetLink(
            $request->only('email')
        );

       if ($status === Password::RESET_LINK_SENT) {
        return back()->with('status', ' Đã gửi liên kết đặt lại mật khẩu đến email của bạn. Vui lòng kiểm tra hộp thư.');
        } else {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Địa chỉ email này chưa được đăng ký tại trang web.']);
        }
    }
}
