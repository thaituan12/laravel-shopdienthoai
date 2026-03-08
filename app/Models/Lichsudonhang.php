<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lichsudonhang extends Model
{
    protected $table = 'lichsu_trangthai_donhang';

    public $timestamps = false; // Bảng này dùng cột thời gian riêng, không dùng created_at/updated_at

    protected $fillable = [
        'id_donhang',
        'trang_thai',
        'thoi_gian'
    ];

    // Quan hệ ngược với đơn hàng
    public function donhang()
    {
        return $this->belongsTo(Donhang::class, 'id_DonDang');
    }
}
