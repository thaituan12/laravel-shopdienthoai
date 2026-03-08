<?php

namespace App\Http\Controllers;


use App\Models\DanhMuc;
use Illuminate\Http\Request;

class DanhmucController extends Controller
{

    //HIỂN THỊ DANH MỤC
    public function hienThiDanhMuc(Request $request)
    {
        $keyword = $request->input('keyword');

        if ($keyword) {
            $danhmuc = Danhmuc::where('id', 'LIKE', "%{$keyword}%")
                ->orWhere('Ten', 'LIKE', "%{$keyword}%")
                ->orWhere('MoTa', 'LIKE', "%{$keyword}%")
                ->get();
        } else {
            $danhmuc = DanhMuc::all();
        }

        return view('admin.danhmuc.listdanhmuc', ['danhmuc' => $danhmuc, 'keyword' => $keyword]);
    }

    //LẤY DANH MỤC CHA
    public function layDanhMucCha()
    {
        $danhmuccha = Danhmuc::orderBy('id', 'DESC')->get();
        $listcategory = [];
        Danhmuc::recursive($danhmuccha, $parent = 0, $level = 1, $listcategory);
        return $listcategory;
    }

    //TRANG THÊM DANH MỤC
    public function trangThemDanhMuc()
    {
        $danhmuc = $this->layDanhMucCha();
        return view('admin.danhmuc.themdanhmuc')->with(compact('danhmuc'));
    }

    public function taoDanhMuc(Request $request)
    {
        $request->validate([
            'Ten' => 'required|string|max:255|unique:danhmuc,Ten',
            'id_DanhMucCha' => 'required',
            'MoTa' => 'required',
            
        ], [
            'Ten.required' => 'Tên danh mục không được bỏ trống.',
            'Ten.unique' => 'Tên danh mục đã tồn tại.',
            'id_DanhMucCha.required' => 'Danh mục cha không được bỏ trống.',
            'MoTa.required' => 'Mô tả không được bỏ trống.',
        ]);

        Danhmuc::create([
            'Ten' => $request->input('Ten'),
            'id_DanhMucCha' => $request->input('id_DanhMucCha'),
            'MoTa' => $request->input('MoTa'),
           
        ]);

        return redirect()->route('listdanhmuc')->with('success', 'Thêm danh mục thành công!');
    }
    
    //TRANG SỬA DANH MỤC
    public function suaDanhMuc($id)
    {

        $danhmuc = DanhMuc::findOrFail($id);
        $danhmuccha = DanhMuc::all();

        $descendantIds = $this->getDescendantIds($danhmuc);

        return view('admin.danhmuc.suadanhmuc', compact('danhmuc', 'danhmuccha', 'descendantIds'));
    }

    public function capNhatDanhMuc(Request $request, $id)
    {

        $request->validate([
            'Ten' => 'required|string|max:255|unique:danhmuc,Ten,' . $id,
            'id_DanhMucCha' => 'required|integer',
            'MoTa' => 'required|nullable|string',
            
        ], [
            'Ten.required' => 'Tên danh mục không được bỏ trống.',
            'Ten.unique' => 'Tên danh mục đã tồn tại.',
            'id_DanhMucCha.required' => 'Danh mục cha không được bỏ trống.',
            'MoTa.required' => 'Mô tả không được bỏ trống.',
        ]);
        
        $danhmuc = DanhMuc::findOrFail($id);
        $danhmuc->Ten = $request->input('Ten');
        $danhmuc->id_DanhMucCha = $request->input('id_DanhMucCha');
        $danhmuc->MoTa = $request->input('MoTa');
        

        $danhmuc->save();
        return redirect()->route('listdanhmuc')->with('success', 'Danh mục đã được cập nhật thành công.');
    }

    // Lấy tất cả ID của danh mục con
    private function getDescendantIds($danhmuc)
    {
        $descendants = [];

        $children = DanhMuc::where('id_DanhMucCha', $danhmuc->id)->get();
        foreach ($children as $child) {
            $descendants[] = $child->id;
            $descendants = array_merge($descendants, $this->getDescendantIds($child));
        }

        return $descendants;
    }

    //XÓA DANH MỤC
    public function xoaDanhMuc($id)
    {
        $danhmuc = DanhMuc::find($id);

        if ($danhmuc->sanpham()->count() > 0) {
            return redirect()->back()->with('error', 'Danh mục có sản phẩm không thể xóa.');
        }
        if ($danhmuc->children()->count() > 0) {
            return redirect()->back()->with('error', 'Danh mục có danh mục con không thể xóa.');
        }

        $danhmuc->delete();
        return redirect()->back()->with('success', 'Xóa thành công.');
    }


}
