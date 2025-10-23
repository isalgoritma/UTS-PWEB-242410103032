@extends('layouts.app')

@section('title', 'Profile Pengguna')

@section('content')

<header class="bg-light py-3 mb-3">
    <div class="container">

        <?php
        $username = request()->query('username');
        if (!$username) {
            $username = 'Sobat DIAGRO';
        }
        ?>

        <h1 class="h3 fw-bold">
            Profile: <span class="text-success">{{ $username }}</span>
        </h1>
        <p class="text-muted small">Lihat dan periksa data akunmu!</p>
    </div>
</header>

<div class="container py-3">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 780px;">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3 pb-2 border-bottom">
                Informasi Akun
            </h5>

            <div class="d-flex align-items-start mb-4 p-3 rounded bg-light">
                <div class="me-3 mt-1">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                         style="width: 48px; height: 48px; font-size: 1.1rem;">
                        {{ strtoupper(substr($username, 0, 1)) }}
                    </div>
                </div>
                <div>
                    <p class="fw-bold mb-1">{{ $username }}</p>
                    <p class="text-muted small mb-0">Akun aktif</p>
                </div>
            </div>

            <div class="row g-3 small p-3 border rounded">

                <div class="col-sm-6">
                    <small class="text-muted d-block">Username</small>
                    <strong>{{ $username }}</strong>
                </div>

                <div class="col-sm-6">
                    <small class="text-muted d-block">Email</small>
                    <span>akun.{{ strtolower($username) }}@gmail.com</span>
                </div>

                <div class="col-sm-6">
                    <small class="text-muted d-block">Bergabung Sejak</small>
                    <span>20 Januari 2023</span>
                </div>

                <div class="col-sm-6">
                    <small class="text-muted d-block">Lokasi</small>
                    <span>Jakarta, Indonesia</span>
                </div>

            </div>

            <div class="text-end mt-4 pt-2 border-top">
                <a href="{{ url('/dashboard?username=' . urlencode($username)) }}"
                   class="btn btn-sm btn-outline-secondary">
                    &larr; Kembali ke Dashboard
                </a>
            </div>

        </div>
    </div>
</div>

@endsection
