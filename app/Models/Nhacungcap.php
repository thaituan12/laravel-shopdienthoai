<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhaCungCap extends Model
{
    
    protected $table = 'nhacungcap';
     protected $fillable = [
        'Ten',
        'Email',
        'SDT',
        'DiaChi',
    ];
    public function sanpham()
    {
        return $this->hasMany(Sanpham::class, 'id_NhaCungCap');
    }
    public function chitietphieunhap()
{
    return $this->hasMany(Chitietphieunhap::class, 'id_PhieuNhap');
}
}
