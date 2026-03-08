<?php

namespace App\Http\Controllers;

use App\Models\Sanpham;
use App\Models\DanhMuc;
use App\Models\Hinhanh;
use App\Models\ThuongHieu;
use App\Models\Thongsokythuat;

use Illuminate\Http\Request;

class SanphamController extends Controller
{
    // HIỂM THỊ SẢN PHẨM
   public function hienThiSanPham(Request $request)
    {
        $keyword = $request->input('keyword');

        $query = Sanpham::with('danhmuc', 'thuonghieu', 'nhacungcap');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('id', 'LIKE', "%{$keyword}%")
                ->orWhere('Ten', 'LIKE', "%{$keyword}%");
            });
        }
        $tongSanPham = $query->count();
        $sanpham = $query->paginate(3)->withQueryString(); // 10 sản phẩm mỗi trang

        return view('admin.sanpham.listsanpham', ['sanpham' => $sanpham, 'keyword' => $keyword,'tongSanPham' => $tongSanPham]);
    }


    // TRANG THÊM SẢN PHẨM
     public function trangThemSanPham()
    {
        $danhmuc =  DanhMuc::all();
        $thuonghieu = ThuongHieu::all();
        return view('admin.sanpham.themsanpham', compact('danhmuc', 'thuonghieu'));
    }

    // TẠO SẢN PHẨM MỚI
     public function taoSanPham(Request $request)
    {
        $messages = [
            'Ten.required' => 'Tên sản phẩm không được bỏ trống.',
            'Ten.unique' => 'Tên sản phẩm đã bị trùng, vui lòng chọn tên khác.',
            'MoTa.string' => 'Mô tả phải là chuỗi ký tự.',
            'id_DanhMuc.required' => 'Danh mục không được bỏ trống.',
            'hinhanh.required' => 'Bạn phải chọn ít nhất một hình ảnh.',
            'hinhanh.array' => 'Hình ảnh phải ở dạng mảng.',
            'hinhanh.max' => 'Chỉ được chọn tối đa 4 hình ảnh.',
            'hinhanh.*.required' => 'Mỗi hình ảnh không được bỏ trống.',
            'hinhanh.*.image' => 'Mỗi file phải là hình ảnh.',
            'hinhanh.*.mimes' => 'Hình ảnh phải có định dạng jpeg, png, jpg, gif hoặc svg.',
            'hinhanh.*.max' => 'Kích thước hình ảnh không được vượt quá 2MB.',
        ];

        $data = $request->validate([
        'Ten' => 'required|string|max:255|unique:sanpham,Ten',
        'MoTa' => 'nullable|string',
        'id_DanhMuc' => 'required|exists:danhmuc,id',
        'id_ThuongHieu' => 'required|exists:thuonghieu,id',
        'hinhanh' => 'required|array|max:4',
        'hinhanh.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], $messages);

        $sanpham = Sanpham::create([
            'Ten' => $data['Ten'],
            'MoTa' => $data['MoTa'],
            'id_DanhMuc' => $data['id_DanhMuc'],
            'id_ThuongHieu' => $data['id_ThuongHieu'],
            'TrangThai' => 0, // Mặc định trạng thái là ẩn
        ]);

        $get_img = $request->file('hinhanh');
        if ($get_img) {
            foreach ($get_img as $image) {
                $get_name = $image->getClientOriginalName();
                $name_image = current(explode('.', $get_name));
                $new_image = 'product_images/' . $name_image . rand(0, 99) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('product_images'), $new_image);
                $img = new Hinhanh();
                $img->id_SanPham = $sanpham->id;
                $img->TenAnh = $new_image;
                $img->save();
            }
        }

       
        return redirect()->route('listsanpham')->with('success', 'Thêm sản phẩm mới thành công!');
    }

   // TRANG SỬA SẢN PHẨM
     public function suaSanPham($id)
    {
        $danhmuc = DanhMuc::all();
        $thuonghieu = ThuongHieu::all();
        $sanpham = Sanpham::findOrFail($id);
        

        return view('admin.sanpham.suasanpham', compact('sanpham', 'danhmuc', 'thuonghieu', ));
    }

    // CẬP NHẬT SẢN PHẨM
    public function capNhatSanPham(Request $request, $id)
    {
        $messages = [
            'Ten.required' => 'Tên sản phẩm không được bỏ trống.',
            'Ten.unique' => 'Tên sản phẩm đã bị trùng, vui lòng chọn tên khác.',
            'MoTa.string' => 'Mô tả phải là chuỗi ký tự.',
            'id_DanhMuc.required' => 'Danh mục không được bỏ trống.',
            'id_DanhMuc.exists' => 'Danh mục không hợp lệ.',
            'id_ThuongHieu.required' => 'Thương hiệu không được bỏ trống.',
            'id_ThuongHieu.exists' => 'Thương hiệu không hợp lệ.',
        ];
       
        $request->validate([
            'Ten' => 'required|string|max:255|unique:sanpham,Ten,' . $id,
            'MoTa' => 'nullable|string',
            'id_DanhMuc' => 'required|exists:danhmuc,id',
            'id_ThuongHieu' => 'required|exists:thuonghieu,id',
        ], $messages);

        $sanpham = Sanpham::findOrFail($id);

         $sanpham->Ten = $request->input('Ten');
         $sanpham->MoTa = $request->input('MoTa');
         $sanpham->id_DanhMuc = $request->input('id_DanhMuc');
         $sanpham->id_ThuongHieu = $request->input('id_ThuongHieu');
         $sanpham->save();

        return redirect()->route('listsanpham')->with('success', 'Sản phẩm đã được cập nhật thành công!');
    }

    public function capNhatTrangThai(Request $request, $id)
    {
        $sanpham = Sanpham::findOrFail($id);
        $sanpham->TrangThai = $request->input('TrangThai');
        $sanpham->save();

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công!');
    }

    // XÓA SẢN PHẨM
    public function xoaSanPham($id)
    {
        $sanpham = Sanpham::findOrFail($id);
        $donhang = $sanpham->chitietdonhang()->exists();
        
        if ($donhang) 
        {
            return redirect()->back()->with('error', 'Sản phẩm đã có trong đơn hàng. Không thể xóa.');
        }
        if ($sanpham->bienthesanpham()->exists()) {
            return redirect()->back()->with('error', 'Sản phẩm này đã có biến thể không thể xóa.');
        }
        $sanpham->delete();
        return redirect()->route('listsanpham')->with('success', 'Xóa sản phẩm thành công!');
    }


    // HIỂN THỊ ẢNH SẢN PHẨM
     public function hienThiAnhSanPham($id)
    {
        $sanpham = Sanpham::with('hinhanh')->findOrFail($id);
        $hinhanh = $sanpham->hinhanh;
        return view('admin.sanpham.listhinhanh', compact('sanpham', 'hinhanh'));
    }

    // TRANG THÊM ẢNH SẢN PHẨM
     public function trangThemAnh($id)
    {
        $sanpham = Sanpham::findOrFail($id);
        return view('admin.sanpham.themhinhanh', compact('sanpham',));
    }

    // TẠO ẢNH SẢN PHẨM
     public function taoAnh(Request $request)
    {
        $messages = [
            'hinhanh.required' => 'Vui lòng chọn ít nhất một hình ảnh.',
            'hinhanh.array' => 'Hình ảnh phải ở dạng mảng.',
            'hinhanh.max' => 'Chỉ được chọn tối đa 4 hình ảnh.',
            'hinhanh.*.required' => 'Từng hình ảnh không được bỏ trống.',
            'hinhanh.*.image' => 'Từng tệp phải là hình ảnh.',
            'hinhanh.*.mimes' => 'Từng hình ảnh phải có định dạng: jpeg, png, jpg, gif, svg.',
            'hinhanh.*.max' => 'Từng hình ảnh không được vượt quá 2MB.',
        ];
         $data = $request->validate([

            'id_SanPham' => 'required|exists:sanpham,id',
            'hinhanh' => 'required|array|max:4',
            'hinhanh.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

        ], $messages);
       
        $get_img = $request->file('hinhanh');
        if ($get_img) {
            foreach ($get_img as $image) {
                $get_name = $image->getClientOriginalName();
                $name_image = current(explode('.', $get_name));
                $new_image = 'product_images/' . $name_image . rand(0, 99) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('product_images'), $new_image);
                $img = new Hinhanh();
                $img->id_SanPham = $data['id_SanPham'];
                $img->TenAnh = $new_image;
                $img->save();
            }
        }
        return redirect()->route('listanh', ['id' => $request->input('id_SanPham')])
            ->with('success', 'Thêm ảnh sản phẩm thành công.');
    }

    // TRANG SỬA ẢNH SẢN PHẨM
     public function trangSuaAnh($id)
    {
        $hinhanh = Hinhanh::findOrFail($id);
        return view('admin.sanpham.suahinhanh', compact('hinhanh'));
    }
    // CẬP NHẬT ẢNH SẢN PHẨM
     public function capNhatAnh(Request $request, $id)
    {
        $messages = [
            'TenAnh.required' => 'Vui lòng chọn hình ảnh.',
            'TenAnh.image' => 'Tệp phải là hình ảnh.',
            'TenAnh.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif, svg.',
            'TenAnh.max' => 'Kích thước hình ảnh không được vượt quá 2MB.',
        ];
        $request->validate([
            'TenAnh' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], $messages);

        $hinhanh = Hinhanh::findOrFail($id);
        $i = Hinhanh::where('id', $id)->first();
        $sanpham = Sanpham::where('id', $i->id_SanPham)->first();

        if ($request->hasFile('TenAnh')) {
            $file = $request->file('TenAnh');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('product_images'), $filename);

            // Delete old image
            if ($hinhanh->TenAnh) {
                $oldImagePath = public_path($hinhanh->TenAnh);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $hinhanh->TenAnh = 'product_images/' . $filename;
        }

        $hinhanh->save();

        return redirect()->route('listanh', ['id' => $sanpham->id])
            ->with('success', 'Cập nhật ảnh sản phẩm thành công.');
    }

    // XÓA ẢNH SẢN PHẨM
     public function xoaAnh($id)
    {
        $hinhanh = Hinhanh::findOrFail($id);
        $i = Hinhanh::where('id', $id)->first();
        $sanpham = Sanpham::where('id', $i->id_SanPham)->first();

        // Delete image file
        if ($hinhanh->TenAnh) {
            $imagePath = public_path($hinhanh->TenAnh);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $hinhanh->delete();

        return redirect()->route('listanh', ['id' => $sanpham->id])
            ->with('success', 'Xóa ảnh sản phẩm thành công.');
    } 
}
