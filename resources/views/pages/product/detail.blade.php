<!DOCTYPE html>
<html>
<head>
    <title>Detail Produk</title>
</head>
<body>
    <h1>Detail Produk</h1>

    <p>Nama Produk: {{ $product->name_product }}</p>
    <p>Stok: {{ $product->stock_product }}</p>
    <p>Harga: {{ $product->price_product }}</p>
    <p>Deskripsi: {{ $product->desc_product }}</p>

    <a href="{{ url('/product') }}">Kembali</a>
    <a href="{{ url('/product/' . $product->id_product . '/edit') }}">Edit</a>
</body>
</html>