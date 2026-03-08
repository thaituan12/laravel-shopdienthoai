<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hinhanh extends Model
{
     protected $table = 'hinhanh';
    use HasFactory;
    protected $fillable = [
        'TenAnh',
        'id_SanPham',
    ];

    public function sanpham()
    {
        return $this->belongsTo(Sanpham::class , 'id_SanPham');
    }
}