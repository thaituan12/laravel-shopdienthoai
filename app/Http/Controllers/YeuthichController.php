<?php

namespace App\Http\Controllers;

use App\Models\Sanpham;
use Illuminate\Http\Request;
use App\Models\DanhMuc;


class YeuthichController  extends Controller
{
    public function hienThiWishlist()
    {
        $yeuthich = session()->get('yeuthich', []);
        return view('trangchinh.yeuthich', compact('yeuthich'));
    }

    
    public function themVaoWishlist(Request $request)
    {
        $yeuthich = session()->get('yeuthich', []);

        if (isset($yeuthich[$request->id])) {
            return response()->json(['status' => 409, 'message' => 'Sản phẩm đã có trong danh sách yêu thích.']);
        }

        $sanpham = \App\Models\Sanpham::with('firstImage')->find($request->id);

        if (!$sanpham) {
            return response()->json(['status' => 404, 'message' => 'Sản phẩm không tồn tại.']);
        }

        $yeuthich[$request->id] = [
            'id' => $sanpham->id,
            'Ten' => $sanpham->Ten,
            'hinhanh' => $sanpham->firstImage?->TenAnh ?? ''
        ];

        session()->put('yeuthich', $yeuthich);

        return response()->json(['status' => 200, 'message' => 'Đã thêm vào danh sách yêu thích!']);
    }   

    public function xoaKhoiWishlist(Request $request)
    {
        $yeuthich = session()->get('yeuthich', []);

        if (isset($yeuthich[$request->id])) {
            unset($yeuthich[$request->id]);
            session()->put('yeuthich', $yeuthich);

            return response()->json([
                'success' => true,
                'message' => 'Đã xóa sản phẩm khỏi danh sách yêu thích.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Sản phẩm không tồn tại trong danh sách yêu thích.',
        ]);
    }

    public function xoaTatCaWishlist()
    {
        session()->forget('yeuthich');

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa tất cả sản phẩm khỏi danh sách yêu thích.',
        ]);
    }

}
