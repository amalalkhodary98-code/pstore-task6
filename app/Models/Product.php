<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $fillable = [
        'name',
        'price',
        'stock',
        'category_id',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeFilter(Builder $query, $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%");
        });
        $query->when($filters['category_id'] ?? false, function ($query, $category_id) {
            $query->where('category_id', $category_id);
        });
        $query->when($filters['price_min'] ?? false, function ($query, $price_min) {
            $query->where('price', '>=', $price_min);
        });
        $query->when($filters['price_max'] ?? false, function ($query, $price_max) {
            $query->where('price', '<=', $price_max);
        });
    }
}
