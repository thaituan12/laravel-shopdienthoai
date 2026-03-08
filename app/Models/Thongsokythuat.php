<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thongsokythuat extends Model
{
    use HasFactory;
    protected $table = 'thongsokythuat';
    protected $fillable = [
        'idSanPham',
        'TenThongSo',
        'MoTaThongSo',

    ];
    public function sanpham()
    {
        return $this->hasMany(Sanpham::class, 'id_SanPham');
    }
}