<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'SingasariCuaca') }}</title>

        <link rel="preconnect" href="https://cdn.jsdelivr.net">
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
            crossorigin="anonymous"
        >
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    </head>

    <body class="bg-body-tertiary">
        <nav class="navbar navbar-expand-lg bg-body border-bottom">
            <div class="container">
                <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ url('/') }}">
                    <i class="bi bi-cloud-sun"></i>
                    <span>{{ config('app.name', 'SingasariCuaca') }}</span>
                </a>

                @if (Route::has('login'))
                    <div class="ms-auto d-flex align-items-center gap-2">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary btn-sm">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </nav>

        <main class="container py-5">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-6">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="badge text-bg-light border">
                            <i class="bi bi-geo-alt"></i>
                            Singasari
                        </span>
                        <span class="badge text-bg-light border">
                            <i class="bi bi-clock"></i>
                            Update cepat
                        </span>
                        <span class="badge text-bg-light border">
                            <i class="bi bi-shield-check"></i>
                            Peringatan dini
                        </span>
                    </div>

                    <h1 class="display-5 fw-semibold mb-3">Pantau cuaca dengan tampilan yang jelas.</h1>
                    <p class="lead text-muted mb-4">
                        SingasariCuaca membantu warga melihat kondisi saat ini, rekomendasi aktivitas (jemur & pupuk/semprot),
                        dan prakiraan beberapa jam ke depan.
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-primary btn-lg" href="{{ url('/') }}">
                            <i class="bi bi-cloud-sun"></i>
                            Lihat Cuaca Sekarang
                        </a>
                        <a class="btn btn-outline-secondary btn-lg" href="{{ url('/') }}#prakiraan">
                            <i class="bi bi-table"></i>
                            Lihat Prakiraan
                        </a>
                    </div>

                    <div class="row g-3 mt-4">
                        <div class="col-12 col-md-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge text-bg-primary-subtle border">
                                            <i class="bi bi-thermometer-half"></i>
                                        </span>
                                        <div class="fw-semibold">Suhu</div>
                                    </div>
                                    <div class="text-muted small mt-2">Ringkas & mudah dibaca</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge text-bg-primary-subtle border">
                                            <i class="bi bi-droplet"></i>
                                        </span>
                                        <div class="fw-semibold">Kelembapan</div>
                                    </div>
                                    <div class="text-muted small mt-2">Bantu lihat kondisi harian</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge text-bg-primary-subtle border">
                                            <i class="bi bi-wind"></i>
                                        </span>
                                        <div class="fw-semibold">Angin</div>
                                    </div>
                                    <div class="text-muted small mt-2">Bantu keputusan semprot</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bi bi-stars"></i>
                                <h2 class="h4 mb-0">Kenapa enak dipakai?</h2>
                            </div>

                            <div class="list-group list-group-flush">
                                <div class="list-group-item px-0 d-flex align-items-start gap-3">
                                    <span class="badge text-bg-light border rounded-pill p-2 mt-1"><i class="bi bi-check2"></i></span>
                                    <div>
                                        <div class="fw-semibold">Tampilan bersih</div>
                                        <div class="text-muted small">Hierarchy jelas, nyaman di layar HP.</div>
                                    </div>
                                </div>
                                <div class="list-group-item px-0 d-flex align-items-start gap-3">
                                    <span class="badge text-bg-light border rounded-pill p-2 mt-1"><i class="bi bi-lightbulb"></i></span>
                                    <div>
                                        <div class="fw-semibold">Rekomendasi cepat</div>
                                        <div class="text-muted small">Status jemur & pupuk/semprot langsung kelihatan.</div>
                                    </div>
                                </div>
                                <div class="list-group-item px-0 d-flex align-items-start gap-3">
                                    <span class="badge text-bg-light border rounded-pill p-2 mt-1"><i class="bi bi-table"></i></span>
                                    <div>
                                        <div class="fw-semibold">Prakiraan jelas</div>
                                        <div class="text-muted small">Tabel mudah dibaca dengan jam yang rapi.</div>
                                    </div>
                                </div>
                                <div class="list-group-item px-0 d-flex align-items-start gap-3">
                                    <span class="badge text-bg-light border rounded-pill p-2 mt-1"><i class="bi bi-shield-check"></i></span>
                                    <div>
                                        <div class="fw-semibold">Peringatan dini</div>
                                        <div class="text-muted small">Mode darurat muncul saat potensi hujan/badai tinggi.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-light border mt-4 mb-0" role="note">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="bi bi-info-circle mt-1"></i>
                                    <div>
                                        <div class="fw-semibold">Catatan</div>
                                        <div class="text-muted small">Halaman cuaca utama ada di route <span class="fw-semibold">/</span>.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="text-center text-muted small pt-5">
                {{ config('app.name', 'SingasariCuaca') }} • Data cuaca: Open-Meteo
            </footer>
        </main>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
