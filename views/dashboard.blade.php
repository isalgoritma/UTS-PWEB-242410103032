@extends('layouts.app')

@section('title', 'Selamat Datang di DIAGRO')

@section('content')

<div class="jumbotron jumbotron-fluid p-5 mb-5 shadow-lg rounded-3 text-white" style="background-color: #00b15e;">
    <div class="container text-center">
        <h1 class="display-4 fw-bolder mb-3 mt-3">DIAGRO: Sistem Informasi Agrikultur</h1>
        <p class="lead mb-4">Cari Informasi Lebih Jauh Terkait Agrikultur</p>
        @php
            $username = request()->query('username') ?? request()->session()->get('user_username', 'Pengunjung');
        @endphp
        <p class="fs-5 fw-semibold mb-0">Selamat datang, {{ $username }}!</p>

    </div>
</div>

<div class="container">
    <div class="row mb-5 text-center">
        <div class="col-md-12">
            <h2 class="h5 fw-bold text-success mb-4">Yuk Cari Tahu!</h2>
        </div>
        <div class="col-6 col-md-6 mb-3">
            <a href="{{ route('pengelolaan', ['username' => $username]) }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-sm">
                <i class="bi bi-book me-2"></i> Pengelolaan
                <small class="d-block fw-normal text-muted">Lihat Koleksi Sumber Pengetahuan</small>
            </a>
        </div>
        <div class="col-6 col-md-6 mb-3">
            <a href="{{ route('profile', ['username' => $username]) }}" class="btn btn-outline-primary w-100 py-3 fw-bold shadow-sm">
                <i class="bi bi-person me-2"></i> Profile Saya
                <small class="d-block fw-normal text-muted">Lihat Informasi Profil</small>
            </a>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-12">
            <h2 class="h4 fw-bold text-dark mb-4 border-bottom pb-2">Tahukah Kamu?</h2>
            <p class="text-muted small">Pengetahuan Seputar Agrikultur.</p>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="https://placehold.co/600x400/80c080/fff?text=Tanah" class="card-img-top" alt="Kesuburan Tanah">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-success">Pentingnya Kesuburan Tanah</h5>
                    <p class="card-text small text-muted">Kesuburan tanah adalah kunci untuk pertanian yang berkelanjutan. Yuk jaga bahan organik dan nutrisi tanah kita!</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="https://placehold.co/600x400/60a060/fff?text=IoT" class="card-img-top" alt="IoT Agriculture">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-success">IoT for Agriculture</h5>
                    <p class="card-text small text-muted">Sensor Sederhana yang Membantu Petani Memonitor Tanaman.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="https://placehold.co/600x400/408040/fff?text=Farming" class="card-img-top" alt="Farming">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-success">Circular Farming</h5>
                    <p class="card-text small text-muted">Ternyata pertanian sirkular dapat mengurangi limbah dan meningkatkan keberlanjutan. Contohnya: Limbah Sayur => Pakan Ternak => Pupuk Organik => Tanaman.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-12">
            <h2 class="h4 fw-bold text-dark mb-4 border-bottom pb-2">Rekomendasi Tanaman Permusim</h2>
            <p class="text-muted small">Pilihlah tanaman untuk musim yang sesuai!</p>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border-left: 5px solid #ffc107;">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-warning mb-3">Musim Kemarau (April - September)</h5>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Kedelai <span class="badge bg-warning text-dark">Tahan Kering</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Jagung <span class="badge bg-warning text-dark">Hasil Optimal</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Ubi Kayu <span class="badge bg-warning text-dark">Hemat Air</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border-left: 5px solid #00b15e;">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-success mb-3">Musim Hujan (Oktober - Maret)</h5>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Padi<span class="badge bg-success">Air Melimpah</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Sayuran Daun <span class="badge bg-success">Pertumbuhan Cepat</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Cabai <span class="badge bg-success">Perlu Drainase Baik</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
