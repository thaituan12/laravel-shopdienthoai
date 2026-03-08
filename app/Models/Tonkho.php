<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tonkho extends Model
{
     protected $table = 'tonkho';
    use HasFactory;
    protected $fillable = [
        'id_BienThe',
        'SoLuongTon',
        'SoLuongBan',
        'TrangThai',
        'NgayCapNhat',
    ];

    public function bienthe()
{
    return $this->belongsTo(Bienthesanpham::class, 'id_BienThe');
}


}