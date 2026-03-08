<?php

namespace App\Http\Controllers;

use App\Models\Sanpham;
use App\Models\Bienthesanpham;
use Illuminate\Http\Request;
use App\Models\DanhMuc;


class GiohangController  extends Controller
{
    public function cart()
    {
        $giohang = session()->get('giohang', []);
        session()->forget('magiamgia');
        session()->forget('tongtien');

        return view('trangchinh.giohang', compact('giohang'));
    }


    public function themVaoGioHang(Request $request)
    {
        $bienThe = Bienthesanpham::with(['sanpham', 'mausac', 'dungluong'])->find($request->id_BienThe);

        if (!$bienThe) {
            return redirect()->back()->with('error', 'Biến thể sản phẩm không tồn tại.');
        }

        $SoLuong = (int) $request->SoLuong;
        if ($SoLuong < 1) {
            return redirect()->back()->with('error', 'Số lượng không hợp lệ.');
        }

        if ($SoLuong > $bienThe->SoLuong) {
            return redirect()->back()->with('error', 'Không đủ số lượng tồn kho.');
        }

        $giohang = session()->get('giohang', []);
        if (isset($giohang[$bienThe->id])) {
            $newQuantity = $giohang[$bienThe->id]['SoLuong'] + $SoLuong;

            if ($newQuantity > $bienThe->SoLuong) {
                return redirect()->back()->with('error', 'Số lượng vượt quá kho.');
            }

            $giohang[$bienThe->id]['SoLuong'] = $newQuantity;
        } 
        else 
        {
            $giohang[$bienThe->id] = [
                'id' => $bienThe->sanpham->id, // ID sản phẩm gốc
                'Ten' => $bienThe->sanpham->Ten, // Tên từ bảng sản phẩm
                'Gia' => $bienThe->Gia, // Giá theo biến thể
                'SoLuong' => $SoLuong, // Số lượng mua
                'hinhanh' => optional($bienThe->sanpham->firstImage)->TenAnh ?? '', // Ảnh từ bảng sản phẩm
                'id_DanhMuc' => $bienThe->sanpham->id_DanhMuc ?? null,
                'id_ThuongHieu' => $bienThe->sanpham->id_ThuongHieu ?? null,
                'TenMau' => $bienThe->mausac->TenMau ?? null,
                'DungLuong' => $bienThe->dungluong->DungLuong ?? null,
                'TonKho' => $bienThe->SoLuong,
            ];
        }

        session()->put('giohang', $giohang);
        return redirect()->back()->with('message', 'Đã thêm sản phẩm vào giỏ hàng thành công!');
    }



    public function capNhatGioHang(Request $request)
    {
        $request->validate([
            'id' => 'required', // id của biến thể
            'SoLuong' => 'required|integer|min:1',
        ]);

        $giohang = session()->get('giohang', []);

        if (!isset($giohang[$request->id])) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm không tồn tại trong giỏ hàng.',
            ]);
        }

        $bienThe = Bienthesanpham::find($request->id);

        if (!$bienThe) {
            return response()->json([
                'success' => false,
                'message' => 'Biến thể sản phẩm không tồn tại trong hệ thống.',
            ]);
        }

        if ($request->SoLuong > $bienThe->SoLuong) {
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm không đủ số lượng tồn kho.',
            ]);
        }

        // Cập nhật số lượng
        $giohang[$request->id]['SoLuong'] = $request->SoLuong;

        // Ghi lại vào session
        session()->put('giohang', $giohang);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật giỏ hàng thành công!',
        ]);
    }


   public function xoaKhoiGioHang(Request $request)
    {   
        $giohang = session()->get('giohang', []);

        if (isset($giohang[$request->id])) {
            unset($giohang[$request->id]);
            session()->put('giohang', $giohang);

            return response()->json([
                'success' => true,
                'message' => 'Xóa sản phẩm khỏi giỏ hàng thành công!',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Sản phẩm không tồn tại trong giỏ hàng.',
        ]);
    }

    public function xoaHetGioHang()
    {
        session()->forget('giohang');

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa tất cả sản phẩm trong giỏ hàng.',
        ]);
    }

}
