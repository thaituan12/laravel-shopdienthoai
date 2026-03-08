<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bienthesanpham extends Model
{
    use HasFactory;
    protected $table = 'bienthesanpham';
    protected $fillable = [
        'id_SanPham',
        'id_MauSac',
        'id_DungLuong',
        'Gia',
        'SoLuong',
        'SoLuongDaBan',
        'thuan'

    ];
    public function sanpham()
    {
        return $this->belongsTo(Sanpham::class, 'id_SanPham');
    }

    public function mausac()
    {
        return $this->belongsTo(MauSac::class, 'id_MauSac');
    }

    public function dungluong()
    {
        return $this->belongsTo(Dungluong::class, 'id_DungLuong');
    }
    public function chitietdonhang()
    {
        return $this->hasMany(ChitietDonhang::class, 'id_BienThe');
    }
    public function tonkho()
    {
        return $this->hasOne(Tonkho::class, 'id_BienThe');
    }
}