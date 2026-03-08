<?php

namespace App\Http\Controllers;

use App\Models\Donhang;
use App\Models\Chitietdonhang;
use Illuminate\Http\Request;
use App\Models\Hinhthucvanchuyen;
use Illuminate\Support\Facades\Http;
use App\Models\Magiamgia;
use App\Models\Phuongthucthanhtoan;
use App\Models\Tonkho;
use App\Models\Bienthesanpham;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;

class DonhangADMController extends Controller
{
   
    // HIỂN THỊ ĐƠN HÀNG
    public function hienThiDonHang(Request $request)
    {
        $keyword = $request->input('keyword');
        $donhang = Donhang::with('lichsudonghang')->get();

        if ($keyword) {
            $donhang = Donhang::where('id', 'LIKE', "%{$keyword}%")
                ->orWhere('id_NguoiMua', 'LIKE', "%{$keyword}%")
                ->orWhere('TenNguoiMua', 'LIKE', "%{$keyword}%")
                ->get();
        } else {
            $donhang = Donhang::orderBy('id', 'DESC')->get();
        }

        return view('admin.donhang.listdonhangADM', ['donhang' => $donhang, 'keyword' => $keyword]);
    }

    private function capNhatTrangThaiDonHang($id, $trangThai)
    {
        $donhang = Donhang::findOrFail($id);
        $donhang->TrangThai = $trangThai;
        $donhang->save();

        DB::table('lichsu_trangthai_donhang')->insert([
            'id_donhang' => $donhang->id,
            'trang_thai' => $trangThai,
            'thoi_gian' => now(),
        ]);
    }
    
    
    public function xacNhan($id)
    {
        $this->capNhatTrangThaiDonHang($id, 3);
        return redirect()->back()->with('success', 'Đã xác nhận đơn hàng');
    }

    
    public function tuChoi($id)
    {
        $this->capNhatTrangThaiDonHang($id, 2);
        $order = Donhang::findOrFail($id);
        if ($order->MaGiamGia) {
            $magiamgia = Magiamgia::find($order->MaGiamGia);
            if ($magiamgia) {
                $magiamgia->SoLuotSuDung += 1;
                $magiamgia->save();
            }
        }

        $chiTietDonHang = Chitietdonhang::where('id_DonHang', $id)->get();
        foreach ($chiTietDonHang as $item) {
            $tonKho = Tonkho::where('id_BienThe', $item->id_BienThe)->first();
            if ($tonKho) 
            {
                $tonKho->SoLuongTon += $item->SoLuongMua;
                $tonKho->SoLuongBan -= $item->SoLuongMua;
                $tonKho->NgayCapNhat = now();
                $tonKho->save();
                // Đồng bộ lại bảng biến thể
                $bienThe = Bienthesanpham::find($item->id_BienThe);
                if ($bienThe) {
                    $bienThe->SoLuong = $tonKho->SoLuongTon;
                    $bienThe->SoLuongDaBan = $tonKho->SoLuongBan;
                    $bienThe->save();
                }
            }
        }
        return redirect()->back()->with('success', 'Đã từ chối đơn hàng');
    }

   
    public function dangGiao($id)
    {
        $this->capNhatTrangThaiDonHang($id, 5);
        return redirect()->back()->with('success', 'Đơn hàng đang được giao');
    }

    
    public function hoanThanh($id)
    {
        $this->capNhatTrangThaiDonHang($id, 6);
        return redirect()->back()->with('success', 'Đơn hàng đã hoàn thành');
    }

   
    public function hoanTra($id)
    {
        $this->capNhatTrangThaiDonHang($id, 7);
        $order = Donhang::findOrFail($id);
        if ($order->MaGiamGia) {
            $magiamgia = Magiamgia::find($order->MaGiamGia);
            if ($magiamgia) {
                $magiamgia->SoLuotSuDung += 1;
                $magiamgia->save();
            }
        }

        $chiTietDonHang = Chitietdonhang::where('id_DonHang', $id)->get();
        foreach ($chiTietDonHang as $item) {
            $tonKho = Tonkho::where('id_BienThe', $item->id_BienThe)->first();
            if ($tonKho) 
            {
                $tonKho->SoLuongTon += $item->SoLuongMua;
                $tonKho->SoLuongBan -= $item->SoLuongMua;
                $tonKho->NgayCapNhat = now();
                $tonKho->save();
                // Đồng bộ lại bảng biến thể
                $bienThe = Bienthesanpham::find($item->id_BienThe);
                if ($bienThe) {
                    $bienThe->SoLuong = $tonKho->SoLuongTon;
                    $bienThe->SoLuongDaBan = $tonKho->SoLuongBan;
                    $bienThe->save();
                }
            }
        }
        return redirect()->back()->with('success', 'Đơn hàng đã hoàn trả');
    }

    public function chiTietDonHang($id)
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
        
        return view('admin.donhang.xemchitiet', compact('orderdetail', 'order', 'shipcost', 'ship', 'pay', 'discount_order', 'total','discount','phantram', 'order_notdiscount'));
    }

}