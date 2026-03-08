<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanhMuc extends Model
{
    
    protected $table = 'danhmuc';
    protected $fillable = [
        'Ten',
        'MoTa',
        'id_DanhMucCha',
    ];

    public static function recursive($danhmuc, $parent = 0, $level = 1, &$listcategory)
    {
        if (count($danhmuc) > 0) {
            foreach ($danhmuc as $key => $value) {
                if ($value->id_DanhMucCha == $parent) {
                    $value->level = $level;
                    $listcategory[] = $value;
                    unset($danhmuc[$key]);
                    // Gọi đệ quy với parent không đổi
                    self::recursive($danhmuc, $value->id, $level + 1, $listcategory);
                }
            }
        }   
    }
    public function sanpham()
    {
        return $this->hasMany(Sanpham::class, 'id_DanhMuc');
    }
     public function children()
    {
        return $this->hasMany(DanhMuc::class, 'id_DanhMucCha');
    }
}