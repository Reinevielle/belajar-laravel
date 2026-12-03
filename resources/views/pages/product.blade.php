
@extends('layouts.master')

@section('content')

<div class="text-center mb-4">
    <h2 class="fw-bold">Produk Kami</h2>
    <p class="text-muted">
        Temukan berbagai produk pilihan kami.
    </p>
</div>

<div class="row">

    @foreach ($products as $product)

        <div class="col-12 col-sm-6 col-lg-3 mb-4">

            <div class="card h-100 shadow-sm">

                <img
                    src="{{ $product['gambar'] }}"
                    class="card-img-top"
                    alt="{{ $product['nama'] }}"
                    style="height: 180px; object-fit: cover;"
                >

                <div class="card-body d-flex flex-column">

                    <h5 class="card-title">
                        {{ $product['nama'] }}
                    </h5>

                    <p class="card-text text-muted">
                        {{ $product['deskripsi'] }}
                    </p>

                    <h6 class="text-primary fw-bold mt-auto mb-3">
                        Rp {{ number_format($product['harga'], 0, ',', '.') }}
                    </h6>

                    <button
                        type="button"
                        class="btn btn-primary w-100"
                        disabled
                    >
                        Lihat Produk
                    </button>

                </div>

            </div>

        </div>

    @endforeach

</div>

@endsection
