<?php

namespace App\Http\Controllers;

use App\Models\Dungluong;
use Illuminate\Http\Request;

class PhienbanController extends Controller
{

    // HIỂN THỊ PHƯƠNG THỨC THANH TOÁN
    public function hienThiPhienBan(Request $request)
    {
        $keyword = $request->input('keyword');

        if ($keyword) {
            $phienban = Dungluong::where('id', 'LIKE', "%{$keyword}%")
                ->orWhere('DungLuong', 'LIKE', "%{$keyword}%")
                ->get();
        } else {
            $phienban = Dungluong::all();
        }

        return view('admin.phienban.listphienban', ['phienban' => $phienban, 'keyword' => $keyword]);
    }

    public function trangThemPhienBan()
    {
        return view('admin.phienban.themphienban');
    }
     public function themPhienBan(Request $request)
    {
        $request->validate([
            'DungLuong' => 'required|string|max:255|unique:dungluong,DungLuong',
        ]
    , [
            'DungLuong.required' => 'Tên phiên bản không được bỏ trống.',
            'DungLuong.unique' => 'Tên phiên bản đã tồn tại.',
        ]);

        Dungluong::create([
            'DungLuong' => $request->input('DungLuong'),
            
        ]);
        return redirect()->route('listphienban')->with('success', 'Thêm phiên bản mới thành công');
    }

     public function trangSuaPhienBan($id)
    {

        $phienban = Dungluong::findOrFail($id);
        return view('admin.phienban.suaphienban', compact('phienban'));
    }

     public function capNhatPhienBan(Request $request, $id)
    {
        $request->validate([
            'DungLuong' => 'required|string|max:255|unique:dungluong,DungLuong,'.$id,
        ]
        , [
            'DungLuong.required' => 'Tên phiên bản không được bỏ trống.',
            'DungLuong.unique' => 'Tên phiên bản đã tồn tại.',
        ]);
        $phienban = Dungluong::findOrFail($id);
        $phienban->DungLuong = $request->input('DungLuong');
        
        $phienban->save();
        return redirect()->route('listphienban')->with('success', 'Phiên bản đã được cập nhật thành công.');
    }
    public function xoaPhienBan($id)
    {
        $phienban = Dungluong::find($id);
        if ($phienban->bienthesanpham()->count() > 0) {
            return redirect()->back()->with('error', 'Phiên bản này đã được sửa dụng không thể xóa.');
        }
        $phienban->delete();
        return redirect()->back()->with('success', 'Xóa thành công.');
    }
}