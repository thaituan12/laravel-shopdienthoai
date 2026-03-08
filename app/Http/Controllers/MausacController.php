<?php

namespace App\Http\Controllers;

use App\Models\MauSac;
use Illuminate\Http\Request;

class MausacController extends Controller
{

    // HIỂN THỊ PHƯƠNG THỨC THANH TOÁN
    public function hienThiMau(Request $request)
    {
        $keyword = $request->input('keyword');

        if ($keyword) {
            $mausac = MauSac::where('id', 'LIKE', "%{$keyword}%")
                ->orWhere('TenMau', 'LIKE', "%{$keyword}%")
                ->get();
        } else {
            $mausac = MauSac::all();
        }

        return view('admin.mausac.listmau', ['mausac' => $mausac, 'keyword' => $keyword]);
    }

    public function trangThemMau()
    {
        return view('admin.mausac.themmau');
    }
     public function themMau(Request $request)
    {
        $request->validate([
            'TenMau' => 'required|string|max:255|unique:mausac,TenMau',
            'MoTa' => 'required',
        ]
    , [
            'TenMau.required' => 'Tên màu không được bỏ trống.',
            'TenMau.unique' => 'Tên màu đã tồn tại.',
            'MoTa.required' => 'Mô tả không được bỏ trống.',
        ]);

        MauSac::create([
            'TenMau' => $request->input('TenMau'),
            'MoTa' => $request->input('MoTa'),
        ]);
        return redirect()->route('listmau')->with('success', 'Thêm màu mới thành công');
    }

    public function trangSuaMau($id)
    {

        $mausac = MauSac::findOrFail($id);
        return view('admin.mausac.suamausac', compact('mausac'));
    }

     public function capNhatMau(Request $request, $id)
    {

        $request->validate([
            'TenMau' => 'required|string|max:255|unique:mausac,TenMau,'.$id,
            'MoTa' => 'required',
            
        ], [
            'TenMau.required' => 'Tên màu không được bỏ trống.',
            'TenMau.unique' => 'Tên màu đã tồn tại.',
            'MoTa.required' => 'Mô tả không được bỏ trống.',
        ]);
        
        $mausac = MauSac::findOrFail($id);
        $mausac->TenMau = $request->input('TenMau');
        $mausac->MoTa = $request->input('MoTa');
        $mausac->save();
        return redirect()->route('listmau')->with('success', 'Màu đã được cập nhật thành công.');
    }

    public function xoaMau($id)
    {
        $mausac = MauSac::find($id);
        if ($mausac->bienthesanpham()->count() > 0) {
            return redirect()->back()->with('error', 'Màu này đã được sửa dụng không thể xóa.');
        }
        $mausac->delete();
        return redirect()->back()->with('success', 'Xóa thành công.');
    }
}