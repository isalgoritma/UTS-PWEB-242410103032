@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height: 72vh;">

    <div class="col-12 col-sm-10 col-md-6 col-lg-4" style="max-width: 300px;">
        <div class="card shadow-lg border-0 rounded-3">

            <div class="card-header text-white text-center py-3 rounded-top-3" style="background-color: #00b15e;">
                <h2 class="h5 mb-0 fw-bold">DIAGRO</h2>
            </div>
            <div class="card-body p-3 p-md-4">
                <p class="text-center text-muted small mb-2">Ayo Tanam dan Panen Pengetahuan!</p>

                <form action="{{ route('login.process') }}" method="POST" class="needs-validation" novalidate>
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger p-2 small" role="alert">
                            {{ $errors->first('Massage') }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="username" class="form-label small fw-semibold">Username</label>
                        <input type="text" placeholder="Masukkan Username" required name="username" id="username" class="form-control">
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-semibold">Password</label>
                        <input type="password" placeholder="Minimal 8 karakter" required name="password" id="password" class="form-control">
                    </div>

                    <div class="d-grid">
                        <button type="submit"
                                class="btn btn-success fw-bold" style="background-color: #39d484; border-color: #39d484;">
                            Login
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
