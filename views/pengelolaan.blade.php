@extends('layouts.app')

@section('title', 'Rekomendasi Pengetahuan')

@section('content')

<header class="header-section">
    <div class="container">
        <h1 class="display-6 fw-bold mb-2">
            Rekomendasi Pengetahuan
        </h1>
        <p class="lead mb-0">
            Ayo Telusuri Rekomendasi Pengetahuan Seputar Agrikultur!
        </p>
    </div>
</header>


<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4 p-md-5">
            <h2 class="h5 fw-bold text-dark mb-4 border-bottom pb-2">
                Rekomendasi Pengetahuan
            </h2>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover rounded-3 overflow-hidden">
                    <thead class="table-success">
                        <tr>
                            <th scope="col" class="align-middle">ID</th>
                            <th scope="col" class="align-middle">Judul Pengetahuan / Topik</th>
                            <th scope="col" class="align-middle">Penulis</th>
                            <th scope="col" class="align-middle">Tahun</th>
                            <th scope="col" class="align-middle">Jenis</th>
                            <th scope="col" class="align-middle text-center">Akses</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($rekomendasi_pengetahuan as $item)
                            <tr>
                                <td class="align-middle">{{ $item['id'] }}</td>
                                <td class="align-middle fw-bold">{{ $item['judul'] }}</td>
                                <td class="align-middle">{{ $item['penulis'] }}</td>
                                <td class="align-middle">{{ $item['tahun'] }}</td>
                                <td class="align-middle">{{ $item['jenis'] }}</td>
                                <td class="align-middle text-center">
                                    @if ($item['link_akses'])
                                        <a href="{{ $item['link_akses'] }}" target="_blank" class="btn btn-sm btn-outline-success">
                                            Akses Sumber <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    @else
                                        <span class="badge bg-secondary">None</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <style>
                @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css");
            </style>
        </div>
    </div>
</div>
@endsection
