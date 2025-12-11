<?php
require_once __DIR__ . '/config.php';

$botToken = getenv('TELEGRAM_BOT_TOKEN') ?: getBotToken();

$domain = getenv('REPLIT_DEV_DOMAIN');
if (empty($domain)) {
    $domain = getenv('REPLIT_APP_URL');
    if (!empty($domain)) {
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = rtrim($domain, '/');
    }
}
if (empty($domain) && isset($_SERVER['HTTP_HOST'])) {
    $domain = $_SERVER['HTTP_HOST'];
}

if (empty($botToken) || $botToken === 'YOUR_BOT_TOKEN_HERE') {
    die("Error: TELEGRAM_BOT_TOKEN no configurado. Agrégalo en Secrets.\n");
}

if (empty($domain)) {
    error_log("Webhook setup: Could not determine domain");
    die("Error: No se pudo determinar el dominio. Variables disponibles:\n- REPLIT_DEV_DOMAIN: " . (getenv('REPLIT_DEV_DOMAIN') ?: 'no set') . "\n- REPLIT_APP_URL: " . (getenv('REPLIT_APP_URL') ?: 'not set') . "\n- HTTP_HOST: " . ($_SERVER['HTTP_HOST'] ?? 'not set') . "\n");
}

$webhookUrl = "https://{$domain}/index.php";

$apiUrl = "https://api.telegram.org/bot{$botToken}/setWebhook";
$params = [
    'url' => $webhookUrl,
    'allowed_updates' => json_encode(['message', 'callback_query']),
    'drop_pending_updates' => true
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);

echo "=== Configuración de Webhook ===\n";
echo "URL: {$webhookUrl}\n";
echo "HTTP Code: {$httpCode}\n";
echo "Response: " . json_encode($result, JSON_PRETTY_PRINT) . "\n";

if ($result['ok'] ?? false) {
    echo "\n✅ Webhook configurado exitosamente!\n";
    
    file_put_contents(__DIR__ . '/webhook_config.json', json_encode([
        'webhook_url' => $webhookUrl,
        'configured_at' => date('Y-m-d H:i:s'),
        'domain' => $domain
    ], JSON_PRETTY_PRINT));
} else {
    echo "\n❌ Error configurando webhook: " . ($result['description'] ?? 'Unknown error') . "\n";
}
?>
