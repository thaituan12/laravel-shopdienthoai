<?php

namespace App\Http\Controllers;

use App\Models\Danhmuc;
use App\Models\Magiamgia;
use App\Models\Donhang;
use App\Models\Chitietdonhang;
use App\Models\Phuongthucthanhtoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Hinhthucvanchuyen;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DonhangController extends Controller
{
    public function orderDetail($id)
    {
        $orderdetail = ChitietDonhang::with(['sanpham.firstImage', 'bienthe.mausac', 'bienthe.dungluong'])->where('id_DonHang', $id)->get();
        $order = Donhang::where('id', $id)->first();
        $shipping_id = $order->VanChuyen;
        $payment_id = $order->ThanhToan;
        $ship = Hinhthucvanchuyen::where('id', $shipping_id)->first();
        $pay = Phuongthucthanhtoan::where('id', $payment_id)->first();
        $shipcost = Hinhthucvanchuyen::where('id', $shipping_id)->value('GiaTien');
        
        $total = 0;

        foreach ($orderdetail as $od) {
            $total += ($od->TongTien * $od->SoLuongMua);
        }
        $order_notdiscount = $total;
        $id_discount = $order->MaGiamGia;
        $discount = Magiamgia::where('id', $id_discount)->first();
        $phantram = $discount ? $discount->PhanTramGiam : 0;

        
        $discount_order = 0;
        if ($discount) {
            foreach ($orderdetail as $dt) {
                if (!$dt->sanpham) continue;
                $applyDiscount = false;

              if ($discount->PhanLoai == 'danhmuc' && $dt->sanpham->id_DanhMuc == $discount->id_DanhMuc) {
                    $applyDiscount = true;
                } elseif ($discount->PhanLoai == 'thuonghieu' && $dt->sanpham->id_ThuongHieu == $discount->id_ThuongHieu) {
                    $applyDiscount = true;
                } elseif ($discount->PhanLoai == 'sanpham' && $dt->sanpham->id == $discount->id_SanPham) {
                    $applyDiscount = true;
                }

                if ($applyDiscount) {
                    $dc = ($dt->TongTien * $dt->SoLuongMua * $discount->PhanTramGiam) / 100;
                    $discount_order += $dc;
                }
            }
        }
        
        return view('trangchinh.chitietdonhang', compact('orderdetail', 'order', 'shipcost',
            'ship', 'pay', 'discount_order', 'total','discount','phantram', 'order_notdiscount'));
    }
    
    public function userOrder()
    {
        $user = Auth::user();
        $order = Donhang::orderBy('id', 'DESC')->where('id_NguoiMua', $user->id)->get();
        return view('trangchinh.listdonhang', compact('order'));
    }
}
