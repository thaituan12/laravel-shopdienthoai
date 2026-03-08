<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hinhthucvanchuyen extends Model
{
    protected $table = 'hinhthucvanchuyen';
    use HasFactory;
    protected $fillable = [
        'Ten',
        'GiaTien',
    ];
    public function donhang()
{
    return $this->hasMany(Donhang::class, 'VanChuyen');
}
}
