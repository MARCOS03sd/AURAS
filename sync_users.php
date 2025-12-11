<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db_init.php';

$dataDir = __DIR__ . '/data';
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

$conn = getDbConnection();
if (!$conn) {
    echo "   [ERROR] No se pudo conectar a la base de datos\n";
    exit(1);
}

checkDbInitialized();

$premiumFile = $dataDir . '/premium.json';
$usersFile = $dataDir . '/users.json';
$adminsFile = $dataDir . '/admins.json';
$keysFile = $dataDir . '/keys.json';

$ownerId = getOwnerId();
if (!empty($ownerId)) {
    $ownerIdEscaped = pg_escape_string($conn, strval($ownerId));
    @pg_query($conn, "INSERT INTO userpublic (iduser, username, name) VALUES ('$ownerIdEscaped', 'Owner', 'Owner') ON CONFLICT (iduser) DO NOTHING");
    @pg_query($conn, "INSERT INTO admin (userid) VALUES ('$ownerIdEscaped') ON CONFLICT (userid) DO NOTHING");
}

$restoredCount = 0;

$dbUserResult = @pg_query($conn, "SELECT COUNT(*) as cnt FROM userpublic");
$dbUserCount = 0;
if ($dbUserResult) {
    $row = pg_fetch_assoc($dbUserResult);
    $dbUserCount = (int)$row['cnt'];
}

if ($dbUserCount <= 1 && file_exists($usersFile)) {
    $fileUsers = json_decode(file_get_contents($usersFile), true);
    if (!empty($fileUsers) && is_array($fileUsers)) {
        echo "   - Restaurando " . count($fileUsers) . " usuarios desde archivo...\n";
        foreach ($fileUsers as $user) {
            if (!empty($user['id'])) {
                $iduser = pg_escape_string($conn, strval($user['id']));
                $username = pg_escape_string($conn, $user['username'] ?? '');
                $name = pg_escape_string($conn, $user['name'] ?? '');
                @pg_query($conn, "INSERT INTO userpublic (iduser, username, name) VALUES ('$iduser', '$username', '$name') ON CONFLICT (iduser) DO UPDATE SET username='$username', name='$name'");
                $restoredCount++;
            }
        }
        echo "   - $restoredCount usuarios restaurados\n";
    }
}

$currentTime = time();
$dbPremiumResult = @pg_query($conn, "SELECT COUNT(*) as cnt FROM prmiumtime WHERE CAST(timedate AS BIGINT) > $currentTime");
$dbPremiumCount = 0;
if ($dbPremiumResult) {
    $row = pg_fetch_assoc($dbPremiumResult);
    $dbPremiumCount = (int)$row['cnt'];
}

if ($dbPremiumCount == 0 && file_exists($premiumFile)) {
    $filePremium = json_decode(file_get_contents($premiumFile), true);
    if (!empty($filePremium) && is_array($filePremium)) {
        $premiumRestored = 0;
        foreach ($filePremium as $premium) {
            if (!empty($premium['userid'])) {
                $userid = pg_escape_string($conn, strval($premium['userid']));
                $apodo = pg_escape_string($conn, $premium['apodo'] ?? 'Premium');
                
                $expires = 0;
                if (!empty($premium['timedate'])) {
                    $expires = (int)$premium['timedate'];
                } elseif (!empty($premium['expires'])) {
                    $expires = strtotime($premium['expires']);
                }
                
                if ($expires > $currentTime) {
                    @pg_query($conn, "INSERT INTO prmiumtime (userid, timedate, apodo) VALUES ('$userid', '$expires', '$apodo') ON CONFLICT (userid) DO UPDATE SET timedate='$expires', apodo='$apodo'");
                    echo "   - Premium restaurado: $userid (expira: " . date('Y-m-d H:i:s', $expires) . ")\n";
                    $premiumRestored++;
                }
            }
        }
        if ($premiumRestored > 0) {
            echo "   - $premiumRestored usuarios premium restaurados\n";
        }
    }
}

$dbAdminResult = @pg_query($conn, "SELECT COUNT(*) as cnt FROM admin");
$dbAdminCount = 0;
if ($dbAdminResult) {
    $row = pg_fetch_assoc($dbAdminResult);
    $dbAdminCount = (int)$row['cnt'];
}

if ($dbAdminCount <= 1 && file_exists($adminsFile)) {
    $fileAdmins = json_decode(file_get_contents($adminsFile), true);
    if (!empty($fileAdmins) && is_array($fileAdmins)) {
        $adminsRestored = 0;
        foreach ($fileAdmins as $adminId) {
            if (!empty($adminId)) {
                $adminIdEscaped = pg_escape_string($conn, strval($adminId));
                @pg_query($conn, "INSERT INTO admin (userid) VALUES ('$adminIdEscaped') ON CONFLICT (userid) DO NOTHING");
                $adminsRestored++;
            }
        }
        echo "   - Admins sincronizados desde archivo ($adminsRestored)\n";
    }
}

$dbKeysResult = @pg_query($conn, "SELECT COUNT(*) as cnt FROM createkey");
$dbKeysCount = 0;
if ($dbKeysResult) {
    $row = pg_fetch_assoc($dbKeysResult);
    $dbKeysCount = (int)$row['cnt'];
}

if ($dbKeysCount == 0 && file_exists($keysFile)) {
    $fileKeys = json_decode(file_get_contents($keysFile), true);
    if (!empty($fileKeys) && is_array($fileKeys)) {
        $keysRestored = 0;
        foreach ($fileKeys as $key) {
            if (!empty($key['key'])) {
                $keyVal = pg_escape_string($conn, $key['key']);
                $timedate = isset($key['timedate']) ? (int)$key['timedate'] : 0;
                if ($timedate > 0) {
                    @pg_query($conn, "INSERT INTO createkey (key, timedate) VALUES ('$keyVal', '$timedate') ON CONFLICT (key) DO NOTHING");
                    $keysRestored++;
                }
            }
        }
        if ($keysRestored > 0) {
            echo "   - Keys restauradas desde archivo ($keysRestored)\n";
        }
    }
}

$premiumResult = @pg_query($conn, "SELECT userid, timedate, apodo FROM prmiumtime WHERE CAST(timedate AS BIGINT) > $currentTime");
$premiumUsers = [];
$premiumData = [];
if ($premiumResult) {
    while ($row = pg_fetch_assoc($premiumResult)) {
        $timedate = (int)$row['timedate'];
        $premiumUsers[] = strval($row['userid']);
        $premiumData[] = [
            'userid' => strval($row['userid']),
            'apodo' => $row['apodo'] ?? 'Premium',
            'timedate' => $timedate,
            'expires' => date('Y-m-d H:i:s', $timedate)
        ];
    }
}

$freeResult = @pg_query($conn, "SELECT iduser, username, name FROM userpublic");
$freeUsers = [];
$userData = [];
if ($freeResult) {
    while ($row = pg_fetch_assoc($freeResult)) {
        $freeUsers[] = strval($row['iduser']);
        $userData[] = [
            'id' => strval($row['iduser']),
            'username' => $row['username'] ?? '',
            'name' => $row['name'] ?? ''
        ];
    }
}

$adminResult = @pg_query($conn, "SELECT userid FROM admin");
$adminUsers = [];
if ($adminResult) {
    while ($row = pg_fetch_assoc($adminResult)) {
        $adminUsers[] = strval($row['userid']);
    }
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
    }
}

if (!empty($userData)) {
    file_put_contents($usersFile, json_encode($userData, JSON_PRETTY_PRINT));
}
file_put_contents($premiumFile, json_encode($premiumData, JSON_PRETTY_PRINT));
file_put_contents($adminsFile, json_encode($adminUsers, JSON_PRETTY_PRINT));
file_put_contents($keysFile, json_encode($keysData, JSON_PRETTY_PRINT));

$userState = [
    'last_sync' => date('Y-m-d H:i:s'),
    'premium_count' => count($premiumUsers),
    'premium_users' => $premiumUsers,
    'free_count' => count($freeUsers),
    'free_users' => $freeUsers,
    'admin_count' => count($adminUsers),
    'admin_users' => $adminUsers,
    'keys_count' => count($keysData)
];
file_put_contents(__DIR__ . '/user_state.json', json_encode($userState, JSON_PRETTY_PRINT));

echo "   - Premium: " . count($premiumUsers) . " activos\n";
echo "   - Usuarios: " . count($freeUsers) . " registrados\n";
echo "   - Admins: " . count($adminUsers) . "\n";
echo "   - Keys: " . count($keysData) . "\n";
?>
