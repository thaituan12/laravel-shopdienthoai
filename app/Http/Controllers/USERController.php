<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\RoleUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{
    public function hienThiTaiKhoan(Request $request)
    {
        $keyword = $request->input('keyword');

        if ($keyword) {
            $user = User::where('id', 'LIKE', "%{$keyword}%")
                ->orWhere('HoTen', 'LIKE', "%{$keyword}%")
                ->get();
        } else {
            $user = User::all();
        }

        return view('admin.taikhoan.listtaikhoan', compact('user', 'keyword'));
    }

    public function hienThiQuyen()
    {
        $role = Role::all();
        return view('admin.taikhoan.listquyen', compact('role'));
    }

    public function hienThiQuyenTaiKhoan()
    {
        $userrole = RoleUser::all();
        return view('admin.taikhoan.listquyentaikhoan', compact('userrole'));
    }

     public function trangPhanQuyen()
    {
        $adminRoleId = Role::where('TenQuyen', 'admin')->first()->id;

        $user = User::whereDoesntHave('roles', function ($query) use ($adminRoleId) {
            $query->where('id_Quyen', $adminRoleId);
        })->get();
        $role = Role::where('TenQuyen', '!=', 'admin')->get();

        return view('admin.taikhoan.quyentaikhoan', compact('user', 'role'));
    }

    public function phanQuyen(Request $request)
    {
        $exists = RoleUser::where('id_NguoiDung', $request->id_NguoiDung)
                      ->where('id_Quyen', $request->id_Quyen)
                      ->exists();

        if ($exists) {
            return redirect()->route('listquyentaikhoan')
                ->with('error', 'Người dùng này đã được phân quyền này trước đó.');
        }
        $userrole = new RoleUser();
        $userrole->id_NguoiDung = $request->id_NguoiDung;
        $userrole->id_Quyen = $request->id_Quyen;

        $userrole->save();
        return redirect()->route('listquyentaikhoan')->with('success', 'Phân quyền thành công');
    }

    public function xoaQuyenTaiKhoan($id)
    {
        $roleuser = RoleUser::find($id);

        if (!$roleuser) {
            return redirect()->back()->with('error', 'Không tìm thấy .');
        }
        $roleuser->delete();
        return redirect()->back()->with('success', 'Xóa thành công.');
    }
    
    
    public function trangThemNguoiDung()
    {
        return view('admin.taikhoan.themtaikhoan');
    }

    public function themNguoiDung(Request $request)
    {
        // Validate input
        $request->validate([
            'HoTen' => ['required', 'string', 'max:100'],
            'DiaChi' => ['required', 'string', 'max:255'],
            'SDT' => ['required', 'string', 'regex:/^0[0-9]{9}$/', 'unique:nguoidung,SDT'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255','regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/', 'unique:nguoidung,email'],
            'password' => ['required','min:8', Rules\Password::defaults()],
            'password_confirmation' => ['required', 'same:password'],
        ], [
            'HoTen.required' => 'Vui lòng nhập họ tên.',
            'HoTen.max' => 'Họ tên quá dài.',

            'DiaChi.required' => 'Vui lòng nhập địa chỉ.',
            'DiaChi.max' => 'Địa chỉ quá dài',

            'SDT.required' => 'Vui lòng nhập số điện thoại.',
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

        return redirect()->route('listtaikhoan')->with('success', 'Tài khoản đã được tạo thành công.');
    }

    public function formsua($id)
    {
        $user = User::findOrFail($id);
        return view('admin.taikhoan.suataikhoan', compact('user'));
    }

    public function capNhatTaiKhoan(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'HoTen' => ['required', 'string', 'max:100'],
            'DiaChi' => ['required', 'string', 'max:255'],
            'SDT' => ['required', 'string', 'regex:/^0[0-9]{9}$/', "unique:nguoidung,SDT,$id"],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', "regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/", "unique:nguoidung,email,$id"],
        ], [
            'HoTen.required' => 'Vui lòng nhập họ tên.',
            'HoTen.max' => 'Họ tên quá dài.',
            'DiaChi.required' => 'Vui lòng nhập địa chỉ.',
            'DiaChi.max' => 'Địa chỉ quá dài',
            'SDT.required' => 'Vui lòng nhập số điện thoại.',
            'SDT.regex' => 'Số điện thoại không hợp lệ (bắt đầu bằng 0 và gồm 10 số).',
            'SDT.unique' => 'Số điện thoại đã được sử dụng.',
            // Các thông báo khác tương tự
        ]);

        $user->update([
            'HoTen' => $request->HoTen,
            'DiaChi' => $request->DiaChi,
            'SDT' => $request->SDT,
            'email' => $request->email,
        ]);

        return redirect()->route('listtaikhoan')->with('success', 'Cập nhật tài khoản thành công.');
    }

    
   public function capNhatMatKhau(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validateWithBag('updatePassword', [
            'current_password' => ['required'],
            'password' => ['required','min:8'],
            'password_confirmation' => ['required', 'same:password'],
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
            'password_confirmation.required' => 'Vui lòng xác nhận mật khẩu mới.',
            'password_confirmation.same' => 'Mật khẩu xác nhận không khớp.',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors([
            'current_password' => 'Mật khẩu hiện tại không chính xác.'
        ], 'updatePassword');
    }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('listtaikhoan')->with('success_doimatkhau', 'Cập nhật mật khẩu thành công.');
    }
    public function xoaTaiKhoan($id)
    {
        $user = User::findOrFail($id);

        // Kiểm tra nếu người dùng đã được phân quyền (có bản ghi trong bảng quyenguoidung)
        $daPhanQuyen = DB::table('quyenguoidung')->where('id_NguoiDung', $id)->exists();

        if ($daPhanQuyen) {
            return redirect()->route('listtaikhoan')->with('error', 'Người dùng này đã được phân quyền.');
        }
        $coDonHang = DB::table('donhang')->where('id_NguoiMua', $id)->exists();

        if ($coDonHang) {
            return redirect()->route('listtaikhoan')->with('error', 'Người dùng này đã có đơn hàng.');
        }

        $user->delete();

        return redirect()->route('listtaikhoan')->with('success', 'Xóa tài khoản thành công.');
    }

}