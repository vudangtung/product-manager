<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Dòng này cực kỳ quan trọng, nó cho phép lưu dữ liệu vào các cột này
    protected $fillable = [
        'name',
        'price',
        'quantity',
        'category_id',
        'image',
        'description',
    ];

    // Thiết lập mối quan hệ với Category (nếu cần hiển thị tên danh mục)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}