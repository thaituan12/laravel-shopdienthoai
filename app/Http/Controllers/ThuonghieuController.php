<?php

namespace App\Http\Controllers;

use App\Models\ThuongHieu;
use Illuminate\Http\Request;

class ThuonghieuController extends Controller
{

    // HIỂN THỊ THƯƠNG HIỆU
    public function hienThiThuongHieu(Request $request)
    {
        $keyword = $request->input('keyword');

        if ($keyword) {
            $thuonghieu = Thuonghieu::where('id', 'LIKE', "%{$keyword}%")
                ->orWhere('Ten', 'LIKE', "%{$keyword}%")
                ->get();
        } else {
            $thuonghieu = Thuonghieu::all();
        }

        return view('admin.thuonghieu.listthuonghieu', ['thuonghieu' => $thuonghieu, 'keyword' => $keyword]);
    }

    // TRANG THÊM THƯƠNG HIỆU
    public function trangThemThuongHieu()
    {
        return view('admin.thuonghieu.themthuonghieu');
    }

    public function taoThuongHieu(Request $request)
    {
        $validated = $request->validate([
            'Ten' => 'required|string|max:255|unique:thuonghieu,Ten',
            'MoTa' => 'required|string',
            'Logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'Website' => 'required|url',
        ], [
            'Ten.required' => 'Tên thương hiệu không được bỏ trống.',
            'Ten.unique' => 'Tên thương hiệu đã tồn tại.',
            'MoTa.required' => 'Mô tả không được bỏ trống.',
            'Logo.required' => 'Logo không được bỏ trống.',
            'Logo.image' => 'Logo phải là định dạng hình ảnh.',
            'Website.required' => 'Website không được bỏ trống.',
            'Website.url' => 'Website phải đúng định dạng URL.',
        ]);

        //Handle the logo upload
        if ($request->hasFile('Logo')) {
            $file = $request->file('Logo');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $file->move(public_path('brand_logo'), $filename);
            $validated['Logo'] = 'brand_logo/' . $filename;
        }

        // Create the drink
        ThuongHieu::create($validated);
        return redirect()->route('listthuonghieu')->with('success', 'Thương hiệu đã được thêm thành công!');
     
    }


    // TRANG SỬA THƯƠNG HIỆU
    public function suaThuongHieu($id)
    {

        $thuonghieu = ThuongHieu::findOrFail($id);

        return view('admin.thuonghieu.suathuonghieu', compact('thuonghieu'));
    }


    public function capNhatThuongHieu(Request $request, $id)
    {


        $validated = $request->validate([
            'Ten' => 'required|string|max:255|unique:thuonghieu,Ten,' . $id,
            'MoTa' => 'required|string',
            'Logo' => '|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'Website' => '|url',
        ], [
            'Ten.required' => 'Tên thương hiệu không được bỏ trống.',
            'Ten.unique' => 'Tên thương hiệu đã tồn tại.',
            'MoTa.required' => 'Mô tả không được bỏ trống.',
            
            'Logo.image' => 'Logo phải là định dạng hình ảnh.',
            'Website.required' => 'Website không được bỏ trống.',
            'Website.url' => 'Website phải đúng định dạng URL.',
        ]);

        $thuonghieu = ThuongHieu::findOrFail($id);

        $thuonghieu->Ten = $validated['Ten'];
        $thuonghieu->MoTa = $validated['MoTa'];
        $thuonghieu->Website = $validated['Website'];

        if ($request->hasFile('Logo')) {
            if ($thuonghieu->Logo) {
                unlink(public_path($thuonghieu->Logo));
            }

            $file = $request->file('Logo');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $file->move(public_path('brand_logo'), $filename);
           $thuonghieu->Logo = 'brand_logo/' . $filename;
        }

        $thuonghieu->save();

        return redirect()->route('listthuonghieu')->with('success', 'Cập nhật thương hiệu thành công!');
    }


    // XÓA THƯƠNG HIỆU
    public function xoaThuongHieu($id)
    {
        $thuonghieu = ThuongHieu::findOrFail($id);
    
        if ($thuonghieu->sanpham()->count() > 0) {
        
        return redirect()->route('listthuonghieu')->with('error', 'Thương hiệu này đã có sản phẩm không thể xóa!');
        }

        $thuonghieu->delete();

        return redirect()->route('listthuonghieu')->with('success', 'Xóa thương hiệu thành công!');
    }
}