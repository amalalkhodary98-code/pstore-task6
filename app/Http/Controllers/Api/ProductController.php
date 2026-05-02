<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    private const PER_PAGE = 15;

    private const PRODUCT_FIELDS = [
        'id',
        'name',
        'price',
        'stock',
        'category_id',
    ];

    public function index()
    {
        return Product::select(self::PRODUCT_FIELDS)
            ->paginate(self::PER_PAGE);
    }
}
