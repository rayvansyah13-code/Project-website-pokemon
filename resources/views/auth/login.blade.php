 @extends('layout.app')

@section('title', 'Login Admin | Pokémon Store')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin-auth.css') }}">
<div class="admin-login-wrapper">
    <div class="admin-login-card">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Pokémon Store</h2>
            <p class="text-muted">Admin Panel</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email Admin</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email admin"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Login
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ url('/') }}" class="text-decoration-none">
                Kembali ke halaman utama
            </a>
        </div>
    </div>
</div>
@endsection