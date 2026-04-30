<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SingasariCuaca - Konfigurasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-body-tertiary">
    <nav class="navbar bg-body shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ url('/') }}">SingasariCuaca</a>
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="h4 mb-3">SingasariCuaca</h1>
                <div class="alert alert-warning mb-3" role="alert">
                    <div class="fw-semibold">Konfigurasi dibutuhkan</div>
                    <div>{{ $message }}</div>
                </div>

                <p class="mb-2">Silakan isi variabel berikut di file <code>.env</code>:</p>
                <pre class="bg-white border rounded p-3 mb-3"><code>WEATHER_LAT=-7.9900
WEATHER_LON=112.6260
WEATHER_TIMEZONE=Asia/Jakarta</code></pre>

                <p class="text-muted mb-0">Setelah diisi, refresh halaman ini.</p>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
