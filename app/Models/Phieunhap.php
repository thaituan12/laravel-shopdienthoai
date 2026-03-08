<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Phieunhap extends Model
{
     protected $table = 'phieunhap';
    use HasFactory;
    protected $fillable = [
        'id_NguoiNhap',
        'id_NhaCungCap',
        'NgayNhap',
        'GhiChu',
    ];

    public function chitiet()
    {
        return $this->hasMany(Chitietphieunhap::class, 'id_PhieuNhap');
    }

    public function nhacungcap()
    {
        return $this->belongsTo(Nhacungcap::class, 'id_NhaCungCap');
    }
    public function nguoinhap()
    {
        return $this->belongsTo(User::class, 'id_NguoiNhap');
    }
}