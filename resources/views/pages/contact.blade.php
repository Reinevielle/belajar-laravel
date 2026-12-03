
@extends('layouts.master')

@section('content')

<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Hubungi Kami</h4>
        </div>

        <div class="card-body">
            <h5>Informasi Kontak</h5>
            <p>
                Jika Anda memiliki pertanyaan atau ingin
                menghubungi kami, silakan gunakan informasi
                berikut.
            </p>

            <table class="table table-bordered">
                <tr>
                    <th width="150">Email</th>
                    <td>info@belajarlaravel.com</td>
                </tr>
                <tr>
                    <th>Telepon</th>
                    <td>081234567890</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>Indonesia</td>
                </tr>
            </table>

            <button class="btn btn-primary" type="button">
                Hubungi Kami
            </button>
        </div>
    </div>
</div>

@endsection
