<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\RoleUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function trangDangNhap(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function dangNhap(LoginRequest $request): RedirectResponse
    {
        $user = \App\Models\User::where('email', $request->email)->first();
        if (!$user) 
        {
            return redirect()->back()->withErrors([
                'email' => 'Tài khoản chưa được đăng ký.',
            ]);
        }
        $credentials = $request->only('email', 'password');
        if (!Hash::check($credentials['password'], $user->password)) 
        {
            return back()->withErrors([
                'password' => 'Sai mật khẩu.',
            ]);
        }

        $request->authenticate();
        $user = Auth::user();
        $u = RoleUser::where('id_NguoiDung', $user->id)->Where('id_Quyen', 1)->first();

    
        // Kiểm tra trạng thái của tài khoản
        if ($user->TrangThai == 1) {
            $request->session()->regenerate();
            if ($u) {
                return redirect()->route('admin')->with('status', 'Đăng nhập thành công với quyền quản trị viên.');
            }

            return redirect()->intended(route('trangchu', absolute: false)); // Giả sử 'active' là trạng thái mà bạn mong muốn

        } else
            Auth::logout();
        return redirect()->route('login')->withErrors(['status' => 'Tài khoản của bạn chưa được kích hoạt.']);
    }

    /**
     * Destroy an authenticated session.
     */
    public function dangXuat(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
