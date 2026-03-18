<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::whereNull('parent_id')
            ->with('children')
            ->get();

        $featuredProducts = Product::with('category')
            ->latest()
            ->take(3)
            ->get();

        return view('pages.public.home', compact(
            'categories',
            'featuredProducts'
        ));
    }
}
