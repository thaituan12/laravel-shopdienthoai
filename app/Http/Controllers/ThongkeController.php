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

class ThongkeController extends Controller
{
    public function thongKeTheoThang(Request $request)
    {
        $selectedMonth = $request->input('month') ?? Carbon::now()->month;
        $selectedYear = $request->input('year') ?? Carbon::now()->year;

        // Lọc đơn hàng theo tháng & năm đã chọn
        $ordersInMonth = Donhang::whereMonth('updated_at', $selectedMonth)
            ->whereYear('updated_at', $selectedYear);

        // Doanh thu trong tháng được chọn (trạng thái hoàn thành)
        $doanhthuthang = (clone $ordersInMonth)
            ->where('TrangThai', 6)
            ->sum('TongSoTien');

        $tongsanpham = DB::table('chitietdonhang')
        ->join('donhang', 'chitietdonhang.id_DonHang', '=', 'donhang.id')
        ->where('donhang.TrangThai', 6)
        ->whereMonth('donhang.updated_at', $selectedMonth)
        ->whereYear('donhang.updated_at', $selectedYear)
        ->sum('chitietdonhang.SoLuongMua');

        $tongsodonhangtrongthang = (clone $ordersInMonth)->count();
        $tongdonhangdahuy = (clone $ordersInMonth)->whereIn('TrangThai', [0, 2])->count();
        $tongdonhangchoxacnhan = (clone $ordersInMonth)->where('TrangThai', 1)->count();
        $tongdonhangdanggiao = (clone $ordersInMonth)->where('TrangThai', 5)->count();
        $tongdonhangdahoanthanh = (clone $ordersInMonth)->where('TrangThai', 6)->count();
        $tongdonhangdahoantra = (clone $ordersInMonth)->where('TrangThai', 7)->count();

        // Tổng doanh thu toàn thời gian (không phụ thuộc tháng)
        $tongdoanhthu = Donhang::where('TrangThai', 6)->sum('TongSoTien');

        // Thống kê top 10 sản phẩm bán chạy (gộp các biến thể)
        $sanPhamBanChay = DB::table('chitietdonhang as ct')
        ->join('donhang as dh', 'ct.id_DonHang', '=', 'dh.id')
        ->join('bienthesanpham as bt', 'ct.id_BienThe', '=', 'bt.id')
        ->join('sanpham as sp', 'bt.id_SanPham', '=', 'sp.id')
        ->select(
            'sp.id',
            'sp.Ten',
            DB::raw('SUM(ct.SoLuongMua) as TongSoLuong'),
            DB::raw('SUM(ct.SoLuongMua * ct.TongTien) as TongTien')
        )
        ->where('dh.TrangThai', 6) // chỉ lấy đơn đã hoàn thành
        ->whereMonth('dh.updated_at', $selectedMonth)
        ->whereYear('dh.updated_at', $selectedYear)
        ->groupBy('sp.id', 'sp.Ten')
        ->orderByDesc('TongSoLuong')
        ->limit(10)
        ->get();

        return view('admin.doanhthu.thongke', compact(
            'doanhthuthang', 'tongdoanhthu', 'tongdonhangdahuy',
            'tongdonhangchoxacnhan', 'tongdonhangdanggiao',
            'tongdonhangdahoanthanh', 'tongdonhangdahoantra',
            'selectedMonth', 'selectedYear','tongsodonhangtrongthang','tongsanpham','sanPhamBanChay'
        ));
    }

    public function sanphamChiTiet($id, Request $request)
    {
        $selectedMonth = $request->query('month');
        $selectedYear = $request->query('year');

        $bientheDaBan = DB::table('chitietdonhang as ct')
            ->join('donhang as dh', 'ct.id_DonHang', '=', 'dh.id')
            ->join('bienthesanpham as bt', 'ct.id_BienThe', '=', 'bt.id')
            ->join('sanpham as sp', 'bt.id_SanPham', '=', 'sp.id')
            ->join('mausac as ms', 'bt.id_MauSac', '=', 'ms.id')
            ->join('dungluong as dl', 'bt.id_DungLuong', '=', 'dl.id')
            ->select(
                'ms.TenMau as MauSac',
                'dl.DungLuong',
                'bt.Gia',
                DB::raw('SUM(ct.SoLuongMua) as TongSoLuong'),
                DB::raw('SUM(ct.SoLuongMua * ct.TongTien) as TongTien')
            )
            ->where('sp.id', $id)
            ->where('dh.TrangThai', 6)
            ->whereMonth('dh.updated_at', $selectedMonth)
            ->whereYear('dh.updated_at', $selectedYear)
            ->groupBy('bt.id', 'ms.TenMau', 'dl.DungLuong','bt.Gia') 
            ->get();

        $tenSanPham = DB::table('sanpham')->where('id', $id)->value('Ten');

        return view('admin.doanhthu.bienthe_chitiet', compact(
            'bientheDaBan', 'tenSanPham', 'selectedMonth', 'selectedYear'
        ));
    }

    public function thongKeTheoNgay(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        if (!$fromDate || !$toDate) {
            return redirect()->back()->with('error', 'Vui lòng chọn khoảng ngày cần thống kê.');
        }

        // Lọc đơn hàng theo khoảng thời gian
        $ordersInRange = Donhang::whereDate('updated_at', '>=', $fromDate)
            ->whereDate('updated_at', '<=', $toDate);

        // Doanh thu trong khoảng thời gian
        $doanhthuthang = (clone $ordersInRange)
            ->where('TrangThai', 6)
            ->sum('TongSoTien');

        $tongsanpham = DB::table('chitietdonhang')
            ->join('donhang', 'chitietdonhang.id_DonHang', '=', 'donhang.id')
            ->where('donhang.TrangThai', 6)
            ->whereDate('donhang.updated_at', '>=', $fromDate)
            ->whereDate('donhang.updated_at', '<=', $toDate)
            ->sum('chitietdonhang.SoLuongMua');

        $tongsodonhangtrongthang = (clone $ordersInRange)->count();
        $tongdonhangdahuy = (clone $ordersInRange)->whereIn('TrangThai', [0, 2])->count();
        $tongdonhangchoxacnhan = (clone $ordersInRange)->where('TrangThai', 1)->count();
        $tongdonhangdanggiao = (clone $ordersInRange)->where('TrangThai', 5)->count();
        $tongdonhangdahoanthanh = (clone $ordersInRange)->where('TrangThai', 6)->count();
        $tongdonhangdahoantra = (clone $ordersInRange)->where('TrangThai', 7)->count();

        $tongdoanhthu = Donhang::where('TrangThai', 6)->sum('TongSoTien');

        $sanPhamBanChay = DB::table('chitietdonhang as ct')
            ->join('donhang as dh', 'ct.id_DonHang', '=', 'dh.id')
            ->join('bienthesanpham as bt', 'ct.id_BienThe', '=', 'bt.id')
            ->join('sanpham as sp', 'bt.id_SanPham', '=', 'sp.id')
            ->select(
                'sp.id',
                'sp.Ten',
                DB::raw('SUM(ct.SoLuongMua) as TongSoLuong'),
                DB::raw('SUM(ct.SoLuongMua * ct.TongTien) as TongTien')
            )
            ->where('dh.TrangThai', 6)
            ->whereDate('dh.updated_at', '>=', $fromDate)
            ->whereDate('dh.updated_at', '<=', $toDate)
            ->groupBy('sp.id', 'sp.Ten',)
            ->orderByDesc('TongSoLuong')
            ->limit(10)
            ->get();

        return view('admin.doanhthu.thongke', compact(
            'doanhthuthang', 'tongdoanhthu', 'tongdonhangdahuy',
            'tongdonhangchoxacnhan', 'tongdonhangdanggiao',
            'tongdonhangdahoanthanh', 'tongdonhangdahoantra',
            'fromDate', 'toDate', 'tongsodonhangtrongthang',
            'tongsanpham', 'sanPhamBanChay'
        ));
    }

    public function sanphamChiTietTheoNgay($id, Request $request)
    {
        $fromDate = $request->query('from_date');
        $toDate = $request->query('to_date');

        $bientheDaBan = DB::table('chitietdonhang as ct')
            ->join('donhang as dh', 'ct.id_DonHang', '=', 'dh.id')
            ->join('bienthesanpham as bt', 'ct.id_BienThe', '=', 'bt.id')
            ->join('sanpham as sp', 'bt.id_SanPham', '=', 'sp.id')
            ->join('mausac as ms', 'bt.id_MauSac', '=', 'ms.id')
            ->join('dungluong as dl', 'bt.id_DungLuong', '=', 'dl.id')
            ->select(
                'ms.TenMau as MauSac',
                'dl.DungLuong',
                'bt.Gia',
                DB::raw('SUM(ct.SoLuongMua) as TongSoLuong'),
                DB::raw('SUM(ct.SoLuongMua * ct.TongTien) as TongTien')
            )
            ->where('sp.id', $id)
            ->where('dh.TrangThai', 6)
            ->whereBetween('dh.updated_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59'])
            ->groupBy('bt.id', 'ms.TenMau', 'dl.DungLuong','bt.Gia')
            ->get();

        $tenSanPham = DB::table('sanpham')->where('id', $id)->value('Ten');

        return view('admin.doanhthu.bienthe_chitiet', compact(
            'bientheDaBan', 'tenSanPham', 'fromDate', 'toDate'
        ));
    }
}