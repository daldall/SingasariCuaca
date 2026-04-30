<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SingasariCuaca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">
    @php
        $videoFilename = $visual['video'] ?? null;
        $videoPublicPath = $videoFilename ? public_path('videos/' . $videoFilename) : null;
        $videoAvailable = $videoPublicPath && file_exists($videoPublicPath);

        $jemurOk = is_string($insights['status_jemur'] ?? null) && str_contains($insights['status_jemur'], 'AMAN');
        $pupukOk = is_string($insights['status_pupuk'] ?? null) && str_contains($insights['status_pupuk'], 'IDEAL');

        $tempDisplay = is_numeric($current['temperature']) ? number_format((float) $current['temperature'], 1) . '°C' : '—';
        $humidityDisplay = is_numeric($current['humidity']) ? (int) $current['humidity'] . '%' : '—';
        $windDisplay = is_numeric($current['windspeed_kmh']) ? number_format((float) $current['windspeed_kmh'], 1) . ' km/jam' : '—';
    @endphp

    <nav class="navbar navbar-expand-lg bg-body shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ url('/') }}">
                <i class="bi bi-cloud-sun"></i>
                <span>SingasariCuaca</span>
            </a>

            <div class="ms-auto d-flex align-items-center gap-2">
                @if($current['time_label'])
                    <span class="text-muted small d-none d-md-inline">Update: {{ $current['time_label'] }}</span>
                @endif
                <a class="btn btn-outline-secondary btn-sm" href="{{ url('/') }}" aria-label="Refresh data">
                    <i class="bi bi-arrow-clockwise"></i>
                    <span class="d-none d-sm-inline">Refresh</span>
                </a>
                <span class="badge text-bg-light border">{{ $locationName }}</span>
                @if($insights['emergency_mode'])
                    <span class="badge text-bg-warning">Mode Darurat</span>
                @endif
            </div>
        </div>
    </nav>

    <main class="container py-4 py-lg-5">
        <section class="card border-0 shadow-sm overflow-hidden mb-4 {{ $visual['jumbotronClass'] }} bg-gradient text-white position-relative">
            @if($videoAvailable)
                <video class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover opacity-50" autoplay muted loop playsinline>
                    <source src="{{ asset('videos/' . $videoFilename) }}" type="video/mp4">
                </video>
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25"></div>
            @endif

            <div class="card-body p-4 p-md-5 position-relative z-1">
                <div class="row gy-4 align-items-center">
                    <div class="col-12 col-md-8">
                        <h1 class="display-6 mb-1">SingasariCuaca</h1>
                        <div class="lead mb-3">{{ $locationName }} • Zona waktu {{ $timezone }}</div>

                        <div class="d-flex flex-column gap-1 small opacity-75 mb-3">
                            @if($current['time_label'])
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-clock"></i>
                                    <span>Update: {{ $current['time_label'] }}</span>
                                </div>
                            @endif
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-geo-alt"></i>
                                <span>Koordinat: {{ $coordinates['lat'] }}, {{ $coordinates['lon'] }}</span>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-light btn-sm" href="#prakiraan">
                                <i class="bi bi-table"></i>
                                Lihat Prakiraan
                            </a>
                            @if($insights['emergency_mode'])
                                <span class="btn btn-outline-light btn-sm disabled" aria-disabled="true">
                                    <i class="bi bi-exclamation-triangle"></i>
                                    Waspada
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="col-12 col-md-4 text-md-end">
                        <div class="d-flex flex-column align-items-start align-items-md-end gap-2">
                            <div class="d-inline-flex align-items-center gap-3">
                                <i class="bi {{ $visual['icon'] }} fs-1"></i>
                                <div>
                                    <div class="h4 mb-0 fw-semibold">{{ $visual['label'] }}</div>
                                    <div class="small opacity-75">weathercode: {{ $visual['code'] }}</div>
                                </div>
                            </div>

                            <div class="display-5 fw-semibold lh-1">{{ $tempDisplay }}</div>
                            <div class="small opacity-75">Kelembapan {{ $humidityDisplay }} • Angin {{ $windDisplay }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if($insights['emergency_mode'])
            <div class="alert alert-danger d-flex align-items-start gap-2 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <div class="fw-semibold">Peringatan Dini</div>
                    <div>Potensi hujan/badai terdeteksi. Warga disarankan menunda aktivitas di sawah dan siapkan perlindungan.</div>
                </div>
            </div>
        @endif

        <section class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-3">
                            <div class="flex-shrink-0">
                                <span class="badge text-bg-light border rounded-pill p-2">
                                    <i class="bi bi-thermometer-half fs-5"></i>
                                </span>
                            </div>
                            <div>
                                <div class="text-muted small">Suhu</div>
                                <div class="fs-4 fw-semibold">
                                    {{ $tempDisplay }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-3">
                            <div class="flex-shrink-0">
                                <span class="badge text-bg-light border rounded-pill p-2">
                                    <i class="bi bi-droplet fs-5"></i>
                                </span>
                            </div>
                            <div>
                                <div class="text-muted small">Kelembapan</div>
                                <div class="fs-4 fw-semibold">
                                    {{ $humidityDisplay }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-3">
                            <div class="flex-shrink-0">
                                <span class="badge text-bg-light border rounded-pill p-2">
                                    <i class="bi bi-wind fs-5"></i>
                                </span>
                            </div>
                            <div>
                                <div class="text-muted small">Kecepatan Angin</div>
                                <div class="fs-4 fw-semibold">
                                    {{ $windDisplay }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="row g-3 mb-4">
            <div class="col-12 col-lg-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-lightbulb"></i>
                            <h2 class="h5 mb-0">Rekomendasi Cepat</h2>
                        </div>

                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <span class="text-muted">Status Jemur</span>
                                <span class="badge {{ $jemurOk ? 'text-bg-success' : 'text-bg-danger' }} text-wrap text-center">
                                    {{ $insights['status_jemur'] }}
                                </span>
                            </div>
                            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <span class="text-muted">Status Semprot/Pupuk</span>
                                <span class="badge {{ $pupukOk ? 'text-bg-success' : 'text-bg-secondary' }} text-wrap text-center">
                                    {{ $insights['status_pupuk'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-info-circle"></i>
                            <h2 class="h5 mb-0">Catatan</h2>
                        </div>

                        <ul class="mb-0 text-muted small">
                            <li>Status jemur: aman bila 3 jam ke depan tidak ada hujan.</li>
                            <li>Status pupuk/semprot: ideal bila angin &lt; 15 km/jam.</li>
                            <li>Data cuaca dari Open-Meteo dan di-cache untuk mengurangi request berulang.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="card shadow-sm" id="prakiraan">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-table"></i>
                    <h2 class="h5 mb-0">Prakiraan 6 Jam Ke Depan</h2>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped table-sm align-middle mb-0">
                        <caption class="text-muted small">Tabel prakiraan ringkas 6 jam ke depan.</caption>
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Waktu</th>
                            <th scope="col">Suhu</th>
                            <th scope="col">Hujan</th>
                            <th scope="col">Prob. Hujan</th>
                            <th scope="col">Kondisi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($forecastRows as $row)
                            <tr>
                                <td class="fw-semibold text-nowrap">{{ $row['time_label'] }}</td>
                                <td>{{ is_numeric($row['temperature']) ? number_format((float)$row['temperature'], 1) : '—' }}°C</td>
                                <td>{{ number_format((float)$row['rain_mm'], 1) }} mm</td>
                                <td>{{ $row['probability'] !== null ? $row['probability'].'%' : '—' }}</td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-2">
                                        <i class="bi {{ $row['weather']['icon'] }}"></i>
                                        <span>{{ $row['weather']['label'] }}</span>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted">Data prakiraan belum tersedia.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <footer class="text-center text-muted small py-4">
            SingasariCuaca • Data: Open-Meteo
        </footer>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
