<?php

namespace App\Http\Controllers;

use App\Models\Sanpham;
use App\Models\DanhMuc;
use App\Models\Hinhanh;
use App\Models\ThuongHieu;
use App\Models\Thongsokythuat;

use Illuminate\Http\Request;

class ThongsokythuatController extends Controller
{
    // HIỂN THỊ THÔNG SỐ KỸ THUẬT SẢN PHẨM
     public function hienThiThongSoKyThuatSanPham($id)
    {
        $sanpham = Sanpham::with('thongsokythuat')->findOrFail($id);
        $thongso = $sanpham->thongsokythuat;
    
    return view('admin.sanpham.listthongso', compact('sanpham', 'thongso'));
    }

    // TRANG THÊM THÔNG SỐ KỸ THUẬT
    public function trangThemThongSo($id)
    {
        $sanpham = Sanpham::findOrFail($id);
        return view('admin.sanpham.themthongso', compact('sanpham'));
    }

//    // THÊM THÔNG SỐ KỸ THUẬT
    public function themThongSo(Request $request)
    {
        $messages = [
            'TenThongSo.required' => 'Tên thông số kỹ thuật không được bỏ trống.',
            'MoTaThongSo.required' => 'Mô tả thông số kỹ thuật không được bỏ trống.',
        ];
        $request->validate([
            'idSanPham' => 'required|exists:sanpham,id',
            'TenThongSo' => 'required|string|max:255',
            'MoTaThongSo' => 'required|string|max:255',
        ], $messages);

        Thongsokythuat::create([
            'idSanPham' => $request->input('idSanPham'),
            'TenThongSo' => $request->input('TenThongSo'),
            'MoTaThongSo' => $request->input('MoTaThongSo'),
        ]);
        return redirect()->route('sanpham.thongso', ['id' => $request->input('idSanPham')])
        ->with('success', 'Thêm thông số kỹ thuật thành công.');
    }


//     // TRANG SỬA THÔNG SỐ KỸ THUẬT  
    public function trangSuaThongSo($id)
    {
        $thongso = Thongsokythuat::findOrFail($id);
        return view('admin.sanpham.suathongso', compact('thongso'));
    }

//     // CẬP NHẬT THÔNG SỐ KỸ THUẬT
    public function capNhatThongSo(Request $request, $id)
    {
        $messages = [
            'TenThongSo.required' => 'Tên thông số kỹ thuật không được bỏ trống.',
            'MoTaThongSo.required' => 'Mô tả thông số kỹ thuật không được bỏ trống.',
        ];
        $request->validate([
            'TenThongSo' => 'required|string|max:255',
            'MoTaThongSo' => 'required|string',
        ], $messages);
        $sp = Thongsokythuat::findOrFail($id);
        $sanpham = Sanpham::where('id', $sp->idSanPham)->first();


        $thongso = Thongsokythuat::findOrFail($id);
        $thongso->TenThongSo = $request->input('TenThongSo');
        $thongso->MoTaThongSo = $request->input('MoTaThongSo');
        $thongso->save();

        return redirect()->route('sanpham.thongso', ['id' => $sanpham->id])->with('success', 'Thông số kỹ thuật được cập nhật thành công.');
    }

//     // XÓA THÔNG SỐ KỸ THUẬT
     public function xoaThongSo($id)
    {
        $thongso = Thongsokythuat::findOrFail($id);
        $sanpham = Sanpham::where('id', $thongso->idSanPham)->first();
        $thongso->delete();

        return redirect()->route('sanpham.thongso', ['id' => $sanpham->id])
        ->with('success', 'Xóa thông số kỹ thuật thành công.');
    }
}