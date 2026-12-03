<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>
    <h1>Edit Produk</h1>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ url('/product/' . $product->id_product) }}" method="POST">
        @csrf
        @method('PUT')

        <p>Nama Produk</p>
        <input type="text" name="name_product"
            value="{{ old('name_product', $product->name_product) }}">

        <p>Stok Produk</p>
        <input type="number" name="stock_product"
            value="{{ old('stock_product', $product->stock_product) }}">

        <p>Harga Produk</p>
        <input type="number" name="price_product"
            value="{{ old('price_product', $product->price_product) }}">

        <p>Deskripsi Produk</p>
        <textarea name="desc_product">{{ old('desc_product', $product->desc_product) }}</textarea>

        <br><br>
        <button type="submit">Update Data</button>
    </form>

    <a href="{{ url('/product') }}">Kembali</a>
</body>
</html>