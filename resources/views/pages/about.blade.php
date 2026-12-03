@extends('layouts.master')

@section('content')

<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tentang Saya</h4>
        </div>

        <div class="card-body">
            <h5>Profil Mahasiswa</h5>
            <hr>

            <table class="table table-bordered">
                <tr>
                    <th width="150">Nama</th>
                    <td>{{ $nama }}</td>
                </tr>
                <tr>
                    <th>Kelas</th>
                    <td>{{ $kelas }}</td>
                </tr>
                <tr>
                    <th>NIM</th>
                    <td>{{ $nim }}</td>
                </tr>
            </table>

            <p>
                Saya merupakan mahasiswa yang sedang
                mempelajari pengembangan aplikasi web
                menggunakan framework Laravel 12.
            </p>
        </div>
    </div>
</div>

@endsection
