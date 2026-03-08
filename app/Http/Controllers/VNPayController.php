<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donhang;
use App\Models\LichSuDonHang;
use App\Models\Chitietdonhang;
use App\Models\Tonkho;
use App\Models\Bienthesanpham;
use App\Models\Magiamgia;
use Illuminate\Support\Facades\Log;

class VNPayController extends Controller
{
    // Hàm chuyển hướng tới trang thanh toán VNPAY
    public function vnpayPayment($orderId)
{
    $vnp_TmnCode = env('VNPAY_TMN_CODE'); // Mã Website
    $vnp_HashSecret = env('VNPAY_HASH_SECRET'); // Chuỗi bí mật
    $vnp_Url = env('VNPAY_URL');
    $vnp_Returnurl = env('VNPAY_RETURN_URL');

    $order = Donhang::findOrFail($orderId);
    $vnp_TxnRef = $order->id; // Mã đơn hàng
    $vnp_OrderInfo = 'Thanh toan don hang ' . $order->id;
    $vnp_OrderType = 'billpayment';
    $vnp_Amount = $order->TongSoTien * 100; // Đơn vị là VND x100
    $vnp_Locale = 'vn';
    $vnp_BankCode = ''; // để trống để hiển thị danh sách ngân hàng
    $vnp_IpAddr = request()->ip();

    $inputData = [
        "vnp_Version" => "2.1.0",
        "vnp_TmnCode" => $vnp_TmnCode,
        "vnp_Amount" => $vnp_Amount,
        "vnp_Command" => "pay",
        "vnp_CreateDate" => now()->format('YmdHis'),
        "vnp_CurrCode" => "VND",
        "vnp_IpAddr" => $vnp_IpAddr,
        "vnp_Locale" => $vnp_Locale,
        "vnp_OrderInfo" => $vnp_OrderInfo,
        "vnp_OrderType" => $vnp_OrderType,
        "vnp_ReturnUrl" => $vnp_Returnurl,
        "vnp_TxnRef" => $vnp_TxnRef
    ];

    // Bước 1: Sắp xếp mảng theo key tăng dần
    ksort($inputData);

    $query = [];
    $hashData = [];

    foreach ($inputData as $key => $value) {
        $query[] = urlencode($key) . "=" . urlencode($value);
        $hashData[] = urlencode($key) . "=" . urlencode($value);
    }

    $queryString = implode('&', $query);
    $hashString = implode('&', $hashData);

    // Bước 2: Tạo secure hash
    $vnp_SecureHash = hash_hmac('sha512', $hashString, $vnp_HashSecret);

    $vnp_Url = $vnp_Url . "?" . $queryString . '&vnp_SecureHash=' . $vnp_SecureHash;

    return redirect($vnp_Url);
}


    // Xử lý kết quả trả về từ VNPAY
    public function vnpayReturn(Request $request)
    {
        $orderId = $request->input('vnp_TxnRef');
        $responseCode = $request->input('vnp_ResponseCode');

        $order = Donhang::find($orderId);
        if (!$order) {
            return redirect()->route('user.order')->with('messagecheckout', ' Không tìm thấy đơn hàng.');
        }

        if ($responseCode === '00') {
            if ($order->TrangThai != 4) {
                $order->TrangThai = 4;

                // Áp dụng mã giảm giá nếu có
                if (session()->has('discount_code')) {
                    $discount_code = session()->get('discount_code');
                    $discount = Magiamgia::where('Ma', $discount_code)->first();
                    if ($discount) {
                        $order->MaGiamGia = $discount->id;
                        $discount->SoLuotSuDung -= 1;
                        $discount->save();
                    }
                }

                $order->save();

                // Lưu lịch sử trạng thái
                LichSuDonHang::create([
                    'id_donhang' => $order->id,
                    'trang_thai' => 4,
                    'thoi_gian' => now(),
                ]);

                // Lưu chi tiết đơn hàng & cập nhật tồn kho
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
                        $tonKho->SoLuongTon -= $item['SoLuong'];
                        $tonKho->SoLuongBan += $item['SoLuong'];
                        $tonKho->NgayCapNhat = now();
                        $tonKho->save();

                        // Đồng bộ bảng biến thể
                        $bienThe = Bienthesanpham::find($idBienThe);
                        if ($bienThe) {
                            $bienThe->SoLuong = $tonKho->SoLuongTon;
                            $bienThe->SoLuongDaBan = $tonKho->SoLuongBan;
                            $bienThe->save();
                        }
                    }
                }

                // Xóa session giỏ hàng sau khi xử lý
                session()->forget(['giohang', 'discount_code']);
            }

            return redirect()->route('user.order')->with('success', 'Thanh toán VNPAY thành công');
        } else {
        if ($order->TrangThai != 0) {
            $order->TrangThai = 0; // 0: Đã hủy
            $order->save();

            // Lưu lịch sử đơn hàng bị hủy
            LichSuDonHang::create([
                'id_donhang' => $order->id,
                'trang_thai' => 0, // Đã hủy
                'thoi_gian' => now(),
            ]);

            // Phục hồi tồn kho nếu đã trừ
            $chitiet = Chitietdonhang::where('id_DonHang', $order->id)->get();
            foreach ($chitiet as $ct) {
                $tonKho = Tonkho::where('id_BienThe', $ct->id_BienThe)->first();
                if ($tonKho) {
                    $tonKho->SoLuongTon += $ct->SoLuongMua;
                    $tonKho->SoLuongBan -= $ct->SoLuongMua;
                    $tonKho->NgayCapNhat = now();
                    $tonKho->save();
                }

                // Đồng bộ lại bảng biến thể
                $bienThe = Bienthesanpham::find($ct->id_BienThe);
                if ($bienThe) {
                    $bienThe->SoLuong += $ct->SoLuongMua;
                    $bienThe->SoLuongDaBan -= $ct->SoLuongMua;
                    $bienThe->save();
                }
            }
        }

        return redirect()->route('user.order')->with('error', 'Thanh toán thất bại. Mã lỗi: ' . $responseCode);
    }

}








}
