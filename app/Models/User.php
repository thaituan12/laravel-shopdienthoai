<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\CustomResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Log;

class User extends Authenticatable
{
    protected $table = 'nguoidung';
    use HasFactory, Notifiable;
    protected $fillable = [
        'HoTen',
        'email',
        'password',
        'SDT',
        'DiaChi',
        'TrangThai',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

   public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPassword($token));
    }


    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'quyenguoidung', 'id_NguoiDung', 'id_Quyen')
        ->withPivot('id_NguoiDung', 'id_Quyen')
        ->using(RoleUser::class);
    }

    public function hasRole($role)
    {
        if (is_string($role)) {
            return $this->roles->contains('TenQuyen', $role);
        }

        return $this->roles->contains('TenQuyen', $role->TenQuyen);
    }

    public function donhang()
    {
        return $this->hasMany(Donhang::class);
    }

    public function danhgia()
    {
        return $this->hasMany(Danhgia::class);
    }

    public function hasAnyRole($roles)
    {
        return $this->roles()->whereIn('TenQuyen', $roles)->exists();
    }
    
}
