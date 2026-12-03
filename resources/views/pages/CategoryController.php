<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = CategoryProduct::orderBy('id', 'asc')->paginate(5);

        return view('category.index', compact('categories'));
    }
}