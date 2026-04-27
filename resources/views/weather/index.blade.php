<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SingasariCuaca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        .weather-hero {
            position: relative;
            overflow: hidden;
        }

        .weather-hero__video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.55;
        }

        .weather-hero__overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
        }

        .weather-hero__content {
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        @php
            $videoFilename = $visual['video'] ?? null;
            $videoPublicPath = $videoFilename ? public_path('videos/' . $videoFilename) : null;
            $videoAvailable = $videoPublicPath && file_exists($videoPublicPath);
        @endphp

        <div class="p-5 mb-4 text-white rounded-3 {{ $visual['jumbotronClass'] }} weather-hero">
            @if($videoAvailable)
                <video class="weather-hero__video" autoplay muted loop playsinline>
                    <source src="{{ asset('videos/' . $videoFilename) }}" type="video/mp4">
                </video>
                <div class="weather-hero__overlay"></div>
            @endif

            <div class="weather-hero__content d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h1 class="display-6 mb-1">SingasariCuaca</h1>
                    <div class="fs-5 opacity-75">{{ $locationName }} • Zona waktu {{ $timezone }}</div>
                    @if($current['time_label'])
                        <div class="small opacity-75">Update: {{ $current['time_label'] }}</div>
                    @endif
                    <div class="small opacity-75">Koordinat: {{ $coordinates['lat'] }}, {{ $coordinates['lon'] }}</div>
                </div>

                <div class="text-md-end">
                    <div class="d-flex align-items-center justify-content-md-end gap-2">
                        <i class="bi {{ $visual['icon'] }} fs-2"></i>
                        <div>
                            <div class="fs-4 fw-semibold">{{ $visual['label'] }}</div>
                            <div class="small opacity-75">weathercode: {{ $visual['code'] }}</div>
                        </div>
                    </div>
                    @if($insights['emergency_mode'])
                        <span class="badge text-bg-warning mt-2">EMERGENCY MODE</span>
                    @endif
                </div>
            </div>
        </div>

        @if($insights['emergency_mode'])
            <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <div class="fw-semibold">Peringatan Dini</div>
                    <div>Potensi hujan/badai terdeteksi. Warga disarankan menunda aktivitas di sawah dan siapkan perlindungan.</div>
                </div>
            </div>
        @endif

        <div class="row g-3 mb-3">
            <div class="col-12 col-lg-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-lightbulb fs-5"></i>
                            <h2 class="h5 mb-0">Trobosan (Rekomendasi)</h2>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Status Jemur</span>
                                <span class="fw-semibold">{{ $insights['status_jemur'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Status Semprot/Pupuk</span>
                                <span class="fw-semibold">{{ $insights['status_pupuk'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-speedometer2 fs-5"></i>
                            <h2 class="h5 mb-0">Detail Cuaca</h2>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <div class="border rounded p-3 bg-white h-100">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-thermometer-half fs-4"></i>
                                        <div>
                                            <div class="text-muted small">Suhu</div>
                                            <div class="fs-5 fw-semibold">
                                                {{ is_numeric($current['temperature']) ? number_format((float)$current['temperature'], 1) : '—' }}°C
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="border rounded p-3 bg-white h-100">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-droplet fs-4"></i>
                                        <div>
                                            <div class="text-muted small">Kelembapan</div>
                                            <div class="fs-5 fw-semibold">
                                                {{ is_numeric($current['humidity']) ? (int)$current['humidity'] : '—' }}%
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="border rounded p-3 bg-white h-100">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-wind fs-4"></i>
                                        <div>
                                            <div class="text-muted small">Kecepatan Angin</div>
                                            <div class="fs-5 fw-semibold">
                                                {{ is_numeric($current['windspeed_kmh']) ? number_format((float)$current['windspeed_kmh'], 1) : '—' }} km/jam
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-table fs-5"></i>
                    <h2 class="h5 mb-0">Prakiraan 6 Jam Ke Depan</h2>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Suhu</th>
                            <th>Hujan</th>
                            <th>Prob. Hujan</th>
                            <th>Kondisi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($forecastRows as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row['time_label'] }}</td>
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
        </div>

        <footer class="text-center text-muted small py-4">
            Data cuaca: Open-Meteo • Cache untuk mengurangi request berulang
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
