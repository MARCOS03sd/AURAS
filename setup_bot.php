<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db_init.php';
require_once __DIR__ . '/auto_setup.php';

echo "=== Bot Setup Script ===\n\n";

echo "1. Verificando configuracion del token...\n";
$token = getBotToken();
if (empty($token)) {
    echo "   ADVERTENCIA: Token no configurado. Configura TELEGRAM_BOT_TOKEN en los secretos.\n";
    echo "   La base de datos se creara de todas formas...\n";
} else {
    echo "   Token configurado correctamente\n";
}

echo "\n2. Inicializando base de datos...\n";
$conn = getDbConnection();
if (!$conn) {
    echo "   ERROR: No se pudo conectar a la base de datos\n";
    echo "   Verifica las variables de entorno PGHOST, PGUSER, PGPASSWORD, PGDATABASE\n";
    exit(1);
} else {
    echo "   Conexión a PostgreSQL establecida\n";
}

$dbInit = initializeDatabase();
if ($dbInit) {
    echo "   Tablas creadas/verificadas correctamente\n";
} else {
    echo "   ERROR: No se pudieron crear las tablas\n";
    exit(1);
}

echo "\n3. Verificando tablas existentes...\n";
$tables = [
    'users', 'prmiumtime', 'gater_status', 'contador', 'antispam', 
    'antispampremiun', 'grupos', 'admin', 'amx_cookie', 'gruoptime', 
    'bins', 'createkey', 'ban', 'userpublic', 'creditos', 'userrita', 
    'gateroff', 'antispma_v2'
];

foreach ($tables as $table) {
    $result = @pg_query($conn, "SELECT COUNT(*) as cnt FROM information_schema.tables WHERE table_schema = 'public' AND table_name = '$table'");
    if ($result) {
        $row = pg_fetch_assoc($result);
        $status = $row['cnt'] > 0 ? "OK" : "FALTA";
        echo "   - $table: $status\n";
    }
}

echo "\n4. Configurando webhook...\n";
$webhookResult = autoConfigureWebhook();
if ($webhookResult) {
    echo "   Webhook configurado correctamente\n";
    $configFile = __DIR__ . '/webhook_config.json';
    if (file_exists($configFile)) {
        $config = json_decode(file_get_contents($configFile), true);
        echo "   URL: " . ($config['webhook_url'] ?? 'No disponible') . "\n";
    }
} else {
    echo "   ADVERTENCIA: No se pudo configurar el webhook automáticamente\n";
    echo "   Ejecuta setup_webhook.php manualmente cuando el servidor esté listo\n";
}

echo "\n=== Configuración completada ===\n";
echo "El bot está listo para funcionar.\n";
?>
