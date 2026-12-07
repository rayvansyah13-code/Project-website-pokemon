<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Pokemon Store')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f4ed;
            color: #14243a;
        }

        .luxury-navbar {
            background: #10223a;
            border-bottom: 2px solid #bd9a57;
        }

        .luxury-navbar .navbar-brand,
        .luxury-navbar .nav-link {
            color: #f3e4bf;
        }

        .luxury-navbar .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        .luxury-navbar .nav-link:hover,
        .luxury-navbar .nav-link:focus {
            color: #d7b66f;
        }

        .luxury-navbar .navbar-toggler {
            border-color: #bd9a57;
        }

        .luxury-navbar .navbar-toggler-icon {
            filter: brightness(0) invert(1);
        }

        main {
            flex: 1;
        }

        footer {
            background: #10223a;
            color: #f3e4bf;
            border-top: 2px solid #bd9a57;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <header>
        @include('partials.header')
    </header>

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Memblokir shortcut Ctrl + P dan Command + P --}}
    <script>
        document.addEventListener('keydown', function(event) {
            if (
                (event.ctrlKey || event.metaKey) &&
                event.key.toLowerCase() === 'p'
            ) {
                event.preventDefault();
                alert('Fitur cetak tidak diizinkan pada website ini.');
            }
        });
    </script>
    <script>
(function () {
    function blockPrint(event) {
        if ((event.ctrlKey || event.metaKey) &&
            event.key.toLowerCase() === 'p') {
            event.preventDefault();
            event.stopPropagation();
            event.stopImmediatePropagation();
            alert('Maaf, fitur cetak tidak diizinkan pada website ini.');
            return false;
        }
    }

    window.addEventListener('keydown', blockPrint, true);
})();
</script>

</body>
</html>