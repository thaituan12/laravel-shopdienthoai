<?php

namespace App\Http\Controllers;

use App\Models\Sanpham;
use App\Models\MauSac;
use App\Models\DanhMuc;
use App\Models\Donhang;
use App\Models\Danhgia;
use App\Models\Chitietdonhang;
use App\Models\Hinhanh;
use App\Models\ThuongHieu;
use App\Models\NhaCungCap;
use App\Models\Thongsokythuat;
use App\Models\Bienthesanpham;
use App\Models\Dungluong;
use Illuminate\Http\Request;

class BientheController extends Controller
{
    public function hienThiBienTheSanPham($id)
    {
        $sanpham = Sanpham::with('bienthesanpham.mausac', 'bienthesanpham.dungluong')->findOrFail($id);
        $bienthe = $sanpham->bienthesanpham;
        return view('admin.sanpham.listbienthe', compact('sanpham', 'bienthe'));
    }

    public function trangThemBienThe($id)
    {
        $sanpham = Sanpham::findOrFail($id); // $id là id sản phẩm cha
        $dungluong = Dungluong::all();
        $mausac = MauSac::all();

        return view('admin.sanpham.thembienthe', compact('sanpham', 'dungluong', 'mausac'));
    }


    public function themBienThe(Request $request)
    {
        $messages = [
            'Gia.required' => 'Giá sản phẩm không được bỏ trống.',
            'Gia.numeric' => 'Giá sản phẩm phải là số.',
            'Gia.min' => 'Giá sản phẩm phải lớn hơn hoặc bằng 0.',
            'SoLuong.required' => 'Số lượng không được bỏ trống.',
            'SoLuong.integer' => 'Số lượng phải là số nguyên.',

            
        ];
        $request->merge([
            'Gia' => str_replace('.', '', $request->Gia)
        ]);
        $request->validate([
            'id_SanPham' => 'required|exists:sanpham,id',
            'id_MauSac'=>'required',
            'id_DungLuong'=>'required',
            'Gia' => 'required|numeric|min:0',
            'SoLuong' => 'nullable|integer|min:0',

        ], $messages);

        $tonTai = \App\Models\Bienthesanpham::where('id_SanPham', $request->id_SanPham)
        ->where('id_MauSac', $request->id_MauSac)
        ->where('id_DungLuong', $request->id_DungLuong)
        ->exists();

        if ($tonTai) {
            return redirect()->back()->withErrors(['duplicate' => 'Biến thể này đã tồn tại (màu sắc + dung lượng). Vui lòng chọn khác.'])->withInput();
        }
        Bienthesanpham::create([
            'id_SanPham' => $request->input('id_SanPham'),
            'id_MauSac' => $request->input('id_MauSac'),
            'id_DungLuong' => $request->input('id_DungLuong'),
            'Gia' => $request->input('Gia'),
            'SoLuong' =>0,
        ]);
        return redirect()->route('sanpham.bienthe', ['id' => $request->input('id_SanPham')])
        ->with('success', 'Thêm biến thể sản phẩm thành công.');
    }



    public function trangSuaBienThe($id)
    {
        $bienthe = Bienthesanpham::findOrFail($id);
        $sanpham = Sanpham::findOrFail($bienthe->id_SanPham);
        $dungluong = Dungluong::all();
        $mausac = MauSac::all();
        return view('admin.sanpham.suabienthe', compact('sanpham','dungluong','mausac','bienthe'));
    }


    public function capNhatBienThe(Request $request, $id)
    {
        $messages = [
            'Gia.required' => 'Giá sản phẩm không được bỏ trống.',
            'Gia.numeric' => 'Giá sản phẩm phải là số.',
            'Gia.min' => 'Giá sản phẩm phải lớn hơn hoặc bằng 0.',
            'SoLuong.required' => 'Số lượng không được bỏ trống.',
            'SoLuong.integer' => 'Số lượng phải là số nguyên.',
        ];
        $request->merge([
            'Gia' => str_replace('.', '', $request->Gia)
        ]);
        $request->validate([
            'Gia' => 'required|numeric|min:0',
            'id_MauSac'=>'required',
            'id_DungLuong'=>'required',

        ], $messages);
        $bienthe = Bienthesanpham::findOrFail($id);
        $tonTai = \App\Models\Bienthesanpham::where('id_SanPham', $request->id_SanPham)
        ->where('id_MauSac', $request->id_MauSac)
        ->where('id_DungLuong', $request->id_DungLuong)
        ->where('id', '!=', $id) // Loại trừ chính nó
        ->exists();

            if ($tonTai) {
        return redirect()->back()->withErrors([
            'duplicate' => 'Biến thể này đã tồn tại (màu sắc + dung lượng). Vui lòng chọn khác.'
        ])->withInput();
        }
        
        $sanpham = Sanpham::find($bienthe->id_SanPham);
        $bienthe->Gia = $request->input('Gia');
        $bienthe->id_DungLuong = $request->input('id_DungLuong');
        $bienthe->id_MauSac = $request->input('id_MauSac');
        $bienthe->save();

        return redirect()->route('sanpham.bienthe', ['id' => $sanpham->id])
        ->with('success', 'Biến thể sản phẩm được cập nhật thành công.');
    }

    public function xoaBienThe($id)
    {
        $bienthe = Bienthesanpham::findOrFail($id);
        if ($bienthe->chitietdonhang()->exists()) 
        {
            return redirect()->back()->with('error', 'Biến thể này có trong đơn hàng, không thể xóa.');
        }

        $sanpham = Sanpham::where('id', $bienthe->id_SanPham)->first();
        $bienthe->delete();

        return redirect()->route('sanpham.bienthe', ['id' => $sanpham->id])
        ->with('success', 'Xóa biến thể sản phẩm thành công.');
    }
}