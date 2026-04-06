<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // BẮT BUỘC: Khai báo tên bảng có tiền tố MSSV
    protected $table = 'sv123_categories';

    protected $fillable = ['name', 'slug', 'description', 'is_visible'];

    // Quan hệ: Một danh mục có nhiều sản phẩm
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}