<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dungluong extends Model
{
    protected $table = 'dungluong';
    protected $fillable = [
        'DungLuong',
    ];

    public function bienthesanpham()
    {
        return $this->hasMany(Bienthesanpham::class, 'id_DungLuong');
    } 
}