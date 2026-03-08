<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Donhang extends Model
{
    protected $table = 'donhang';
    use HasFactory;
    protected $fillable = [
        'id_NguoiMua',
        'TenNguoiMua',
        'SoDienThoai',
        'DiaChi',
        'TongSoTien',
        'MaGiamGia',
        'VanChuyen',
        'ThanhToan',
        'TrangThai',
        'province_code',
        'district_code',
        'ward_code',

    ];

    public function user()
    {
       return $this->belongsTo(User::class, 'id_NguoiMua');
    }

    public function chitietdonhang()
    {
        return $this->belongsTo(Chitietdonhang::class);
    }

    public function orderdetails()
    {
        return $this->hasMany(Chitietdonhang::class);
    }

    public function hinhthucvanchuyen()
    {
        return $this->belongsTo(Hinhthucvanchuyen::class , 'VanChuyen');
    }

    public function phuongthucthanhtoan()
    {
        return $this->belongsTo(Phuongthucthanhtoan::class , 'ThanhToan');
    }

    public function magiamgia()
    {
        return $this->belongsTo(Magiamgia::class, 'MaGiamGia');
    }
    public function lichsudonghang()
    {
        return $this->hasMany(\App\Models\LichSuDonHang::class, 'id_donhang');
    }
    public function thoigianduyet()
    {
        return $this->hasOne(\App\Models\LichSuDonHang::class, 'id_donhang')
                    ->whereIn('trang_thai')
                    ->latest('thoi_gian');
    }
}
