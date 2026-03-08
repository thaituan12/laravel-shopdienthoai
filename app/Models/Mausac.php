<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MauSac extends Model
{
    protected $table = 'mausac';
    protected $fillable = [
        'TenMau',
        'MoTa'
    ];
    public function bienthesanpham()
    {
        return $this->hasMany(Bienthesanpham::class, 'id_MauSac');
    } 

}