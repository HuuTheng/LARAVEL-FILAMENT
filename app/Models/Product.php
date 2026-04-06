<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    // BẮT BUỘC: Khai báo tên bảng có tiền tố MSSV của bạn
    protected $table = 'sv123_products';

    // Khai báo các cột được phép nhập liệu
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock_quantity',
        'image_path',
        'status',
        'brand_origin' // Đây là trường sáng tạo thêm
    ];

    // Thiết lập mối quan hệ: Một sản phẩm thuộc về một danh mục
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}