<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\ThuongHieu;
use App\Models\DanhMuc;
use App\Models\Sanpham;
use App\Models\Danhgia;
use App\Models\Bienthesanpham;
use Illuminate\Support\Facades\Log;


class ShopController extends Controller
{
    public function index(Request $request)
    {
        $thuonghieu = ThuongHieu::orderBy("Ten", 'ASC')->get();
        $danhmuc = DanhMuc::orderBy("Ten", "ASC")->get();

        // Subquery: lấy giá biến thể đầu tiên của mỗi sản phẩm
        $subquery = DB::table('bienthesanpham as bt')
            ->select('bt.Gia')
            ->whereColumn('bt.id_SanPham', 'sanpham.id')
            ->orderBy('bt.id', 'asc')
            ->limit(1);

        $search = $request->query("search");
        $q_brands = $request->query("thuonghieu", '');
        $q_categories = $request->query("danhmuc", '');
        $order = $request->query("order", -1);

        // Base query
        $productQuery = Sanpham::with(['bienthesanpham'])
            ->select('*')
            ->addSelect(['GiaBienTheDauTien' => $subquery]);

        // Tìm kiếm theo tên / thông số kỹ thuật
        if (strlen($search) > 0) {
            $productQuery->where(function ($query) use ($search) {
                $query->where('Ten', 'LIKE', '%' . $search . '%')
                    ->orWhere(function ($query) use ($search) {
                        $query->whereHas('thongsokythuat', function ($q) use ($search) {
                            $q->where('TenThongSo', 'LIKE', '%' . $search . '%')
                            ->orWhere('MoTaThongSo', 'LIKE', '%' . $search . '%');
                        });
                    });
            });
        }

        // Lọc theo thương hiệu
        if ($q_brands) {
            $brandsArray = explode(',', $q_brands);
            $productQuery->whereIn('id_ThuongHieu', $brandsArray);
        }

        // Lọc theo danh mục
        if ($q_categories) {
            $categoriesArray = explode(',', $q_categories);
            $productQuery->whereIn('id_DanhMuc', $categoriesArray);
        }

        // Sắp xếp theo lựa chọn người dùng
        switch ($order) {
            case 1:
                $productQuery->orderBy("created_at", "DESC");
                break;
            case 2:
                $productQuery->orderBy("created_at", "ASC");
                break;
            case 3:
                $productQuery->orderBy("GiaBienTheDauTien", "DESC"); // Giá cao -> thấp
                break;
            case 4:
                $productQuery->orderBy("GiaBienTheDauTien", "ASC"); // Giá thấp -> cao
                break;
            default:
                $productQuery->orderBy("created_at", "ASC");
                break;
        }

        // Phân trang
        $sanpham = $productQuery->where('TrangThai', 1)->with(['danhgia', 'danhmuc', 'firstImage', 'bienthesanpham'])->paginate(12)->withQueryString();
        foreach ($sanpham as $sp) 
        {
            if ($sp->danhgia && $sp->danhgia->count()) 
            {
                $sp->averageRating = round($sp->danhgia->avg('SoSao'), 1);
            } else {
                $sp->averageRating = 0;
            }
        }
        
        $user = Auth::user();
        $bientheChuaDanhGia = [];

        if ($user) 
        {
            foreach ($sanpham as $sp) 
            {
                $sp->canDanhGia = false;
                // Lấy các đơn hàng đã hoàn thành của user
                $donhangHoanThanh = DB::table('donhang')
                    ->where('id_NguoiMua', $user->id)
                    ->where('TrangThai', 6)
                    ->pluck('id');

                // Duyệt từng đơn hàng hoàn thành
                foreach ($donhangHoanThanh as $idDonHang) 
                {
                    // Lấy các biến thể đã mua trong đơn hàng này
                    $bientheDaMua = DB::table('chitietdonhang')
                        ->where('id_DonHang', $idDonHang)
                        ->where('id_SanPham', $sp->id)
                        ->whereNotNull('id_BienThe')
                        ->select('id_BienThe', DB::raw('SUM(SoLuongMua) as SoLuongMua'))
                        ->groupBy('id_BienThe')
                        ->get();

                    foreach ($bientheDaMua as $item) 
                    {
                        // Kiểm tra đã đánh giá trong đơn hàng này chưa
                        $daDanhGia = DanhGia::where([
                            ['id_NguoiBinhLuan', '=', $user->id],
                            ['id_SanPham', '=', $sp->id],
                            ['id_BienThe', '=', $item->id_BienThe],
                            ['id_DonHang', '=', $idDonHang],
                        ])->exists();

                        if (!$daDanhGia) 
                        {
                            $bt = Bienthesanpham::with(['mausac', 'dungluong'])->find($item->id_BienThe);
                            if ($bt) {
                                $bt->SoLuongMua = $item->SoLuongMua;
                                $bt->id_SanPham = $sp->id;
                                $bt->id_DonHang = $idDonHang; // để form đánh giá biết đánh cho đơn nào
                                $bientheChuaDanhGia[] = $bt;

                                $sp->canDanhGia = true;
                            }
                        }
                    }
                }
            }
        }
        return view('trangchinh.shop', compact('thuonghieu', 'danhmuc', 'sanpham', 'order','q_brands','q_categories'));
    }


    public function search(Request $request)
    {
        $query = $request->input('query');

        // Tìm kiếm với collation bin để so sánh chính xác
        $sanpham = Sanpham::where('TrangThai', 1)
        ->where('Ten', 'LIKE', '%' . $query . '%')
            ->take(10)
            ->get();

        $results = $sanpham->map(function ($sanpham) {
            return [
                'Ten' => $sanpham->Ten,
                'id' => $sanpham->id,
                'Gia' => $sanpham->Gia,
                'hinhanh' => $sanpham->firstImage ? asset('/' . $sanpham->firstImage->TenAnh) : asset('/default-image.jpg')
            ];
        });

        return response()->json($results);
    }
}