<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DanhMuc;
use App\Models\Magiamgia;
use App\Models\Donhang;
use App\Models\Chitietdonhang;
use App\Models\Phuongthucthanhtoan;
use App\Models\Hinhthucvanchuyen;
use App\Models\Sanpham;
use App\Models\Thuonghieu;
use App\Models\Bienthesanpham;
use App\Models\Lichsudonhang;
use App\Models\Tonkho;


class DathangController extends Controller
{
    public function index()
    {
        if (session()->has('magiamgia')) {
        }
        $shipping = Hinhthucvanchuyen::all();
        $payment = Phuongthucthanhtoan::all();
        $user = Auth::user();
        $giohang = session()->get('giohang', []);
        $tongtien = collect($giohang)->sum(function ($item) {
            return $item['Gia'] * $item['SoLuong'];
        });
        $now = now();
        $magiamgias = Magiamgia::where('SoLuotSuDung', '>', 0)
            ->where('NgayBatDau', '<=', $now)
            ->where('NgayKetThuc', '>=', $now)
            ->get();

        if (count($giohang) > 0)
            return view('trangchinh.dathang', compact('user', 'giohang', 'shipping', 'payment', 'tongtien', 'magiamgias'));
        else return redirect()->route('trangchu');
    }

    // Giảm giá theo danh mục
    private function getAllChildCategoryIds($parentId)
    {
        $allCategoryIds = [$parentId];

        $children = Danhmuc::where('id_DanhMucCha', $parentId)->pluck('id');

        foreach ($children as $childId) {
            $allCategoryIds = array_merge($allCategoryIds, $this->getAllChildCategoryIds($childId));
        }

        return $allCategoryIds;
    }

    public function apDungMaGiamGia(Request $request)
    {
        $giohang = session()->get('giohang', []);
        $tongtien = collect($giohang)->sum(function ($item) {
            return $item['Gia'] * $item['SoLuong'];
        });

        $request->validate([
            'Ma' => 'required|string'
        ]);

        $code = $request->input('Ma');
        $discount_code = Magiamgia::where('Ma', $code)->first();

        if (!$discount_code) {
            return redirect()->back()->with('error', 'Mã giảm giá không hợp lệ.');
        }

        $today = now();

        if ($today < $discount_code->NgayBatDau) {
            return redirect()->back()->with('error', 'Mã giảm giá chưa có hiệu lực.');
        }

        if ($today > $discount_code->NgayKetThuc) {
            return redirect()->back()->with('error', 'Mã giảm giá đã hết hạn.');
        }

        if ($discount_code->SoLuotSuDung == 0) {
            return redirect()->back()->with('error', 'Mã giảm giá đã được sử dụng hết.');
        }

        $totalDiscountAmount = 0;

        // Lấy tất cả ID danh mục con nếu mã giảm giá áp dụng cho danh mục
        $allCategoryIds = [];
        if ($discount_code->PhanLoai == 'danhmuc') {
            $allCategoryIds = $this->getAllChildCategoryIds($discount_code->id_DanhMuc);
        }

        foreach ($giohang as $item) {
        $applyDiscount = false;

        if ($discount_code->PhanLoai == 'danhmuc' && isset($item['id_DanhMuc']) && in_array($item['id_DanhMuc'], $allCategoryIds)) {
                $applyDiscount = true;
            } elseif ($discount_code->PhanLoai == 'thuonghieu' && isset($item['id_ThuongHieu']) && $item['id_ThuongHieu'] == $discount_code->id_ThuongHieu) {
                $applyDiscount = true;
            } elseif ($discount_code->PhanLoai == 'sanpham' && $item['id'] == $discount_code->id_SanPham) {
                $applyDiscount = true;
            }

        if ($applyDiscount) {
            $discountAmountForItem = ($item['Gia'] * $item['SoLuong'] * $discount_code->PhanTramGiam) / 100;
            $totalDiscountAmount += $discountAmountForItem;
            
        }
        }

        if ($totalDiscountAmount == 0) {
            return redirect()->back()->with('error', 'Mã giảm giá không áp dụng cho các sản phẩm trong giỏ hàng.');
        }

        $total = $tongtien - $totalDiscountAmount;

        $totalDiscountAmountVND = $totalDiscountAmount;

        session()->forget(['magiamgia', 'tongtien', 'total', 'discount_code']);

        session()->put('tongtien', $tongtien);
        session()->put('magiamgia', $totalDiscountAmountVND);
        session()->put('total', $total);
        session()->put('discount_code', $code);
        session()->put('phantram', $discount_code->PhanTramGiam);
        $message = 'Áp dụng mã giảm giá thành công.';

        switch ($discount_code->PhanLoai) {
            case 'danhmuc':
                $danhmuc = Danhmuc::find($discount_code->id_DanhMuc);
                $danhmucTen = $danhmuc ? $danhmuc->Ten : null;
                $message = $danhmucTen
                    ? 'Đã giảm giá thành công ' . $discount_code->PhanTramGiam . '% cho mỗi sản phẩm ' . $danhmucTen . '.'
                    : 'Sử dụng mã giảm giá danh mục thành công.';
                break;

            case 'thuonghieu':
                $thuonghieu = Thuonghieu::find($discount_code->id_ThuongHieu);
                $thuonghieuTen = $thuonghieu ? $thuonghieu->Ten : null;
                $message = $thuonghieuTen
                    ? 'Đã giảm giá thành công ' . $discount_code->PhanTramGiam . '% cho mỗi sản phẩm thuộc ' . $thuonghieuTen . '.'
                    : 'Sử dụng mã giảm giá thương hiệu thành công.';
                break;

            case 'sanpham':
                $sanpham = Sanpham::find($discount_code->id_SanPham);
                $sanphamTen = $sanpham ? $sanpham->Ten : null;
                $message = $sanphamTen
                    ? 'Đã giảm giá thành công ' . $discount_code->PhanTramGiam . '% cho ' . $sanphamTen . '.'
                    : 'Sử dụng mã giảm giá sản phẩm thành công.';
                break;
            }
            return redirect()->back()->with('success', $message);
    }


    public function XoaMaGiamGia(Request $request)
    {
        // Xóa các giá trị liên quan đến mã giảm giá trong session
        session()->forget('tongtien');
        session()->forget('magiamgia');
        session()->forget('total');
        session()->forget('discount_code');

        // Điều hướng người dùng quay lại trang trước đó với thông báo thành công
        return redirect()->back()->with('success', 'Đã xóa mã giảm giá.');
    }

    public function datHang(Request $request)
    {

        $request->validate([
            'HoTen' => 'required|string',
            'SDT' => [
                'required',
                'string',
                'regex:/^\d{10}$/',
            ],
            'DiaChi' => 'required|string',
            'rdb1' => 'required',
            'rdb2' => 'required',
        ]);
        $user = Auth::user();

        $HoTen = $request->input('HoTen');
        $SDT = $request->input('SDT');
        $DiaChi = $request->input('DiaChi');
        $shipping_name = $request->input('rdb1');
        $payment_name = $request->input('rdb2');

    
        $payment = Phuongthucthanhtoan::where('Ten', $payment_name)->first();
        $shipping = Hinhthucvanchuyen::where('Ten', $shipping_name)->first();

        if (!$shipping || !$payment) {
            return redirect()->back()->with('error', 'Thông tin vận chuyển hoặc thanh toán không hợp lệ.');
        }
        $shipcost = $shipping->GiaTien;

        $giohang = session()->get('giohang', []);
        //Kiểm tra tồn kho trước khi đặt hàng
        foreach ($giohang as $idBienThe => $item) {
            $tonKho = Tonkho::where('id_BienThe', $idBienThe)->first();
            if (!$tonKho || $tonKho->SoLuongTon < $item['SoLuong']) {
                $tenSanPham = Sanpham::find($item['id'])->Ten ?? 'Sản phẩm không xác định';
                return redirect()->back()->with('error', "Sản phẩm {$tenSanPham} không đủ số lượng tồn kho. Chỉ còn {$tonKho->SoLuongTon} sản phẩm.");
            }
        }
            if (session()->has('magiamgia')) {
                $tongtien = session()->get('total');
            } else {
                $giohang = session()->get('giohang', []);
                $tongtien = collect($giohang)->sum(function ($item) {
                return $item['Gia'] * $item['SoLuong'];
            });
        }

        $tongtien += $shipcost;

        $discount_id = null;

        if (session()->has('magiamgia')) {
            $code = session()->get('discount_code');
            $discount = Magiamgia::where('Ma', $code)->first();
            if ($discount) {
                $discount_id = $discount->id;
            }
        }
        $user_id = $user->id;
        $ship_id = $shipping->id;
        $pay_id = $payment->id;

        $order = new Donhang();
        $order->id_NguoiMua = $user->id;
        $order->TenNguoiMua = $request->input('HoTen');
        $order->SoDienThoai = $request->input('SDT');
        $order->DiaChi = $request->input('DiaChi');
        $order->VanChuyen = $shipping->id;
        $order->ThanhToan = $payment->id;
        $order->TrangThai = 1;
        $order->province_code = $request->province_code;
        $order->district_code = $request->district_code;
        $order->ward_code = $request->ward_code;
        $order->TongSoTien = $tongtien;

        if (session()->has('discount_code')) {
            $discount_code = session()->get('discount_code');
            $discount = Magiamgia::where('Ma', $discount_code)->first();
            $order->MaGiamGia = $discount->id;
            $discount->SoLuotSuDung -= 1;
            $discount->save();
        }
        $order->save();

        $giohang = session()->get('giohang', []);
        foreach ($giohang as $idBienThe => $item) {
            $ct = new Chitietdonhang();
            $ct->id_DonHang   = $order->id;
            $ct->id_SanPham   = $item['id'];
            $ct->id_BienThe   = $idBienThe;
            $ct->SoLuongMua   = $item['SoLuong'];
            $ct->TongTien     = $item['Gia'];
            $ct->save();

            $tonKho = Tonkho::where('id_BienThe', $idBienThe)->first();

            if ($tonKho) {
                // Trừ tồn kho
                $tonKho->SoLuongTon -= $item['SoLuong'];
                $tonKho->SoLuongBan += $item['SoLuong'];
                $tonKho->NgayCapNhat = now();
                $tonKho->save();

                // Đồng bộ về bảng biến thể
                $bienThe = Bienthesanpham::find($idBienThe);
                if ($bienThe) {
                    $bienThe->SoLuong = $tonKho->SoLuongTon;
                    $bienThe->SoLuongDaBan = $tonKho->SoLuongBan;
                    $bienThe->save();
                }
            }
        }
        $log = new LichSuDonHang();
        $log->id_donHang = $order->id;
        $log->trang_thai = 1; 
        $log->thoi_gian = now();
        $log->save();

        session()->forget(['magiamgia', 'total', 'discount_code', 'tongtien','giohang']);

       if ($payment->Ten === 'Thanh toán VNPAY') {
            return redirect()->route('vnpay.payment', ['orderId' => $order->id])->withInput();
        }
        return redirect()->route('user.order')->with('success', 'Đặt hàng thành công');
    }


    public function huyDonHang($id)
    {
        $order = Donhang::findOrFail($id);
        if ($order->MaGiamGia) {
            $magiamgia = Magiamgia::find($order->MaGiamGia);
            if ($magiamgia) {
                $magiamgia->SoLuotSuDung += 1;
                $magiamgia->save();
            }
        }

        $chiTietDonHang = Chitietdonhang::where('id_DonHang', $id)->get();
        foreach ($chiTietDonHang as $item) 
        { // cập nhật tồn kho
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
        
        $log = new LichSuDonHang();
        $log->id_DonHang = $order->id;
        $log->trang_thai = 0; // Trạng thái hủy
        $log->thoi_gian = now();
        $log->save();


        // 3. Cập nhật trạng thái đơn hàng thành hủy
        $order->TrangThai = 0; // 0 là trạng thái đã hủy
        $order->save();

        return redirect()->back()->with('success', 'Đã hủy đơn hàng thành công.');
    }

}