<?php

namespace App\Http\Controllers;


use App\Models\Hinhthucvanchuyen;
use Illuminate\Http\Request;

class HinhthucvanchuyenController extends Controller
{

    //HIỂN THỊ HÌNH THỨC VẬN CHUYỂN
    public function hienThiHTVC(Request $request)
    {
        $keyword = $request->input('keyword');

        if ($keyword) {
            $hinhthucvanchuyen = Hinhthucvanchuyen::where('id', 'LIKE', "%{$keyword}%")
                ->orWhere('Ten', 'LIKE', "%{$keyword}%")
                ->get();
        } else {
           $hinhthucvanchuyen = Hinhthucvanchuyen::all();
        }

        return view('admin.hinhthucvanchuyen.listhtvc', ['hinhthucvanchuyen' => $hinhthucvanchuyen, 'keyword' => $keyword]);
    }


    // THÊM TRANG HÌNH THỨC VẬN CHUYỂN
    public function trangThemHTVC()
    {
        return view('admin.hinhthucvanchuyen.themhtvc');
    }


    //THÊM HÌNH THỨC VẬN CHUYỂN
     public function taoHTVC(Request $request)
    {
        $request->validate([
            'Ten' => 'required|string|max:255|unique:hinhthucvanchuyen,Ten',
            'GiaTien' => 'required|numeric|min:0',
        ]
    , [
            'Ten.required' => 'Tên hình thức vận chuyển không được bỏ trống.',
            'Ten.unique' => 'Tên hình thức vận chuyển đã tồn tại.',
            'GiaTien.required' => 'Giá tiền không được bỏ trống.',
            'GiaTien.numeric' => 'Giá tiền phải là số và không được chứa ký tự.',
            'GiaTien.min' => 'Giá tiền phải lớn hơn hoặc bằng 0.',
        ]);

        Hinhthucvanchuyen::create([
            'Ten' => $request->input('Ten'),
            'GiaTien' => $request->input('GiaTien'),
        ]);
        return redirect()->route('listhtvc')->with('success', 'Thêm hình thức vận chuyển mới thành công');
    }


    //TRANG SỬA HÌNH THỨC VẬN CHUYỂN
    public function suaHTVC($id)
    {
        $hinhthucvanchuyen = Hinhthucvanchuyen::findOrFail($id);
        return view('admin.hinhthucvanchuyen.suahtvc', compact('hinhthucvanchuyen'));
    }


    //CẬP NHẬT HÌNH THỨC VẬN CHUYỂN
    public function capNhatHTVC(Request $request, $id)
    {
        $validated = $request->validate([
            'Ten' => 'required|string|max:255|unique:hinhthucvanchuyen,Ten,' . $id,
            'GiaTien' => 'required|numeric|min:0',
        ], [
            'Ten.required' => 'Tên hình thức vận chuyển không được bỏ trống.',
            'Ten.unique' => 'Tên hình thức vận chuyển đã tồn tại.',
            'GiaTien.required' => 'Giá tiền không được bỏ trống.',
            'GiaTien.numeric' => 'Giá tiền phải là số và không được chứa ký tự.',
            'GiaTien.min' => 'Giá tiền phải lớn hơn hoặc bằng 0.',
        ]);
        $hinhthucvanchuyen = Hinhthucvanchuyen::findOrFail($id);
        $hinhthucvanchuyen->Ten = $validated['Ten'];
        $hinhthucvanchuyen->GiaTien = $validated['GiaTien'];
        $hinhthucvanchuyen->save();
        return redirect()->route('listhtvc')->with('success', 'Cập nhật hình thức vận chuyển thành công!');
    }


    //XÓA HÌNH THỨC VẬN CHUYỂN
    public function xoaHTVC($id)
    {
        $hinhthucvanchuyen = Hinhthucvanchuyen::find($id);
        if ($hinhthucvanchuyen->donhang()->count() > 0) {
            return redirect()->back()->with('error', 'Hình thức vận chuyển đã được sử dụng. Không thể xóa.');
        }
        $hinhthucvanchuyen->delete();
        return redirect()->back()->with('success', 'Xóa hình thức vận chuyển thành công.');
    }

    
}
