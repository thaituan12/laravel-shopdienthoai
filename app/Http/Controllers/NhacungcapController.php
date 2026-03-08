<?php

namespace App\Http\Controllers;

use App\Models\NhaCungCap;
use Illuminate\Http\Request;

class NhacungcapController extends Controller
{

    // HIỂN THỊ NHÀ CUNG CẤP
    public function hienThiNhaCungCap(Request $request)
    {
        $keyword = $request->input('keyword');

        if ($keyword) {
            $nhacungcap = NhaCungCap::where('id', 'LIKE', "%{$keyword}%")
                ->orWhere('Ten', 'LIKE', "%{$keyword}%")
                ->get();
        } else {
            $nhacungcap = NhaCungCap::all();
        }

        return view('admin.nhacungcap.listnhacungcap', ['nhacungcap' => $nhacungcap, 'keyword' => $keyword]);
    }


    // TRANG THÊM NHÀ CUNG CẤP
    public function trangThemNhaCungCap()
    {
        return view('admin.nhacungcap.themnhacungcap');
    }
    public function taoNhaCungCap(Request $request)
    {
        $request->validate([
            'Ten' => 'required|string|max:255|unique:nhacungcap,Ten',
            'Email' => 'required|email',
            'SDT' => 'required|digits:10',
            'DiaChi' => 'required',
        ], [
            'Ten.required' => 'Tên không được bỏ trống.',
            'Ten.unique' => 'Tên đã tồn tại.',
            'Email.required' => 'Email không được bỏ trống.',
            'Email.email' => 'Email phải đúng định dạng.',
            'SDT.required' => 'Số điện thoại không được bỏ trống.',
            'SDT.digits' => 'Số điện thoại phải đúng 10 số , và phải là số nguyên.',
            'DiaChi.required' => 'Địa chỉ không được bỏ trống.',
        ]);

        NhaCungCap::create($request->all());

        return redirect()->route('listnhacungcap')->with('success', 'Thêm nhà cung cấp thành công!');
    }

    // TRANG SỬA NHÀ CUNG CẤP
    public function suaNhaCungCap($id)
    {
        $nhacungcap = NhaCungCap::findOrFail($id);
        return view('admin.nhacungcap.suanhacungcap', ['nhacungcap' => $nhacungcap]);
    }
    public function capNhatNhaCungCap(Request $request, $id)
    {
         $validated = $request->validate([
            'Ten' => 'required|string|max:255|unique:nhacungcap,Ten,'.$id,
            'Email' => 'required|string|email|max:255',
            'SDT' => 'required|string||digits:10',
            'DiaChi' => 'required|string|max:255',
        ], [
            'Ten.required' => 'Tên không được bỏ trống.',
            'Ten.unique' => 'Tên đã tồn tại.',
            'Email.required' => 'Email không được bỏ trống.',
            'Email.email' => 'Email phải đúng định dạng.',
            'SDT.required' => 'Số điện thoại không được bỏ trống.',
            'SDT.digits' => 'Số điện thoại phải đúng 10 số , và phải là số nguyên.',
            'DiaChi.required' => 'Địa chỉ không được bỏ trống.',
        ]);

       $nhacungcap = NhaCungCap::findOrFail($id);

        $nhacungcap->Ten = $validated['Ten'];
        $nhacungcap->Email = $validated['Email'];
        $nhacungcap->SDT = $validated['SDT'];
        $nhacungcap->DiaChi = $validated['DiaChi'];
        $nhacungcap->save();

        return redirect()->route('listnhacungcap')->with('success', 'Cập nhật nhà cung cấp thành công!');
    }

    // XÓA NHÀ CUNG CẤP
    public function xoaNhaCungCap($id)
    {
        $nhacungcap = NhaCungCap::findOrFail($id);
        if ($nhacungcap->sanpham()->count() > 0) {
        
        return redirect()->route('listnhacungcap')->with('error', 'Nhà cung cấp này đang có sản phẩm không thể xóa!');
        }
        $nhacungcap->delete();

        return redirect()->route('listnhacungcap')->with('success', 'Xóa nhà cung cấp thành công!');
    }
}