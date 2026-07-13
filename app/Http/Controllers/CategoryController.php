<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Pagination\Paginator;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        return view('category.index', compact('categories'));
    }

    public function show(Category $category)
    {
        Paginator::useBootstrapFive();
        $articles = $category->articles()->orderBy('created_at', 'desc')->paginate(6);
        return view('articles.byCategory', compact('articles', 'category'));
    }
}
