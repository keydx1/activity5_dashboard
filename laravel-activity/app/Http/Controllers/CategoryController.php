<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Traits\ApiResponses;

class CategoryController extends Controller
{
    use ApiResponses;

    public function index()
    {
        $categories = Category::withCount('products')->get();

        return $this->ok('Categories retrieved successfully', $categories);
    }

    public function show(Category $category)
    {
        $category->load('products');

        return $this->ok('Category retrieved successfully', $category);
    }
}
