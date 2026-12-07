
@extends('layout.app')

@section('title', 'Cara Belanja - Pokemon Store')

@section('content')
<link rel="stylesheet" href="{{ asset('css/cara-belanja.css') }}">

<section class="cara-belanja">
    <div class="container">

        {{-- Banner utama --}}
        <div class="belanja-hero">
            <span class="label-atas">POKEMON STORE</span>

            <h1>Cara Belanja</h1>

            <p>
                Temukan kartu Pokémon dan booster pack favoritmu
                dengan langkah pembelian yang mudah dan praktis.
            </p>
        </div>

        {{-- Panduan pembelian --}}
        <div class="panduan-section">
            <h2>Bagaimana Cara Membeli?</h2>

            <p class="deskripsi-section">
                Ikuti empat langkah berikut untuk membeli
                produk Pokémon favoritmu.
            </p>

            <div class="panduan-grid">

                <div class="panduan-card">
                    <div class="nomor-langkah">01</div>
                    <h3>Pilih Produk</h3>
                    <p>
                        Jelajahi katalog kartu Pokémon,
                        booster pack, dan produk koleksi yang tersedia.
                    </p>
                </div>

                <div class="panduan-card">
                    <div class="nomor-langkah">02</div>
                    <h3>Periksa Detail</h3>
                    <p>
                        Periksa nama produk, deskripsi, harga,
                        dan status ketersediaan sebelum memesan.
                    </p>
                </div>

                <div class="panduan-card">
                    <div class="nomor-langkah">03</div>
                    <h3>Hubungi Penjual</h3>
                    <p>
                        Hubungi Pokémon Store untuk menanyakan
                        stok dan mengonfirmasi pesanan.
                    </p>
                </div>

                <div class="panduan-card">
                    <div class="nomor-langkah">04</div>
                    <h3>Selesaikan Pesanan</h3>
                    <p>
                        Konfirmasikan metode pembayaran dan
                        pengiriman langsung dengan penjual.
                    </p>
                </div>

            </div>
        </div>

        {{-- Informasi tambahan --}}
        <div class="info-belanja">
            <div class="info-icon">
                <span>●</span>
            </div>

            <div class="info-text">
                <span class="label-atas">INFORMASI PEMBELIAN</span>

                <h2>Belanja dengan Lebih Nyaman</h2>

                <p>
                    Pastikan produk dan jumlah pesanan sudah sesuai.
                    Tanyakan ketersediaan stok, biaya pengiriman,
                    serta metode pembayaran sebelum menyelesaikan transaksi.
                </p>
            </div>
        </div>

    </div>
</section>
@endsection