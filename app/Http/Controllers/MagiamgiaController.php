<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\ThuongHieu;
use App\Models\Danhmuc;
use App\Models\Magiamgia;
use App\Models\Donhang;
use App\Models\Sanpham;
use Illuminate\Http\Request;

class MagiamgiaController extends Controller
{

    // HIỂN THỊ MÃ GIẢM GIÁ
    public function hienThiMGG(Request $request)
    {
        $keyword = $request->input('keyword');

        if ($keyword) {
            $magiamgia = Magiamgia::where('id', 'LIKE', "%{$keyword}%")
                ->orWhere('Ma', 'LIKE', "%{$keyword}%")
                ->get();
        } else {
            $magiamgia = Magiamgia::all();
        }

        return view('admin.magiamgia.listmgg', ['magiamgia' => $magiamgia, 'keyword' => $keyword]);
    }


    // TRANG THÊM MÃ GIẢM GIÁ
    public function trangThemMGG()
    {
        $danhmuc = Danhmuc::all();
        $thuonghieu = ThuongHieu::all();
        $sanpham = Sanpham::all();
        return view('admin.magiamgia.themmgg', compact('danhmuc', 'thuonghieu', 'sanpham'));
    }


    // THÊM MÃ GIẢM GIÁ
     public function taoMGG(Request $request)
    {
        $request->validate([
            'Ma' => 'required|string|max:255|unique:magiamgia,Ma',
            'NgayBatDau' => 'required|date',
            'NgayKetThuc' => 'required|date|after_or_equal:NgayBatDau',
            'SoLuotSuDung' => 'required|integer|min:1',
            'PhanTramGiam' => 'required|integer|min:0|max:100',
            'PhanLoai' => 'required|string|in:danhmuc,thuonghieu,sanpham',
            'id_DanhMuc' => 'nullable|required_if:PhanLoai,danhmuc|exists:danhmuc,id',
            'id_ThuongHieu' => 'nullable|required_if:PhanLoai,thuonghieu|exists:thuonghieu,id',
            'id_SanPham' => 'nullable|required_if:PhanLoai,sanpham|exists:sanpham,id',
        ], [
            'Ma.required' => 'Mã giảm giá không được bỏ trống.',
            'Ma.unique' => 'Mã giảm giá đã tồn tại.',
            'NgayBatDau.required' => 'Ngày bắt đầu không được bỏ trống.',
            'NgayBatDau.date' => 'Ngày bắt đầu không hợp lệ.',
            'NgayKetThuc.required' => 'Ngày kết thúc không được bỏ trống.',
            'NgayKetThuc.date' => 'Ngày kết thúc không hợp lệ.',
            'NgayKetThuc.after_or_equal' => 'Ngày kết thúc phải bằng hoặc sau ngày bắt đầu.',
            'SoLuotSuDung.required' => 'Số lượt sử dụng không được bỏ trống.',
            'SoLuotSuDung.integer' => 'Số lượt sử dụng phải là số nguyên.',
            'SoLuotSuDung.min'=>'Số lượt sử dụng phải là số nguyên',
            'PhanTramGiam.required' => 'Phần trăm giảm không được bỏ trống.',
            'PhanTramGiam.integer' => 'Phần trăm giảm phải là số nguyên.',
            'PhanTramGiam.min'=>'Phần trăm giảm phải trong khoảng từ 1 đến 100',
            'PhanTramGiam.max'=>'Phần trăm giảm phải trong khoảng từ 1 đến 100',
            'PhanLoai.required' => 'Phân loại không được bỏ trống.',
            'id_DanhMuc.required_if' => 'Vui lòng chọn danh mục áp dụng khi phân loại là danh mục.',
            'id_DanhMuc.exists' => 'Danh mục được chọn không tồn tại.',
            'id_ThuongHieu.required_if' => 'Vui lòng chọn thương hiệu áp dụng khi phân loại là thương hiệu.',
            'id_ThuongHieu.exists' => 'Thương hiệu được chọn không tồn tại.',
            'id_SanPham.required_if' => 'Vui lòng chọn sản phẩm áp dụng khi phân loại là sản phẩm.',
            'id_SanPham.exists' => 'Sản phẩm được chọn không tồn tại.',
        ]);

        // $ngayBatDau = Carbon::parse($request->NgayBatDau);
        // $ngayKetThuc = Carbon::parse($request->NgayKetThuc);
        // $soNgay = $ngayBatDau->diffInDays($ngayKetThuc);

        // if ($soNgay > 30) {
        //     return back()->withErrors(['NgayKetThuc' => 'Ngày kết thúc không được cách ngày bắt đầu quá 30 ngày.'])->withInput();
        // }

        Magiamgia::create([
            'Ma' => $request->input('Ma'),
            'NgayBatDau' => $request->input('NgayBatDau'),
            'NgayKetThuc' => $request->input('NgayKetThuc'),
            'SoLuotSuDung' => $request->input('SoLuotSuDung'),
            'PhanTramGiam' => $request->input('PhanTramGiam'),
            'PhanLoai' => $request->input('PhanLoai'),
            'TrangThai' => 0,
            'id_DanhMuc' => $request->input('id_DanhMuc'),
            'id_ThuongHieu' => $request->input('id_ThuongHieu'),
            'id_SanPham' => $request->input('id_SanPham'),
        ]);

        return redirect()->route('listmgg')->with('success', 'Mã giảm giá đã được tạo thành công!');
    }


    // TRANG SỬA MÃ GIẢM GIÁ
    public function suaMGG($id)
    {
        $magiamgia = Magiamgia::findOrFail($id);
        $danhmuc = Danhmuc::all();
        $thuonghieu = ThuongHieu::all();
        $sanpham = Sanpham::all();

        return view('admin.magiamgia.suamgg', compact('magiamgia', 'danhmuc', 'thuonghieu', 'sanpham'));
    }


    // CẬP NHẬT MÃ GIẢM GIÁ
    public function capNhatMGG(Request $request, $id)
    {
        $request->validate([
            'Ma' => 'required|string|max:255|unique:magiamgia,Ma,' . $id,
            'NgayBatDau' => 'required|date',
            'NgayKetThuc' => 'required|date|after_or_equal:NgayBatDau',
            'SoLuotSuDung' => 'required|integer',
            'PhanTramGiam' => 'required|integer',
            'PhanLoai' => 'required|string|in:danhmuc,thuonghieu,sanpham',
            'id_DanhMuc' => 'nullable|required_if:PhanLoai,danhmuc|exists:danhmuc,id',
            'id_ThuongHieu' => 'nullable|required_if:PhanLoai,thuonghieu|exists:thuonghieu,id',
            'id_SanPham' => 'nullable|required_if:PhanLoai,sanpham|exists:sanpham,id',
        ], [
            'Ma.required' => 'Mã giảm giá không được bỏ trống.',
            'Ma.unique' => 'Mã giảm giá đã tồn tại.',
            'NgayBatDau.required' => 'Ngày bắt đầu không được bỏ trống.',
            'NgayBatDau.date' => 'Ngày bắt đầu không hợp lệ.',
            'NgayKetThuc.required' => 'Ngày kết thúc không được bỏ trống.',
            'NgayKetThuc.date' => 'Ngày kết thúc không hợp lệ.',
            'NgayKetThuc.after_or_equal' => 'Ngày kết thúc phải bằng hoặc sau ngày bắt đầu.',
            'SoLuotSuDung.required' => 'Số lượt sử dụng không được bỏ trống.',
            'SoLuotSuDung.integer' => 'Số lượt sử dụng phải là số nguyên.',
            'PhanTramGiam.required' => 'Phần trăm giảm không được bỏ trống.',
            'PhanTramGiam.integer' => 'Phần trăm giảm phải là số nguyên.',
            'PhanLoai.required' => 'Phân loại không được bỏ trống.',
            'id_DanhMuc.required_if' => 'Vui lòng chọn danh mục áp dụng khi phân loại là danh mục.',
            'id_DanhMuc.exists' => 'Danh mục được chọn không tồn tại.',
            'id_ThuongHieu.required_if' => 'Vui lòng chọn thương hiệu áp dụng khi phân loại là thương hiệu.',
            'id_ThuongHieu.exists' => 'Thương hiệu được chọn không tồn tại.',
            'id_SanPham.required_if' => 'Vui lòng chọn sản phẩm áp dụng khi phân loại là sản phẩm.',
            'id_SanPham.exists' => 'Sản phẩm được chọn không tồn tại.',
        ]);

        $magiamgia = Magiamgia::findOrFail($id);
        $magiamgia->update($request->all());

        return redirect()->route('listmgg')->with('success', 'Mã giảm giá đã được cập nhật.');
    }
    public function capNhatTrangThai(Request $request, $id)
    {
        $magiamgia = MaGiamGia::findOrFail($id);
        $magiamgia->TrangThai = $request->input('TrangThai');
        $magiamgia->save();

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công!');
    }


    // XÓA MÃ GIẢM GIÁ
    public function xoaMGG($id)
    {

        $magiamgia = Magiamgia::find($id);
        $donhang = Donhang::all();

        foreach ($donhang as $or) {
            if ($or->MaGiamGia == $magiamgia->id)
                return redirect()->back()->with('error', 'Mã giảm giá đã được sử dụng không thể xóa.');
        }
        $magiamgia->delete();
        return redirect()->back()->with('success', 'Xóa mã giảm giá thành công.');
    }

    
}
