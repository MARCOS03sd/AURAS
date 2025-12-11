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

echo "\n4. Auto-registrando owner...\n";
$ownerId = getOwnerId();
if (!empty($ownerId)) {
    $ownerIdEscaped = pg_escape_string($conn, $ownerId);
    
    $checkOwner = @pg_query($conn, "SELECT COUNT(*) as cnt FROM userpublic WHERE iduser='$ownerIdEscaped'");
    $ownerExists = false;
    if ($checkOwner) {
        $row = pg_fetch_assoc($checkOwner);
        $ownerExists = ($row['cnt'] > 0);
    }
    
    if (!$ownerExists) {
        $insertOwner = @pg_query($conn, "INSERT INTO userpublic (iduser, username, name) VALUES ('$ownerIdEscaped', 'Owner', 'Owner') ON CONFLICT (iduser) DO NOTHING");
        if ($insertOwner) {
            echo "   Owner registrado automaticamente (ID: $ownerId)\n";
        } else {
            echo "   No se pudo registrar owner automaticamente\n";
        }
    } else {
        echo "   Owner ya registrado (ID: $ownerId)\n";
    }
    
    $checkAdmin = @pg_query($conn, "SELECT COUNT(*) as cnt FROM admin WHERE userid='$ownerIdEscaped'");
    $adminExists = false;
    if ($checkAdmin) {
        $row = pg_fetch_assoc($checkAdmin);
        $adminExists = ($row['cnt'] > 0);
    }
    
    if (!$adminExists) {
        $insertAdmin = @pg_query($conn, "INSERT INTO admin (userid) VALUES ('$ownerIdEscaped') ON CONFLICT (userid) DO NOTHING");
        if ($insertAdmin) {
            echo "   Owner agregado como admin\n";
        }
    } else {
        echo "   Owner ya es admin\n";
    }
} else {
    echo "   ADVERTENCIA: TELEGRAM_OWNER_ID no configurado\n";
}

echo "\n5. Configurando webhook...\n";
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

echo "\n6. Cargando usuarios desde base de datos...\n";
$premiumCount = 0;
$freeCount = 0;
$expiredCount = 0;
$adminCount = 0;
$keysCount = 0;

$currentTime = time();

$dataDir = __DIR__ . '/data';
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
    echo "   - Directorio data/ creado\n";
}

$premiumResult = @pg_query($conn, "SELECT userid, timedate, apodo FROM prmiumtime");
$premiumUsers = [];
$premiumData = [];
if ($premiumResult) {
    while ($row = pg_fetch_assoc($premiumResult)) {
        $timedate = (int)$row['timedate'];
        if ($timedate > $currentTime) {
            $premiumCount++;
            $premiumUsers[] = $row['userid'];
            $premiumData[] = [
                'userid' => $row['userid'],
                'apodo' => $row['apodo'] ?? '',
                'expires' => date('Y-m-d H:i:s', $timedate)
            ];
        } else {
            $expiredCount++;
        }
    }
}
echo "   - Usuarios Premium activos: $premiumCount\n";
if ($expiredCount > 0) {
    echo "   - Usuarios Premium expirados: $expiredCount\n";
}
if ($premiumCount > 0) {
    echo "   - IDs Premium: " . implode(", ", array_slice($premiumUsers, 0, 5)) . ($premiumCount > 5 ? "..." : "") . "\n";
}

$freeResult = @pg_query($conn, "SELECT iduser, username, name FROM userpublic");
$freeUsers = [];
$userData = [];
if ($freeResult) {
    while ($row = pg_fetch_assoc($freeResult)) {
        $freeUsers[] = $row['iduser'];
        $userData[] = [
            'id' => $row['iduser'],
            'username' => $row['username'] ?? '',
            'name' => $row['name'] ?? ''
        ];
        $freeCount++;
    }
}
echo "   - Usuarios Free registrados: $freeCount\n";
if ($freeCount > 0) {
    echo "   - IDs Free: " . implode(", ", array_slice($freeUsers, 0, 5)) . ($freeCount > 5 ? "..." : "") . "\n";
}

$adminResult = @pg_query($conn, "SELECT userid FROM admin");
$adminUsers = [];
if ($adminResult) {
    while ($row = pg_fetch_assoc($adminResult)) {
        $adminUsers[] = $row['userid'];
        $adminCount++;
    }
}
echo "   - Administradores: $adminCount\n";
if ($adminCount > 0) {
    echo "   - IDs Admin: " . implode(", ", $adminUsers) . "\n";
}

$keysResult = @pg_query($conn, "SELECT key, plan, day, timedate FROM createkey");
$keysData = [];
if ($keysResult) {
    while ($row = pg_fetch_assoc($keysResult)) {
        $timedate = isset($row['timedate']) ? (int)$row['timedate'] : 0;
        $keysData[] = [
            'key' => $row['key'],
            'plan' => $row['plan'] ?? '',
            'day' => $row['day'] ?? '',
            'timedate' => $row['timedate'] ?? '',
            'expires' => $timedate > 0 ? date('Y-m-d H:i:s', $timedate) : 'N/A'
        ];
        $keysCount++;
    }
}
echo "   - Keys registradas: $keysCount\n";

$userState = [
    'last_load' => date('Y-m-d H:i:s'),
    'premium_count' => $premiumCount,
    'premium_users' => $premiumUsers,
    'free_count' => $freeCount,
    'free_users' => $freeUsers,
    'admin_count' => $adminCount,
    'admin_users' => $adminUsers,
    'keys_count' => $keysCount
];
file_put_contents(__DIR__ . '/user_state.json', json_encode($userState, JSON_PRETTY_PRINT));
echo "   - Estado guardado en user_state.json\n";

file_put_contents($dataDir . '/users.json', json_encode($userData, JSON_PRETTY_PRINT));
echo "   - Usuarios guardados en data/users.json\n";

file_put_contents($dataDir . '/premium.json', json_encode($premiumData, JSON_PRETTY_PRINT));
echo "   - Premium guardados en data/premium.json\n";

file_put_contents($dataDir . '/keys.json', json_encode($keysData, JSON_PRETTY_PRINT));
echo "   - Keys guardadas en data/keys.json\n";

file_put_contents($dataDir . '/admins.json', json_encode($adminUsers, JSON_PRETTY_PRINT));
echo "   - Admins guardados en data/admins.json\n";

echo "\n=== Configuración completada ===\n";
echo "El bot está listo para funcionar.\n";
?>
