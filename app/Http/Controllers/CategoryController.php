<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategoryController extends Controller
{
    public function index()
    {
        $data_kategori = DB::table('category_product')->get();

        $columns = Schema::getColumnListing('category_product');

        return view('pages.category.index', [
            'data_kategori' => $data_kategori,
            'columns' => $columns
        ]);
    }
}