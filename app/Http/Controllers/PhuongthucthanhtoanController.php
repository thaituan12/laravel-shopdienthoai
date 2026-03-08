<?php

namespace App\Http\Controllers;

use App\Models\Phuongthucthanhtoan;
use Illuminate\Http\Request;

class PhuongthucthanhtoanController extends Controller
{

    // HIỂN THỊ PHƯƠNG THỨC THANH TOÁN
    public function hienThiPTTT(Request $request)
    {
        $keyword = $request->input('keyword');

        if ($keyword) {
            $phuongthucthanhtoan = Phuongthucthanhtoan::where('id', 'LIKE', "%{$keyword}%")
                ->orWhere('name', 'LIKE', "%{$keyword}%")
                ->get();
        } else {
            $phuongthucthanhtoan = Phuongthucthanhtoan::all();
        }

        return view('admin.phuongthucthanhtoan.listpttt', ['phuongthucthanhtoan' => $phuongthucthanhtoan, 'keyword' => $keyword]);
    }

    // TRANG THÊM PHƯƠNG THỨC THANH TOÁN
    public function trangThemPTTT()
    {
        return view('admin.phuongthucthanhtoan.thempttt');
    }

    public function taoPTTT(Request $request)
    {
        $request->validate([
            'Ten' => 'required|string|max:255|unique:hinhthucthanhtoan,Ten',
        ], [
            'Ten.required' => 'Tên không được bỏ trống.',
            'Ten.string' => 'Tên phải là chuỗi.',
            'Ten.max' => 'Tên không được vượt quá 255 ký tự.',
            'Ten.unique' => 'Tên này đã tồn tại trong hệ thống.',
        ]);

        Phuongthucthanhtoan::create([
            'Ten' => $request->input('Ten'),
        ]);

        return redirect()->route('listpttt')->with('success', 'Thêm phương thức thanh toán mới thành công');
    }


    // TRANG SỬA PHƯƠNG THỨC THANH TOÁN
     public function suaPTTT($id)
    {

        $phuongthucthanhtoan = Phuongthucthanhtoan::findOrFail($id);
        return view('admin.phuongthucthanhtoan.suapttt', compact('phuongthucthanhtoan'));
    }

    public function capNhatPTTT(Request $request, $id)
    {


        $validated = $request->validate([
            'Ten' => 'required|string|max:255|unique:hinhthucthanhtoan,Ten,'.$id,
        ], [
            'Ten.required' => 'Tên không được bỏ trống.',
            'Ten.string' => 'Tên phải là chuỗi.',
            'Ten.max' => 'Tên không được vượt quá 255 ký tự.',
            'Ten.unique' => 'Tên này đã tồn tại trong hệ thống.',
        ]);

        $phuongthucthanhtoan = Phuongthucthanhtoan::findOrFail($id);

        $phuongthucthanhtoan->Ten = $validated['Ten'];



        $phuongthucthanhtoan->save();

        return redirect()->route('listpttt')->with('success', 'Cập nhật phương thức thanh toán thành công!');
    }


    // XÓA PHƯƠNG THỨC THANH TOÁN
    public function xoaPTTT($id)
    {
        $phuongthucthanhtoan = Phuongthucthanhtoan::find($id);

        if ($phuongthucthanhtoan->donhang()->count() > 0) {
            return redirect()->back()->with('error', 'Phương thức thanh toán đang được sử dụng không thể xóa.');
        }
        $phuongthucthanhtoan->delete();
        return redirect()->back()->with('success', 'Xóa phương thức thanh toán thành công.');
    }

}