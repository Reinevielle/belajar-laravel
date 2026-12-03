<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // MENAMPILKAN DAFTAR PRODUK
    public function index()
    {
        $data_toko = [
            'nama_toko' => 'Tulis Nama Kamu',
            'alamat_toko' => 'Jl. Terus Jadian Kagak',
            'status_toko' => 'Belum Pasti'
        ];

        $data_product = Product::orderBy(
            'id_product',
            'desc'
        )->paginate(10);

        return view('pages.product.show', [
            'data_toko' => $data_toko,
            'data_produk' => $data_product,
        ]);
    }

    // MENAMPILKAN FORM TAMBAH PRODUK
    public function addProduct()
    {
        return view('pages.product.addProduct');
    }

    // MENYIMPAN PRODUK BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_product' => 'required|min:4|max:20',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product' => 'required',
        ], [
            'name_product.min' => 'Nama produk minimal 4 karakter.',
            'name_product.max' => 'Nama produk maksimal 20 karakter.',
            'name_product.required' => 'Nama produk wajib diisi.',
            'stock_product.required' => 'Stok produk wajib diisi.',
            'stock_product.integer' => 'Stok produk harus berupa angka bulat.',
            'stock_product.min' => 'Stok produk tidak boleh kurang dari 0.',
            'price_product.required' => 'Harga produk wajib diisi.',
            'price_product.integer' => 'Harga produk harus berupa angka bulat.',
            'price_product.min' => 'Harga produk tidak boleh kurang dari 0.',
            'desc_product.required' => 'Deskripsi produk wajib diisi.',
        ]);

        $validated['id_category'] = rand(1, 3);

        Product::create($validated);

        return redirect('/product')
            ->with('message', 'Data Berhasil Ditambahkan');
    }

    // MENAMPILKAN DETAIL PRODUK
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('pages.product.detail', [
            'product' => $product
        ]);
    }

    // MENAMPILKAN FORM EDIT PRODUK
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('pages.product.edit', [
            'product' => $product
        ]);
    }

    // MEMPERBARUI DATA PRODUK
    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'name_product' => 'required|min:4|max:20',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product' => 'required',
        ]);

        $product = Product::findOrFail($id);

        $product->update($validated);

        return redirect('/product')
            ->with('message', 'Data Berhasil Diupdate');
    }

    // MENGHAPUS PRODUK
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect('/product')
            ->with('message', 'Data Berhasil Dihapus');
    }
}