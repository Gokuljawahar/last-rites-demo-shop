<?php

// Runs every ten minutes from cron. Posts each due job to the shop once.
$jobs  = require __DIR__ . '/jobs.php';
$shop  = rtrim(getenv('SHOP_URL'), '/');
$state = '/srv/shop/writable/worker-' . date('Y-m') . '.done';
$done  = is_file($state) ? file($state, FILE_IGNORE_NEW_LINES) : [];

foreach ($jobs as $name => $job) {
    if (! $job['enabled'] || in_array($name, $done, true)) {
        continue;
    }
    if (date('j') !== '1' || ! in_array((int) date('n'), $job['months'], true)) {
        continue;
    }

    $url = $shop . '/' . $job['area'] . '/' . $job['verb'] . $job['noun'];
    if (request($url, formToken($shop)) === 200) {
        file_put_contents($state, $name . PHP_EOL, FILE_APPEND);
    }
}

function request(string $url, ?string $token, ?string &$body = null): int
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_COOKIEFILE => '/srv/shop/ops/session.jar', CURLOPT_RETURNTRANSFER => true]);
    if ($token !== null) {
        curl_setopt_array($ch, [CURLOPT_POSTFIELDS => '', CURLOPT_HTTPHEADER => ['X-CSRF-TOKEN: ' . $token]]);
    }
    $body = curl_exec($ch);

    return curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
}

/** The shop refuses a POST without the token it puts in its own forms. */
function formToken(string $shop): string
{
    request($shop . '/home/changePassword', null, $html);
    preg_match('/name="csrf_ospos_v4" value="([^"]+)"/', (string) $html, $m);

    return $m[1] ?? '';
}
