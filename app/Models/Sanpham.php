<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sanpham extends Model
{
   
    protected $table = 'sanpham';
     // Cho phép fill các trường này khi dùng create/update
    protected $fillable = [
        'Ten', 
        'MoTa', 
        'Gia', 
        'SoLuong', 
        'SoLuongDaBan',
        'id_DanhMuc', 
        'id_ThuongHieu', 
        'id_NhaCungCap',
        'TrangThai'
    ];
     public function danhmuc()
    {
        return $this->belongsTo(Danhmuc::class, 'id_DanhMuc');
    }

   public function thuonghieu()
    {
        return $this->belongsTo(ThuongHieu::class, 'id_ThuongHieu'); 
    }

    public function chitietdonhang()
    {
        return $this->hasMany(Chitietdonhang::class, 'id_SanPham');
    }

    public function danhgia()
    {
        return $this->hasManyThrough(
        \App\Models\DanhGia::class,
        \App\Models\Bienthesanpham::class,
        'id_SanPham',     // foreign key ở Bienthesanpham
        'id_BienThe',     // foreign key ở DanhGia
        'id',             // local key ở Sanpham
        'id'              // local key ở Bienthesanpham
    );
    }
    public function nhacungcap()
    {
        return $this->belongsTo(NhaCungCap::class,  'id_NhaCungCap');
    }
    public function bienthesanpham()
    {
        return $this->hasMany(Bienthesanpham::class, 'id_SanPham');
    }

    public function hinhanh()
    {
        return $this->hasMany(HinhAnh::class, 'id_SanPham');
    }
    public function thongsokythuat()
    {
        return $this->hasMany(Thongsokythuat::class, 'idSanPham');
    }
    public function firstImage()
    {
        return $this->hasOne(Hinhanh::class,'id_SanPham')->oldestOfMany();
    }
}
