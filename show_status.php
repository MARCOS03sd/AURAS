<?php
require_once __DIR__ . '/config.php';

echo "==========================================\n";
echo "   ESTADO DEL BOT\n";
echo "==========================================\n";

$stateFile = __DIR__ . '/user_state.json';
if (file_exists($stateFile)) {
    $state = json_decode(file_get_contents($stateFile), true);
    if ($state) {
        echo "\n";
        echo "Ultima sincronizacion: " . ($state['last_sync'] ?? $state['last_load'] ?? 'N/A') . "\n";
        echo "\n";
        echo "USUARIOS:\n";
        echo "  - Premium activos: " . ($state['premium_count'] ?? 0) . "\n";
        if (!empty($state['premium_users'])) {
            echo "    IDs: " . implode(", ", array_slice($state['premium_users'], 0, 5));
            if (count($state['premium_users']) > 5) echo "...";
            echo "\n";
        }
        echo "  - Usuarios registrados: " . ($state['free_count'] ?? 0) . "\n";
        echo "  - Administradores: " . ($state['admin_count'] ?? 0) . "\n";
        if (!empty($state['admin_users'])) {
            echo "    IDs: " . implode(", ", $state['admin_users']) . "\n";
        }
        echo "  - Keys disponibles: " . ($state['keys_count'] ?? 0) . "\n";
    }
} else {
    echo "\n[INFO] No hay estado guardado todavia\n";
}

echo "\nARCHIVOS DE DATOS:\n";
$dataDir = __DIR__ . '/data';
$files = ['users.json', 'premium.json', 'admins.json', 'keys.json'];
foreach ($files as $file) {
    $path = $dataDir . '/' . $file;
    if (file_exists($path)) {
        $data = json_decode(file_get_contents($path), true);
        $count = is_array($data) ? count($data) : 0;
        echo "  - $file: $count registros\n";
    } else {
        echo "  - $file: [No existe]\n";
    }
}

echo "\nOWNER ID: " . getOwnerId() . "\n";

$conn = getDbConnection();
if ($conn) {
    echo "DATABASE: Conectada\n";
} else {
    echo "DATABASE: [ERROR] Sin conexion\n";
}

$webhookFile = __DIR__ . '/webhook_config.json';
if (file_exists($webhookFile)) {
    $webhook = json_decode(file_get_contents($webhookFile), true);
    echo "WEBHOOK: " . ($webhook['webhook_url'] ?? 'No configurado') . "\n";
} else {
    echo "WEBHOOK: No configurado\n";
}

echo "\n==========================================\n";
?>
