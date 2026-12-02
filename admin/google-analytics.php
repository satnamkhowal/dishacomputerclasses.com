<?php
// Admin-only GA4 OAuth connection. Secrets must be injected by the host.
require_once dirname(__DIR__) . '/includes/network-leads.php';
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
header('X-Robots-Tag: noindex, nofollow, noarchive');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'");
if (($_SERVER['HTTPS'] ?? '') !== 'on') {
    http_response_code(400);
    exit('HTTPS required.');
}
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['secure' => true, 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
nl_auth();
function je_oauth_h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function je_oauth_save(string $path, string $key, array $tokens): void {
    $iv = random_bytes(12);
    $tag = '';
    $cipher = openssl_encrypt(json_encode($tokens, JSON_THROW_ON_ERROR), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    if ($cipher === false) throw new RuntimeException('Encryption failed.');
    $tmp = tempnam(dirname($path), '.oauth-');
    if ($tmp === false) throw new RuntimeException('Token storage unavailable.');
    try {
        if (!chmod($tmp, 0600) || file_put_contents($tmp, base64_encode($iv . $tag . $cipher), LOCK_EX) === false || !rename($tmp, $path)) {
            throw new RuntimeException('Token storage failed.');
        }
    } finally {
        if (is_file($tmp)) unlink($tmp);
    }
}
$error = '';
$message = '';
$connected = false;
try {
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    if (!is_file($autoload)) throw new RuntimeException('Install Composer dependencies before connecting.');
    require_once $autoload;
    $clientId = getenv('JE_GOOGLE_CLIENT_ID') ?: '';
    $secret = getenv('JE_GOOGLE_CLIENT_SECRET') ?: '';
    $path = getenv('JE_GOOGLE_TOKEN_FILE') ?: '';
    $key = base64_decode(getenv('JE_GOOGLE_TOKEN_KEY') ?: '', true);
    $dir = $path !== '' ? realpath(dirname($path)) : false;
    $root = realpath($_SERVER['DOCUMENT_ROOT'] ?? dirname(__DIR__));
    if (!$clientId || !$secret || !is_string($key) || strlen($key) !== 32 || !$dir || !$root || $path[0] !== '/' || $dir === $root || strpos($dir . '/', $root . '/') === 0 || is_link($path)) {
        throw new RuntimeException('Configure hosting secrets and a private token directory outside the web root.');
    }
    $path = $dir . '/' . basename($path);
    $client = new Google\Client();
    $client->setClientId($clientId);
    $client->setClientSecret($secret);
    $client->setRedirectUri('https://dishacomputerclasses.com/admin/google-analytics.php');
    $client->setScopes(['https://www.googleapis.com/auth/analytics.readonly']);
    $client->setAccessType('offline');
    $client->setPrompt('consent');
    $client->setLoginHint('dishacomputerclassespvtltd@gmail.com');
    if (!isset($_SESSION['je_oauth_csrf'])) $_SESSION['je_oauth_csrf'] = bin2hex(random_bytes(32));
    if (isset($_GET['code']) || isset($_GET['error'])) {
        $pending = $_SESSION['je_oauth_pending'] ?? [];
        unset($_SESSION['je_oauth_pending']);
        if (!is_string($_GET['state'] ?? null) || empty($pending['state']) || !hash_equals($pending['state'], $_GET['state']) || time() - ($pending['time'] ?? 0) > 600) {
            throw new RuntimeException('Authorization expired or state mismatch. Start again.');
        }
        if (isset($_GET['error'])) throw new RuntimeException('Google authorization was not completed.');
        if (!is_string($_GET['code'])) throw new RuntimeException('Invalid authorization response.');
        $tokens = $client->fetchAccessTokenWithAuthCode($_GET['code']);
        if (isset($tokens['error']) || empty($tokens['access_token']) || empty($tokens['refresh_token'])) {
            throw new RuntimeException('Google did not return an offline connection. Retry authorization.');
        }
        // Verify the selected Google account can read the intended property before persisting.
        $client->setAccessToken($tokens);
        $http = $client->authorize();
        $http->post('https://analyticsdata.googleapis.com/v1beta/properties/514983206:runReport', [
            'json' => ['dateRanges' => [['startDate' => '7daysAgo', 'endDate' => 'yesterday']], 'metrics' => [['name' => 'sessions']], 'limit' => 1],
            'timeout' => 20
        ]);
        je_oauth_save($path, $key, $tokens);
        header('Location: /admin/google-analytics.php?connected=1', true, 303);
        exit;
    }
    $connected = is_file($path);
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['je_oauth_csrf'], $_POST['csrf'])) {
            throw new RuntimeException('Invalid request.');
        }
        if (($_POST['action'] ?? '') === 'connect') {
            $state = bin2hex(random_bytes(32));
            $_SESSION['je_oauth_pending'] = ['state' => $state, 'time' => time()];
            $client->setState($state);
            header('Location: ' . $client->createAuthUrl(), true, 303);
            exit;
        }
        if (($_POST['action'] ?? '') === 'report' && $connected) {
            $raw = base64_decode((string)file_get_contents($path), true);
            if ($raw === false || strlen($raw) < 29) throw new RuntimeException('Invalid token storage.');
            $plain = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
            if ($plain === false) throw new RuntimeException('Token decryption failed.');
            $tokens = json_decode($plain, true, 512, JSON_THROW_ON_ERROR);
            $client->setAccessToken($tokens);
            if ($client->isAccessTokenExpired()) {
                $fresh = $client->fetchAccessTokenWithRefreshToken($tokens['refresh_token']);
                if (isset($fresh['error']) || empty($fresh['access_token'])) throw new RuntimeException('Reconnect Google Analytics.');
                $tokens = array_merge($tokens, $fresh);
                $client->setAccessToken($tokens);
                je_oauth_save($path, $key, $tokens);
            }
            $response = $client->authorize()->post('https://analyticsdata.googleapis.com/v1beta/properties/514983206:runReport', [
                'json' => ['dateRanges' => [['startDate' => '7daysAgo', 'endDate' => 'yesterday']], 'metrics' => [['name' => 'sessions'], ['name' => 'activeUsers']], 'limit' => 1],
                'timeout' => 20
            ]);
            $report = json_decode((string)$response->getBody(), true, 512, JSON_THROW_ON_ERROR);
            $values = $report['rows'][0]['metricValues'] ?? [];
            $message = 'Last 7 complete days — Sessions: ' . (int)($values[0]['value'] ?? 0) . '; Active users: ' . (int)($values[1]['value'] ?? 0);
        }
    }
} catch (Throwable $e) {
    // Never output provider errors, tokens, paths or credentials.
    $error = 'Connection unavailable. Check hosting configuration, API access and authorization; then retry.';
    if (!class_exists('Google\\Client')) $error = 'Install Composer dependencies and configure hosting secrets before connecting.';
}
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Google Analytics | Disha Computer Classes Admin</title>
<style>body{font:16px system-ui;max-width:720px;margin:48px auto;padding:20px;color:#172033}button{padding:12px 18px;cursor:pointer}p{line-height:1.6}</style></head>
<body><h1>Google Analytics</h1><p>Disha Computer Classes · Property 514983206</p>
<p>Read-only analytics access. Google authorization does not replace your website admin login.</p>
<?php if ($error): ?><p role="alert"><?= je_oauth_h($error) ?></p><?php endif ?>
<?php if ($message): ?><p role="status"><?= je_oauth_h($message) ?></p><?php endif ?>
<?php if (!$error): ?>
<p><?= $connected ? 'A saved connection is available. Run a report to verify access.' : 'Google Analytics is not connected.' ?></p>
<form method="post" action="/admin/google-analytics.php"><input type="hidden" name="csrf" value="<?= je_oauth_h($_SESSION['je_oauth_csrf']) ?>">
<button name="action" value="connect"><?= $connected ? 'Reconnect Google Analytics' : 'Connect Google Analytics' ?></button>
<?php if ($connected): ?><button name="action" value="report">Verify and load report</button><?php endif ?>
</form><?php endif ?>
<p><a href="https://myaccount.google.com/connections">Manage or revoke access in your Google account</a></p>
</body></html>
