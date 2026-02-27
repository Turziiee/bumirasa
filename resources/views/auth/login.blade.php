@extends('layouts.app')

@section('content')
    <div class="container py-5" style="max-width:400px">

        <h3 class="fw-bold mb-4 text-center">Login</h3>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-success w-100">Login</button>

            <p class="text-center mt-3">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar</a>
            </p>
        </form>

    </div>
@endsection
