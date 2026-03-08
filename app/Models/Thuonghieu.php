<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThuongHieu extends Model
{
    
    protected $table = 'thuonghieu';
    protected $fillable = [
        'Ten',
        'MoTa',
        'Logo',
        'Website',
    ];
    public function sanpham()
    {
        return $this->hasMany(Sanpham::class, 'id_ThuongHieu');
    }
}
