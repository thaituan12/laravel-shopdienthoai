<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Danhgia extends Model
{
    use HasFactory;
    protected $table = 'danhgia';
    protected $fillable = [
        'id_NguoiBinhLuan',
        'id_SanPham',
        'id_DonHang',
        'id_BienThe',
        'SoSao',
        'BinhLuan',
    ];

    public function sanpham()
    {
        return $this->belongsTo(Sanpham::class, 'id_SanPham', 'id');
    }
    public function donhang()
    {
        return $this->belongsTo(Sanpham::class, 'id_DonHang', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_NguoiBinhLuan', 'id');
    }
    public function bienthe()
    {
        return $this->belongsTo(Bienthesanpham::class, 'id_BienThe');
    }
}
