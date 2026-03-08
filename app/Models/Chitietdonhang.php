<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chitietdonhang extends Model
{
      protected $table = 'chitietdonhang';
    use HasFactory;
    protected $fillable = [
        'id_SanPham',
        'id_DonHang',
        'TongTien',
        'SoLuongMua',
    ];

    public function sanpham()
    {
        return $this->belongsTo(Sanpham::class, 'id_SanPham', 'id');
    }

   public function donhang()
    {
        return $this->belongsTo(Donhang::class, 'id_DonHang', 'id');
    }
    public function bienthe()
    {
        return $this->belongsTo(Bienthesanpham::class, 'id_BienThe');
    }
}
