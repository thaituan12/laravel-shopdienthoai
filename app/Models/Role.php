<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'quyen';
    protected $fillable = ['TenQuyen'];

    public function getDisplayNameAttribute()
    {
        return match($this->TenQuyen) {
            'admin' => 'Quản trị',
            'nhanvien' => 'Nhân viên',
            default => ucfirst($this->TenQuyen),
        };
    }

    public function users()
    {
         return $this->belongsToMany(User::class, 'quyenguoidung', 'id_Quyen', 'id_NguoiDung')
                ->using(RoleUser::class);
    }
}