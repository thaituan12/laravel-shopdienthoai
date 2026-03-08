<?php

namespace App\Http\Controllers;

use App\Models\NhaCungCap;
use App\Models\Bienthesanpham;
use App\Models\Tonkho;
use App\Models\Phieunhap;
use App\Models\Chitietphieunhap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class TonkhoController extends Controller
{

    public function hienThiTonkho(Request $request)
    {
        $tatCaTonKho = Tonkho::all();
        foreach ($tatCaTonKho as $tonKho) {
            $soLuong = $tonKho->SoLuongTon;

            if ($soLuong == 0) {
                $tonKho->TrangThai = 'HẾT HÀNG';
            } elseif ($soLuong <= 10) {
                $tonKho->TrangThai = 'SẮP HẾT';
            } else {
                $tonKho->TrangThai = 'CÒN HÀNG';
            }

            $tonKho->save();
        }
        $keyword = $request->input('keyword');
        $query = Tonkho::with(['bienthe.sanpham', 'bienthe.mausac', 'bienthe.dungluong']);

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('id', 'LIKE', "%{$keyword}%")
                ->orWhere('TrangThai', 'LIKE', "%{$keyword}%")
                ->orWhereHas('bienthe.sanpham', function ($q2) use ($keyword) {
                    $q2->where('Ten', 'LIKE', "%{$keyword}%");
                })
                ->orWhereHas('bienthe.mausac', function ($q2) use ($keyword) {
                    $q2->where('TenMau', 'LIKE', "%{$keyword}%");
                })
                ->orWhereHas('bienthe.dungluong', function ($q2) use ($keyword) {
                    $q2->where('DungLuong', 'LIKE', "%{$keyword}%");
                });
            });
        }

        // Clone query để đếm trước khi phân trang
        $cloneQuery = clone $query;
        $tongSanPham = $cloneQuery->count();

        $soLuongSapHet = (clone $query)->where('TrangThai', 'Sắp hết')->count();
        $soLuongHetHang = (clone $query)->where('TrangThai', 'Hết hàng')->count();
        $tongSoLuongTon = (clone $query)->sum('SoLuongTon');

        $tonkho = $query->orderBy('SoLuongTon', 'ASC')->paginate(10)->withQueryString();

        return view('admin.kho.listtonkho', [
            'tonkho' => $tonkho,
            'keyword' => $keyword,
            'tongSanPham' => $tongSanPham,
            'soLuongSapHet' => $soLuongSapHet,
            'soLuongHetHang' => $soLuongHetHang,
            'tongSoLuongTon' => $tongSoLuongTon
        ]);
    }

    public function hienThiPhieuNhap(Request $request)
    {
        $keyword = $request->input('keyword');
        $query = Phieunhap::with('nguoinhap'); 

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('id', 'LIKE', "%{$keyword}%")
                ->orWhereHas('nguoinhap', function ($subQuery) use ($keyword) {
                    $subQuery->where('HoTen', 'LIKE', "%{$keyword}%");
                });
            });
        }
        $tongphieunhap = $query->count();
        $phieunhap = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();
        return view('admin.kho.listphieunhap', [
            'phieunhap' => $phieunhap,
            'keyword' => $keyword,
            'tongphieunhap'=>$tongphieunhap
        ]);
    }

    public function trangTaoPhieuNhap()
    {
        $nhacungcap = Nhacungcap::all();
        $bienthe = Bienthesanpham::with(['sanpham', 'mausac', 'dungluong'])->get();
        return view('admin.kho.taophieunhap', compact('nhacungcap', 'bienthe'));
    }

    public function taoPhieuNhap(Request $request)
    {
        $request->validate([
            'id_NhaCungCap' => 'required|exists:nhacungcap,id',
            'ThoiGianNhap' => 'required|date',
            'id_BienThe.*' => 'required|exists:bienthesanpham,id',
            'SoLuongNhap.*' => 'required|integer|min:1',
            'DonGiaNhap.*' => 'required|numeric|min:0',
        ], [
            'id_BienThe.*.required' => 'Vui lòng chọn biến thể.',
            'SoLuongNhap.*.required' => 'Vui lòng nhập số lượng.',
            'DonGiaNhap.*.required' => 'Vui lòng nhập đơn giá nhập.',
        ]);

        $phieuNhap = Phieunhap::create([
            'id_NguoiNhap' => Auth::id(),
            'ThoiGianNhap' => $request->ThoiGianNhap,
            'GhiChu' => $request->GhiChu,
            'id_NhaCungCap' => $request->id_NhaCungCap
        ]);

        $bienTheIds = $request->id_BienThe;
        $soLuongNhaps = $request->SoLuongNhap;
        $donGiaNhaps = $request->DonGiaNhap;

        foreach ($bienTheIds as $index => $idBienThe) {
            $soLuong = $soLuongNhaps[$index];
            $donGia = $donGiaNhaps[$index];
            Chitietphieunhap::create([
                'id_PhieuNhap' => $phieuNhap->id,
                'id_BienThe' => $idBienThe,
                'SoLuongNhap' => $soLuong,
                'DonGiaNhap' => $donGia,
            ]);

            $tonKho = Tonkho::firstOrNew(['id_BienThe' => $idBienThe]);
            $tonKho->SoLuongTon = ($tonKho->SoLuongTon ?? 0) + $soLuong;
            $tonKho->NgayCapNhat = now();

            if ($tonKho->SoLuongTon == 0) {
                $tonKho->TrangThai = 'HÊT HÀNG';
            } elseif ($tonKho->SoLuongTon <= 10) {
                $tonKho->TrangThai = 'SẮP HẾT';
            } else {
                $tonKho->TrangThai = 'CÒN HÀNG';
            }
            $tonKho->save();

            Bienthesanpham::where('id', $idBienThe)->update([
                'SoLuong' => $tonKho->SoLuongTon
            ]);
        }
        return redirect()->route('listtonkho')->with('success', 'Tạo phiếu nhập thành công.');
    }

    public function chiTietPhieuNhap($id)
    {
        $chitietphieunhap = Chitietphieunhap::with(['bienthe.sanpham', 'bienthe.mausac', 'bienthe.dungluong'])
            ->where('id_PhieuNhap', $id)
            ->get();
        $phieunhap = Phieunhap::with(['nguoinhap', 'nhacungcap'])->findOrFail($id);

        $tongtien = 0;
        foreach ($chitietphieunhap as $item) 
        {
            $tongtien += $item->SoLuongNhap * $item->DonGiaNhap;
        }
        
        return view('admin.kho.chitietphieunhap', [
            'phieunhap' => $phieunhap,
            'chitietphieunhap' => $chitietphieunhap,
            'tongtien' => $tongtien,
        ]);
    }

    public function timKiem(Request $request)
    {
        $query = $request->input('query');

        $bienthe = Bienthesanpham::with(['sanpham', 'mausac', 'dungluong'])
            ->whereHas('sanpham', function ($q) use ($query) {
                $q->where('Ten', 'LIKE', "%$query%");
            })
            ->orWhereHas('mausac', function ($q) use ($query) {
                $q->where('TenMau', 'LIKE', "%$query%");
            })
            ->orWhereHas('dungluong', function ($q) use ($query) {
                $q->where('DungLuong', 'LIKE', "%$query%");
            })
            ->get();

        return response()->json($bienthe);
    }
}