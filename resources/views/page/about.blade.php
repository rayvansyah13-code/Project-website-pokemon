
@extends('layout.app')

@section('title', 'about')

@section('content')

<link rel="stylesheet" href="{{ asset('css/profile.css') }}">

<div class="luxury-profile">

    <div class="luxury-heading">

        <div class="luxury-heading-line">
            <span></span>
            <div class="luxury-eyebrow">A World of Collectibles</div>
            <span></span>
        </div>

        <h1>The Art of Collecting</h1>
        <p>Mengenal lebih dekat dunia koleksi Pokémon.</p>

    </div>

    <div class="luxury-card">

        <section class="luxury-hero">

            <div class="logo-frame">
                <img
                    src="{{ asset('Foto/Pokemonstore.jpg') }}"
                    alt="Logo Pokémon Store"
                    class="luxury-logo"
                >
            </div>

            <div class="luxury-category">
                <span></span>
                PREMIUM TRADING CARD COLLECTION
                <span></span>
            </div>

            <h2>Pokémon Store</h2>

            <p class="luxury-description">
                Temukan koleksi kartu Pokémon pilihan untuk
                melengkapi perjalanan koleksi Anda. Tempat bagi
                para kolektor dan penggemar untuk menemukan
                koleksi yang istimewa.
            </p>

            <p class="luxury-motto">
                Discover the Rare. Treasure the Moment.
            </p>

        </section>

        <section class="luxury-details">
            <div class="row g-0">

                <div class="col-md-4">
                    <div class="luxury-item">
                        <div class="luxury-icon">♙</div>
                        <h3>Tentang Kami</h3>
                        <p>
                            Ruang bagi para kolektor untuk mengenal
                            dan menemukan beragam koleksi Pokémon
                            yang menarik.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="luxury-item">
                        <div class="luxury-icon">♧</div>
                        <h3>Koleksi Pilihan</h3>
                        <p>
                            Beragam kartu Pokémon, booster pack,
                            dan produk koleksi untuk penggemar
                            dari berbagai kalangan.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="luxury-item">
                        <div class="luxury-icon">✦</div>
                        <h3>Komitmen Kami</h3>
                        <p>
                            Mengutamakan kualitas produk,
                            informasi yang jelas, dan pengalaman
                            berbelanja yang nyaman.
                        </p>
                    </div>
                </div>

            </div>
        </section>

    </div>

</div>

@endsection