<?php
// CONTROLLER: Open-Meteo weather (free, no key) turned into disease risks.
class WeatherController {
    public function api(): void {
        $url = 'https://api.open-meteo.com/v1/forecast?latitude=' . LAT . '&longitude=' . LON
             . '&current=temperature_2m,relative_humidity_2m&hourly=soil_moisture_0_to_1cm&daily=precipitation_sum&timezone=auto&forecast_days=1';
        $raw = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 5]]));
        $w = $raw ? json_decode($raw, true) : null;
        if (!$w || !isset($w['current'])) json_out(['ok' => false]);

        $t = $w['current']['temperature_2m']; $h = $w['current']['relative_humidity_2m']; $r = $w['daily']['precipitation_sum'][0] ?? 0;
        $soil = null; $hour = substr($w['current']['time'] ?? '', 0, 13);
        foreach (($w['hourly']['time'] ?? []) as $i => $tm) if (str_starts_with($tm, $hour)) $soil = $w['hourly']['soil_moisture_0_to_1cm'][$i] ?? null;

        $risks = [];
        if ($t <= 24 && ($h >= 80 || $r >= 2)) $risks[] = ['disease' => 'Late Blight', 'level' => ($h >= 85 && $r >= 1) ? 'High' : 'Medium', 'reason' => 'Cool, wet weather spreads it fast'];
        if ($t > 24 && $t <= 34 && $h >= 70) $risks[] = ['disease' => 'Early Blight', 'level' => ($h >= 80 && $r >= 1) ? 'High' : 'Medium', 'reason' => 'Warm, humid weather favors it'];
        if ($t >= 30 && $h < 60) $risks[] = ['disease' => 'Pests (e.g. armyworm, flea beetle)', 'level' => 'Medium', 'reason' => 'Hot, dry spells raise pest activity'];
        json_out(['ok' => true, 'temp' => $t, 'humidity' => $h, 'rain' => $r, 'soil' => $soil === null ? null : round($soil * 100), 'risks' => $risks]);
    }
}
