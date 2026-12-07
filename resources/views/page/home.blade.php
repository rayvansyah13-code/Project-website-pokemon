@extends('layout.app')
@section('title', 'Home')
@section('content')

<style>
    .btn {
        color: #f8edac !important;
        background-color: #11243D;
        border-color: #11243D;
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h2>Selamat Datang di Pokemon Store</h2>
            <p>Temukan berbagai koleksi kartu dan produk Pokemon pilihan kami</p>
            <a href="{{ url('/project') }}" class="btn btn-dark"> 
                Lihat Produk
            </a>
        </div>
    </div>
</div>

@endsection