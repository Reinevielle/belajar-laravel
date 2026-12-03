<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kategori Produk</title>
</head>
<body>

    <h1>Daftar Kategori Produk</h1>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>

                @foreach ($columns as $column)
                    <th>{{ $column }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @forelse ($data_kategori as $kategori)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    @foreach ($columns as $column)
                        <td>{{ $kategori->$column ?? '-' }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) + 1 }}">
                        Belum ada data kategori.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

</body>
</html>