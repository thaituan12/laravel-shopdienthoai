<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chitietphieunhap extends Model
{
    use HasFactory;

    protected $table = 'chitietphieunhap';

    protected $fillable = [
        'id_PhieuNhap',
        'id_BienThe',
        'SoLuongNhap',
        'DonGiaNhap'
    ];

    public function phieunhap()
    {
        return $this->belongsTo(PhieuNhap::class, 'id_PhieuNhap');
    }

    public function bienthe()
    {
        return $this->belongsTo(Bienthesanpham::class, 'id_BienThe');
    }
    public function nhacungcap()
    {
        return $this->belongsTo(Nhacungcap::class, 'id_NhaCungCap');
    }
}