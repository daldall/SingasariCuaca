<?php

namespace App\Console\Commands;

use App\Models\WhatsappSubscriber;
use App\Services\WeatherService;
use App\Services\WhatsAppGateway;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

class SendWeatherWhatsappAlerts extends Command
{
    protected $signature = 'weather:send-wa-alerts {--dry-run : Jangan kirim ke gateway, hanya tampilkan output}';

    protected $description = 'Kirim peringatan WhatsApp massal jika prediksi hujan 1 jam ke depan tinggi.';

    public function handle(WeatherService $weatherService, WhatsAppGateway $gateway): int
    {
        try {
            $forecast = $weatherService->getForecast();
        } catch (\RuntimeException $e) {
            $this->warn($e->getMessage());

            return self::SUCCESS;
        }

        $timezone = (string) Arr::get($forecast, 'timezone', config('weather.open_meteo.timezone', 'Asia/Jakarta'));
        $hourlyIndex = $weatherService->findHourlyIndex($forecast) ?? 0;

        $hourlyTimes = Arr::get($forecast, 'hourly.time', []);
        $hourlyProb = Arr::get($forecast, 'hourly.precipitation_probability', []);

        $checkIndex = $hourlyIndex + 1; // "dalam 1 jam ke depan" → jam berikutnya
        $timeIso = is_array($hourlyTimes) ? ($hourlyTimes[$checkIndex] ?? null) : null;
        $probability = is_array($hourlyProb) ? ($hourlyProb[$checkIndex] ?? null) : null;
        $probability = is_numeric($probability) ? (int) $probability : null;

        if ($timeIso === null) {
            $this->warn('Tidak ada data hourly untuk 1 jam ke depan.');

            return self::SUCCESS;
        }

        if ($probability === null) {
            $this->warn('Field precipitation_probability tidak tersedia dari API (cek config/weather.php).');

            return self::SUCCESS;
        }

        $this->info("Cek peluang hujan @ {$timeIso} ({$timezone}) = {$probability}%");

        if ($probability < 80) {
            $this->info('Belum memenuhi ambang > 80%. Tidak ada notifikasi dikirim.');

            return self::SUCCESS;
        }

        // Hindari spam: kirim maksimal sekali untuk time slot yang sama.
        $lockKey = 'wa_alert_sent:' . $timeIso;
        if (!Cache::add($lockKey, true, now()->addHours(3))) {
            $this->info('Peringatan untuk slot waktu ini sudah pernah dikirim.');

            return self::SUCCESS;
        }

        $subscribers = WhatsappSubscriber::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get(['phone_number', 'name']);

        if ($subscribers->isEmpty()) {
            $this->warn('Tidak ada nomor WhatsApp aktif di database.');

            return self::SUCCESS;
        }

        $message = "[SingasariCuaca] PERINGATAN: Peluang hujan dalam 1 jam ke depan diprediksi {$probability}%. "
            . 'Harap waspada dan siapkan perlindungan.';

        $dryRun = (bool) $this->option('dry-run');
        $sent = 0;
        $failed = 0;

        foreach ($subscribers as $subscriber) {
            $to = (string) $subscriber->phone_number;

            if ($dryRun) {
                $this->line("[DRY RUN] Kirim ke {$to}: {$message}");
                $sent++;
                continue;
            }

            $ok = $gateway->sendMessage($to, $message);
            $ok ? $sent++ : $failed++;
        }

        $this->info("Selesai. Berhasil: {$sent}, Gagal: {$failed}");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
