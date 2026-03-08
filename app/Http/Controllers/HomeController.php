<?php

namespace App\Http\Controllers;

use App\Models\Bienthesanpham;
use App\Models\ThuongHieu;
use App\Models\DanhMuc;
use App\Models\Donhang;
use App\Models\Sanpham;
use Illuminate\Http\Request;
use App\Models\Danhgia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $thuonghieu = ThuongHieu::all();

        // Sản phẩm mới (TrangThai = 1)
        $sanpham = Sanpham::with(['firstImage', 'bienthesanpham'])
            ->where('TrangThai', 1)
            ->withAvg('danhgia as averageRating', 'SoSao')
            ->withCount('danhgia')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        foreach ($sanpham as $sp) {
            $sp->bienTheDauTien = $sp->bienthesanpham->first();
        }

        // Sản phẩm nổi bật (TrangThai = 1)
        $sanphamnoibat = Sanpham::with(['firstImage', 'bienthesanpham', 'danhgia'])
            ->where('TrangThai', 1)
            ->withCount('danhgia')
            ->orderBy('danhgia_count', 'desc')
            ->take(7)
            ->get();

        foreach ($sanphamnoibat as $sp) {
            $sp->bienTheDauTien = $sp->bienthesanpham->first();
            $sp->averageRating = $sp->danhgia->count() > 0
                ? round($sp->danhgia->avg('SoSao'), 1)
                : 0;
        }

        // Xử lý sản phẩm đã xem
        $sanphamdaxem = session()->get('viewed_products', []);
        $sanphamdaxem = array_unique(array_filter($sanphamdaxem)); // Xóa trùng và null

        $sanphamDaXemFinal = collect(); // Mặc định rỗng
        if (!empty($sanphamdaxem)) {
            // Lọc lại những ID thực sự đang hoạt động
            $validIds = Sanpham::where('TrangThai', 1)
                ->whereIn('id', $sanphamdaxem)
                ->pluck('id')
                ->toArray();

            // Cập nhật lại session đã lọc
            session()->put('viewed_products', $validIds);

            // Nếu có sản phẩm hợp lệ
            if (!empty($validIds)) {
                $sortedViewedProducts = array_reverse($validIds);
                $sanphamDaXemFinal = Sanpham::with(['danhgia', 'bienthesanpham'])
                    ->whereIn('id', $sortedViewedProducts)
                    ->orderByRaw('FIELD(id, ' . implode(',', $sortedViewedProducts) . ')')
                    ->get();

                foreach ($sanphamDaXemFinal as $sp) {
                    $sp->averageRating = $sp->danhgia->avg('SoSao');
                    $sp->bienTheDauTien = $sp->bienthesanpham->first();
                }
            }
        }

        return view('trangchinh/home', [
            'thuonghieu' => $thuonghieu,
            'sanpham' => $sanpham,
            'sanphamnoibat' => $sanphamnoibat,
            'sanphamdaxem' => $sanphamDaXemFinal
        ]);
    }


    public function chiTietSanPham($id)
    {
        $sanpham = Sanpham::find($id);
        $bienthe = Bienthesanpham::with('mausac', 'dungluong')
            ->where('id_SanPham', $sanpham->id)
            ->get();

        $hinhanh = $sanpham->hinhanh;
        $thongso = $sanpham->thongsokythuat;
        $danhgia = $sanpham->danhgia()->with(['user', 'bienthe.mausac', 'bienthe.dungluong', 'bienthe.sanpham'])->get();

        $averageRating = $danhgia->avg('SoSao');
        $ratingCounts = [
            5 => $danhgia->where('SoSao', 5)->count(),
            4 => $danhgia->where('SoSao', 4)->count(),
            3 => $danhgia->where('SoSao', 3)->count(),
            2 => $danhgia->where('SoSao', 2)->count(),
            1 => $danhgia->where('SoSao', 1)->count(),
        ];

        $id = $sanpham->id;

        $sanphamdaxem = session()->get('viewed_products', []);
        if (!in_array($id, $sanphamdaxem)) {
            $sanphamdaxem[] = $id;
            if (count($sanphamdaxem) > 10) {
                array_shift($sanphamdaxem);
            }
            session()->put('viewed_products', $sanphamdaxem);
        }

        $parentCategoryId = $sanpham->danhmuc->id_DanhMucCha;
        $danhmuc = DanhMuc::where('id_DanhMucCha', $parentCategoryId)->pluck('id');

        $bientheDaMua = collect();
        $user = Auth::user();
        $bientheChuaDanhGia = collect();
        if ($user) {
            $bientheDaMua = DB::table('chitietdonhang')
        ->join('bienthesanpham', 'chitietdonhang.id_BienThe', '=', 'bienthesanpham.id')
        ->where('bienthesanpham.id_SanPham', $sanpham->id)
        ->whereIn('chitietdonhang.id_DonHang', function ($q) use ($user) {
            $q->select('id')
                ->from('donhang')
                ->where('id_NguoiMua', $user->id)
                ->where('TrangThai', 6);
        })
        ->select(
            'chitietdonhang.id_DonHang',
            'chitietdonhang.id_BienThe',
            'chitietdonhang.SoLuongMua'
        )
        ->get();

         foreach ($bientheDaMua as $item) 
        {
            $daDanhGia = DanhGia::where([
            ['id_SanPham', '=', $sanpham->id],
            ['id_BienThe', '=', $item->id_BienThe],
            ['id_NguoiBinhLuan', '=', $user->id],
            ['id_DonHang', '=', $item->id_DonHang],
        ])->exists();

            if (!$daDanhGia) {
                $bt = Bienthesanpham::with(['mausac', 'dungluong'])->find($item->id_BienThe);
                if ($bt) 
                {
                    $bt->SoLuongMua = $item->SoLuongMua;
                    $bt->id_SanPham = $sanpham->id;
                    $bt->id_DonHang = $item->id_DonHang; // mới
                    $bt->TenSanPham = $sanpham->Ten;
                    $bientheChuaDanhGia->push($bt);
                }
            }
        }
        
        }
        $bienTheMacDinh = $bienthe->first();
        return view('trangchinh/chitietsanpham', compact(
            'sanpham', 'hinhanh', 'thongso', 'danhgia', 'averageRating',
            'ratingCounts', 'bienthe', 'bientheDaMua', 'bientheChuaDanhGia','bienTheMacDinh'
        ));
    }

    public function index_auth()
    {
        $sanphamdaxem = collect();
        $thuonghieu = ThuongHieu::all();

        // Sản phẩm mới
        $sanpham = Sanpham::with(['firstImage', 'bienthesanpham'])
            ->withAvg('danhgia as averageRating', 'SoSao')
            ->withCount('danhgia')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // Gắn biến thể đầu tiên cho mỗi sản phẩm
        foreach ($sanpham as $sp) {
            $sp->bienTheDauTien = $sp->bienthesanpham->first();
        }

            // Sản phẩm nổi bật
        $sanphamnoibat = Sanpham::with(['firstImage', 'bienthesanpham', 'danhgia'])
            ->withCount('danhgia')
            ->orderBy('danhgia_count', 'desc')
            ->take(7)
            ->get();

        foreach ($sanphamnoibat as $sp) {
            $sp->bienTheDauTien = $sp->bienthesanpham->first();

            // Gán averageRating an toàn (kể cả không có đánh giá)
            $sp->averageRating = $sp->danhgia->count() > 0
                ? round($sp->danhgia->avg('SoSao'), 1)
                : 0;
        }

        // Sản phẩm đã xem (nếu có)
        $sanphamdaxem = session()->get('viewed_products', []);
        if (!empty($sanphamdaxem)) {
            $sanphams = Sanpham::whereIn('id', $sanphamdaxem)->get();
            if ($sanphams->isNotEmpty()) {
                $danhmucCounts = array_count_values($sanphams->pluck('id_DanhMuc')->toArray());
                $nhasanxuatCounts = array_count_values($sanphams->pluck('id_ThuongHieu')->toArray());
                arsort($danhmucCounts);
                $mostCommonDanhmucIds = array_slice(array_keys($danhmucCounts), 0, 2);

                $mostCommonNhasanxuatId = array_search(max($nhasanxuatCounts), $nhasanxuatCounts);
                $giaTrungBinh = $sanphams->avg('Gia');

                $sortedViewedProducts = array_reverse($sanphamdaxem);
                $sanphamdaxem = SanPham::with(['danhgia', 'bienthesanpham'])
                    ->whereIn('id', $sortedViewedProducts)
                    ->orderByRaw('FIELD(id, ' . implode(',', $sortedViewedProducts) . ')')
                    ->get();

                foreach ($sanphamdaxem as $sp) {
                    $sp->averageRating = $sp->danhgia->avg('SoSao');
                    $sp->bienTheDauTien = $sp->bienthesanpham->first();
                }
            }
        }
        $user = Auth::user();
        if ($user) {
            $this->ganCanDanhGia($user, $sanpham);
            $this->ganCanDanhGia($user, $sanphamnoibat);
            $this->ganCanDanhGia($user, $sanphamdaxem);
        }
        

        return view('trangchinh/home', compact('thuonghieu','sanpham','sanphamdaxem','sanphamnoibat'));
    }

    private function ganCanDanhGia($user, $danhSachSanPham)
    {
        foreach ($danhSachSanPham as $sp) {
            $sp->canDanhGia = false;
            $donhangHoanThanh = Donhang::where('id_NguoiMua', $user->id)
            ->where('TrangThai', '6')
            ->pluck('id');
            foreach ($donhangHoanThanh as $idDonHang) {
                $bientheDaMua = DB::table('chitietdonhang')
                    ->where('id_DonHang', $idDonHang)
                    ->where('id_SanPham', $sp->id)
                    ->whereNotNull('id_BienThe')
                    ->select('id_BienThe')
                    ->groupBy('id_BienThe')
                    ->get();

                foreach ($bientheDaMua as $item) {
                    $daDanhGia = DanhGia::where([
                        ['id_NguoiBinhLuan', '=', $user->id],
                        ['id_SanPham', '=', $sp->id],
                        ['id_BienThe', '=', $item->id_BienThe],
                        ['id_DonHang', '=', $idDonHang],
                    ])->exists();

                    if (!$daDanhGia) {
                        $sp->canDanhGia = true;
                        break 2; // Có 1 biến thể trong 1 đơn chưa đánh giá là đủ
                    }
                }
            }
        }
    }



    public function taoDanhGia(Request $request)
    {
        $request->validate([
            'id_SanPham'   => 'required|exists:sanpham,id',
            'id_BienThe'   => 'required|exists:bienthesanpham,id',
            'id_DonHang'   => 'required|exists:donhang,id',
            'SoSao'        => 'required|integer|between:1,5',
            'BinhLuan'     => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $idSanPham = $request->id_SanPham;
        $idBienThe = $request->id_BienThe;
        $idDonHang = $request->id_DonHang;

        // Kiểm tra đã mua biến thể này trong đơn hàng cụ thể
        $daMua = DB::table('chitietdonhang')
            ->join('donhang', 'chitietdonhang.id_DonHang', '=', 'donhang.id')
            ->where('donhang.id', $idDonHang)
            ->where('donhang.id_NguoiMua', $user->id)
            ->where('donhang.TrangThai', 6)
            ->where('chitietdonhang.id_BienThe', $idBienThe)
            ->exists();

        if (!$daMua) {
            return back()->with('message_danhgia', 'Bạn chưa mua biến thể này trong đơn hàng này hoặc đơn chưa hoàn thành.');
        }

    
        $daDanhGia = DanhGia::where([
            ['id_SanPham', '=', $idSanPham],
            ['id_BienThe', '=', $idBienThe],
            ['id_NguoiBinhLuan', '=', $user->id],
            ['id_DonHang', '=', $idDonHang],
        ])->exists();

        if ($daDanhGia) {
            return back()->with('message_danhgia', 'Bạn đã đánh giá biến thể này trong đơn hàng này.');
        }

        
        DanhGia::create([
            'id_SanPham'=> $idSanPham,
            'id_BienThe'=> $idBienThe,
            'id_DonHang'=> $idDonHang,
            'id_NguoiBinhLuan'=> $user->id,
            'SoSao'=> $request->SoSao,
            'BinhLuan'=> $request->BinhLuan,
        ]);

        return back()->with('message_danhgia', 'Đánh giá của bạn đã được lưu.');
    }


}
