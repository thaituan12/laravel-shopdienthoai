<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Magiamgia extends Model
{
    protected $table = 'magiamgia';
   
    use HasFactory;
    protected $fillable = [
        'Ma',
        'NgayBatDau',
        'NgayKetThuc', 
        'SoLuotSuDung', 
        'PhanLoai', 
        'id_DanhMuc', 
        'id_ThuongHieu', 
        'id_SanPham', 
        'PhanTramGiam', 
        'TrangThai'
    ];
   
    public function donhang()
    {
        return $this->hasMany(Donhang::class , 'MaGiamGia');
    }

    public function danhmuc()
    {
        return $this->belongsTo(DanhMuc::class , 'id_DanhMuc');
    }

    public function thuonghieu()
    {
        return $this->belongsTo(ThuongHieu::class, 'id_ThuongHieu');
    }

    public function sanpham()
    {
        return $this->belongsTo(Sanpham::class , 'id_SanPham');
    }
}
