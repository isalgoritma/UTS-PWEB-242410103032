<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background-color: #00b15e;">
    <div class="container d-flex justify-content-between align-items-center">

        <a class="navbar-brand fw-bold fs-4" href="{{ route('dashboard') }}">DIAGRO</a>

        <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                @php
                    $username = request()->query('username');
                    $userParam = $username ? '?username=' . urlencode($username) : '';
                @endphp

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') . $userParam }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pengelolaan') . $userParam }}">Pengelolaan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('profile') . $userParam }}">Profile</a>
                </li>
                <li class="d-flex align-items-center navbar-nav">
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm ms-3">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
