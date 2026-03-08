<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class RoleUser extends Pivot
{
    use HasFactory;
    protected $table = 'quyenguoidung';
    protected $fillable = ['id_NguoiDung', 'id_Quyen'];
    public function user()
    {
        return $this->belongsTo(User::class, 'id_NguoiDung');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_Quyen');
    }
}