<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Phuongthucthanhtoan extends Model
{
    protected $table = 'hinhthucthanhtoan';
   
    use HasFactory;
    protected $fillable = [
        'Ten',
    ];

    public function donhang()
    {
        return $this->hasMany(Donhang::class, 'ThanhToan');
    }
}
