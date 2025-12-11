<?php
require_once __DIR__ . '/config.php';

function autoConfigureWebhook() {
    $botToken = getenv('TELEGRAM_BOT_TOKEN');
    
    if (empty($botToken)) {
        $botToken = getBotToken();
    }
    
    if (empty($botToken)) {
        error_log("Webhook auto-config: TELEGRAM_BOT_TOKEN is not set in environment variables");
        return false;
    }
    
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
    
    $webhookConfigFile = __DIR__ . '/webhook_config.json';
    
    if (empty($botToken) || empty($domain)) {
        error_log("Webhook auto-config: Missing token or domain");
        return false;
    }
    
    $webhookUrl = "https://{$domain}/index.php";
    
    $needsUpdate = true;
    if (file_exists($webhookConfigFile)) {
        $config = json_decode(file_get_contents($webhookConfigFile), true);
        if (isset($config['domain']) && $config['domain'] === $domain) {
            $needsUpdate = false;
        }
    }
    
    if ($needsUpdate) {
        $apiUrl = "https://api.telegram.org/bot{$botToken}/setWebhook";
        $params = [
            'url' => $webhookUrl,
            'allowed_updates' => json_encode(['message', 'callback_query']),
            'drop_pending_updates' => false
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        curl_close($ch);
        
        $result = json_decode($response, true);
        
        if ($result['ok'] ?? false) {
            file_put_contents($webhookConfigFile, json_encode([
                'webhook_url' => $webhookUrl,
                'configured_at' => date('Y-m-d H:i:s'),
                'domain' => $domain
            ], JSON_PRETTY_PRINT));
            error_log("Webhook auto-configured: {$webhookUrl}");
            return true;
        } else {
            error_log("Webhook auto-config failed: " . ($result['description'] ?? 'Unknown error'));
            return false;
        }
    }
    
    return true;
}

function checkBotConfiguration() {
    $errors = [];
    
    if (empty(getenv('TELEGRAM_BOT_TOKEN'))) {
        $errors[] = "TELEGRAM_BOT_TOKEN no configurado en Secrets";
    }
    
    if (empty(getenv('TELEGRAM_OWNER_ID'))) {
        $errors[] = "TELEGRAM_OWNER_ID no configurado";
    }
    
    return $errors;
}
?>
