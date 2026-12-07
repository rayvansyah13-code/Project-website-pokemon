<nav class="navbar navbar-expand-lg luxury-navbar">
    <div class="container">

        <a class="navbar-brand" href="/">
            POKEMON STORE
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarPokestore"
            aria-controls="navbarPokestore"
            aria-expanded="false"
            aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarPokestore">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/cara-belanja">Cara Belanja</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/project">Pokemon Store</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Admin</a>
                </li>

            </ul>
        </div>

    </div>
</nav>