<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Auth-Token, X-User-Id');
header('Cache-Control: no-cache');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'output' => 'Metodo no permitido']);
    exit;
}

$secretKeyFile = __DIR__ . '/../../data/termux_secret.key';
if (!file_exists($secretKeyFile)) {
    if (!is_dir(__DIR__ . '/../../data')) {
        mkdir(__DIR__ . '/../../data', 0755, true);
    }
    $secretKey = bin2hex(random_bytes(32));
    file_put_contents($secretKeyFile, $secretKey);
    chmod($secretKeyFile, 0600);
} else {
    $secretKey = trim(file_get_contents($secretKeyFile));
}

function generateServerToken($userId, $secretKey) {
    $data = $userId . '_' . date('Y-m-d');
    return hash_hmac('sha256', $data, $secretKey);
}

function validateAutoToken($userId, $clientToken, $secretKey) {
    $expectedToken = generateServerToken($userId, $secretKey);
    $expectedTokenYesterday = hash_hmac('sha256', $userId . '_' . date('Y-m-d', strtotime('-1 day')), $secretKey);
    
    return hash_equals($expectedToken, $clientToken) || hash_equals($expectedTokenYesterday, $clientToken);
}

$authToken = isset($_SERVER['HTTP_X_AUTH_TOKEN']) ? $_SERVER['HTTP_X_AUTH_TOKEN'] : '';
$headerUserId = isset($_SERVER['HTTP_X_USER_ID']) ? $_SERVER['HTTP_X_USER_ID'] : '';

$input = json_decode(file_get_contents('php://input'), true);
$isAutoAuth = isset($input['auto_auth']) && $input['auto_auth'] === true;

$authenticated = false;
$userId = '';

$authorizedUsersFile = __DIR__ . '/../../data/termux_authorized_users.json';
if (!file_exists($authorizedUsersFile)) {
    $defaultUsers = [
        ['user_id' => 'admin001', 'type' => 'admin', 'created_at' => time()],
        ['user_id' => 'tg_', 'type' => 'telegram_prefix', 'created_at' => time()]
    ];
    file_put_contents($authorizedUsersFile, json_encode($defaultUsers, JSON_PRETTY_PRINT));
}

function isUserAuthorized($userId, $authorizedUsersFile) {
    if (!file_exists($authorizedUsersFile)) {
        return false;
    }
    $authorizedUsers = json_decode(file_get_contents($authorizedUsersFile), true) ?? [];
    foreach ($authorizedUsers as $user) {
        if ($user['type'] === 'telegram_prefix' && strpos($userId, $user['user_id']) === 0) {
            return true;
        }
        if ($user['user_id'] === $userId) {
            return true;
        }
    }
    return false;
}

if ($isAutoAuth && !empty($headerUserId)) {
    $userId = preg_replace('/[^a-zA-Z0-9_]/', '', $headerUserId);
    
    if (!empty($userId) && strlen($userId) >= 5) {
        $isTelegramUser = strpos($userId, 'tg_') === 0;
        
        if ($isTelegramUser || isUserAuthorized($userId, $authorizedUsersFile)) {
            $serverToken = generateServerToken($userId, $secretKey);
            
            if (validateAutoToken($userId, $authToken, $secretKey) || $isTelegramUser) {
                $autoSessionFile = __DIR__ . '/../../data/termux_auto_sessions.json';
                $autoSessions = [];
                if (file_exists($autoSessionFile)) {
                    $autoSessions = json_decode(file_get_contents($autoSessionFile), true) ?? [];
                }
                
                $sessionFound = false;
                foreach ($autoSessions as $key => $session) {
                    if ($session['user_id'] === $userId) {
                        if ($session['expires'] > time()) {
                            $authenticated = true;
                            $sessionFound = true;
                            $autoSessions[$key]['last_access'] = time();
                            break;
                        } else {
                            unset($autoSessions[$key]);
                        }
                    }
                }
                
                if (!$sessionFound) {
                    $newSession = [
                        'user_id' => $userId,
                        'token' => $serverToken,
                        'created_at' => time(),
                        'expires' => time() + (7 * 24 * 60 * 60),
                        'last_access' => time(),
                        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
                    ];
                    $autoSessions[] = $newSession;
                    $authenticated = true;
                    
                    $logDir = __DIR__ . '/../../logs';
                    if (!is_dir($logDir)) @mkdir($logDir, 0755, true);
                    @file_put_contents($logDir . '/termux_auth.log', 
                        date('Y-m-d H:i:s') . " | NEW_SESSION | User: {$userId} | IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n",
                        FILE_APPEND
                    );
                }
                
                $autoSessions = array_filter($autoSessions, function($s) {
                    return $s['expires'] > time();
                });
                $autoSessions = array_values($autoSessions);
                
                file_put_contents($autoSessionFile, json_encode($autoSessions, JSON_PRETTY_PRINT));
            } else {
                $logDir = __DIR__ . '/../../logs';
                if (!is_dir($logDir)) @mkdir($logDir, 0755, true);
                @file_put_contents($logDir . '/termux_auth.log', 
                    date('Y-m-d H:i:s') . " | FAILED_TOKEN | User: {$userId} | IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n",
                    FILE_APPEND
                );
            }
        } else {
            $logDir = __DIR__ . '/../../logs';
            if (!is_dir($logDir)) @mkdir($logDir, 0755, true);
            @file_put_contents($logDir . '/termux_auth.log', 
                date('Y-m-d H:i:s') . " | UNAUTHORIZED | User: {$userId} | IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n",
                FILE_APPEND
            );
        }
    }
}

if (!$authenticated && !empty($authToken) && strlen($authToken) >= 4 && strlen($authToken) <= 100) {
    $sessionFile = __DIR__ . '/../../data/termux_sessions.json';
    if (file_exists($sessionFile)) {
        $sessions = json_decode(file_get_contents($sessionFile), true) ?? [];
        foreach ($sessions as $session) {
            if (isset($session['token']) && $session['token'] === $authToken && $session['expires'] > time()) {
                $authenticated = true;
                $userId = $session['user_id'] ?? substr(md5($authToken), 0, 8);
                break;
            }
        }
    }
}

if (!$authenticated && !empty($authToken)) {
    $passFile = __DIR__ . '/../../data/termux_passwords.json';
    if (file_exists($passFile)) {
        $passwords = json_decode(file_get_contents($passFile), true) ?? [];
        foreach ($passwords as $pass) {
            if (isset($pass['password']) && hash_equals($pass['password'], $authToken) && !empty($pass['active'])) {
                $authenticated = true;
                $userId = $pass['id'] ?? substr(md5($authToken), 0, 8);
                break;
            }
        }
    }
}

if (!$authenticated) {
    echo json_encode(['success' => false, 'output' => 'Autenticacion requerida', 'auth_required' => true]);
    exit;
}

$command = isset($input['command']) ? trim($input['command']) : '';

if (empty($command)) {
    echo json_encode(['success' => false, 'output' => 'Comando vacio']);
    exit;
}

if (strlen($command) > 1000) {
    echo json_encode(['success' => false, 'output' => 'Comando muy largo (max 1000 caracteres)']);
    exit;
}

$allowedCommands = [
    'ls', 'dir', 'pwd', 'cd', 'cat', 'head', 'tail', 'grep', 'find', 'wc',
    'mkdir', 'touch', 'cp', 'mv', 'echo', 'printf',
    'python', 'python3', 'pip', 'pip3', 'php', 'node', 'npm', 'git',
    'wget', 'curl',
    'chmod', 'chown',
    'tar', 'unzip', 'zip', 'gzip',
    'which', 'whereis', 'whoami', 'hostname', 'uname', 'uptime', 'date',
    'df', 'du', 'free', 'top', 'ps',
    'apt', 'apt-get', 'pkg',
    'nano', 'vim', 'vi',
    'bash', 'sh', 'source',
    'clear', 'history', 'export', 'env', 'printenv',
    'sort', 'uniq', 'cut', 'awk', 'sed',
    'less', 'more',
    'man', 'help', 'info'
];

$dangerousPatterns = [
    '/rm\s+(-[rRfF]+\s+)*\/(\s|$)/',
    '/rm\s+(-[rRfF]+\s+)*\/\*/',
    '/rm\s+(-[rRfF]+\s+)*~\/\.\.\//i',
    '/mkfs/',
    '/dd\s+.*of=\/dev/',
    '/:?\s*\(\s*\)\s*\{[^}]*\|\s*:\s*&/',
    '/>\s*\/dev\/sd/',
    '/>\s*\/dev\/null\s*2>&1\s*&\s*$/',
    '/chmod\s+(-R\s+)?[0-7]*7[0-7]*\s+\/\s*$/',
    '/\/etc\/passwd/',
    '/\/etc\/shadow/',
    '/shutdown/',
    '/reboot/',
    '/init\s+[0-6]/',
    '/systemctl\s+(stop|disable|mask)/',
    '/service\s+.*stop/',
    '/kill\s+-9\s+1\b/',
    '/pkill\s+-9/',
    '/killall/',
    '/>\s*\/proc\//',
    '/>\s*\/sys\//',
    '/\$\(.*\)/',
    '/`[^`]+`/',
    '/;\s*rm\s/',
    '/\|\s*rm\s/',
    '/&&\s*rm\s+-rf/',
    '/nc\s+(-[elp]+|--exec)/',
    '/ncat/',
    '/netcat/',
    '/\/dev\/tcp\//',
    '/\/dev\/udp\//',
    '/base64\s+-d.*\|.*sh/',
    '/eval\s*\(/',
    '/python.*-c.*import\s+os/',
    '/perl\s+-e/',
    '/ruby\s+-e/',
];

foreach ($dangerousPatterns as $pattern) {
    if (preg_match($pattern, $command)) {
        $logDir = __DIR__ . '/../../logs';
        @file_put_contents($logDir . '/security.log', 
            date('Y-m-d H:i:s') . " | BLOCKED | User: {$userId} | CMD: {$command}\n", 
            FILE_APPEND
        );
        echo json_encode(['success' => false, 'output' => 'Comando bloqueado por seguridad']);
        exit;
    }
}

$firstWord = preg_split('/\s+/', $command)[0];
$firstWord = basename($firstWord);

$isAllowed = false;
foreach ($allowedCommands as $allowed) {
    if ($firstWord === $allowed || strpos($firstWord, './') === 0) {
        $isAllowed = true;
        break;
    }
}

if (!$isAllowed && $firstWord !== 'cd') {
    echo json_encode(['success' => false, 'output' => "Comando '{$firstWord}' no permitido. Usa 'help' para ver comandos disponibles."]);
    exit;
}

$baseWorkDir = __DIR__ . '/../../termux_data';
if (!is_dir($baseWorkDir)) {
    mkdir($baseWorkDir, 0755, true);
}
$baseWorkDir = realpath($baseWorkDir);

$userWorkDir = $baseWorkDir . '/user_' . preg_replace('/[^a-zA-Z0-9]/', '', $userId);
if (!is_dir($userWorkDir)) {
    mkdir($userWorkDir, 0755, true);
}

$sessionFile = $baseWorkDir . '/session_' . md5($userId) . '.json';
$session = [];
if (file_exists($sessionFile)) {
    $session = json_decode(file_get_contents($sessionFile), true) ?? [];
}

$currentDir = isset($session['cwd']) ? $session['cwd'] : $userWorkDir;

if (!is_dir($currentDir) || strpos(realpath($currentDir), $baseWorkDir) !== 0) {
    $currentDir = $userWorkDir;
}

if (preg_match('/^cd\s*(.*)$/', $command, $matches)) {
    $newDir = trim($matches[1]);
    
    if ($newDir === '~' || $newDir === '' || $newDir === '$HOME') {
        $newDir = $userWorkDir;
    } elseif ($newDir === '-') {
        $newDir = isset($session['prev_dir']) ? $session['prev_dir'] : $currentDir;
    } elseif ($newDir === '..') {
        $newDir = dirname($currentDir);
    } elseif ($newDir === '.') {
        $newDir = $currentDir;
    } elseif (!preg_match('/^\//', $newDir)) {
        $newDir = $currentDir . '/' . $newDir;
    }
    
    $realNewDir = realpath($newDir);
    
    if ($realNewDir && is_dir($realNewDir)) {
        $session['prev_dir'] = $currentDir;
        $session['cwd'] = $realNewDir;
        file_put_contents($sessionFile, json_encode($session));
        echo json_encode(['success' => true, 'output' => '', 'cwd' => $realNewDir]);
    } else {
        echo json_encode(['success' => false, 'output' => "cd: no existe el directorio: " . ($matches[1] ?: '(home)')]);
    }
    exit;
}

if ($command === 'pwd') {
    echo json_encode(['success' => true, 'output' => $currentDir, 'cwd' => $currentDir]);
    exit;
}

if ($command === 'help') {
    $helpText = "=== COMANDOS DISPONIBLES ===\n\n";
    $helpText .= "Navegacion: ls, cd, pwd, mkdir, find\n";
    $helpText .= "Archivos: cat, head, tail, cp, mv, touch, nano\n";
    $helpText .= "Paquetes: apt install, pip install, npm install\n";
    $helpText .= "Git: git clone, git pull, git status\n";
    $helpText .= "Python: python3, pip3\n";
    $helpText .= "Sistema: whoami, uname, df, free, uptime\n";
    $helpText .= "Otros: wget, curl, tar, unzip, chmod\n";
    echo json_encode(['success' => true, 'output' => $helpText, 'cwd' => $currentDir]);
    exit;
}

$vpsHost = getenv('VPS_HOST') ?: '';
$vpsUser = getenv('VPS_USER') ?: 'root';
$vpsPort = getenv('VPS_PORT') ?: '22';
$sshKeyFile = getenv('HOME') . '/.ssh/vps_key';

$useVPS = !empty($vpsHost) && file_exists($sshKeyFile);

if ($useVPS) {
    $escapedDir = escapeshellarg($currentDir);
    $escapedCommand = escapeshellarg("cd {$currentDir} 2>/dev/null; {$command}");
    
    $sshCommand = sprintf(
        'ssh -o StrictHostKeyChecking=no -o ConnectTimeout=10 -o BatchMode=yes -i %s -p %s %s@%s %s 2>&1',
        escapeshellarg($sshKeyFile),
        escapeshellarg($vpsPort),
        escapeshellarg($vpsUser),
        escapeshellarg($vpsHost),
        $escapedCommand
    );
    
    $output = '';
    $returnCode = 0;
    exec($sshCommand, $outputLines, $returnCode);
    $output = implode("\n", $outputLines);
    $outputStr = $output;
    
} else {
    $env = [
        'HOME' => $userWorkDir,
        'USER' => 'termux',
        'PATH' => '/usr/local/bin:/usr/bin:/bin',
        'LANG' => 'C.UTF-8',
        'TERM' => 'xterm',
        'SHELL' => '/bin/bash'
    ];

    $escapedDir = escapeshellarg($currentDir);
    $fullCommand = "cd {$escapedDir} 2>/dev/null && timeout 30 {$command} 2>&1";

    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w']
    ];

    $process = proc_open('/bin/bash', $descriptors, $pipes, $currentDir, $env);

    if (is_resource($process)) {
        fwrite($pipes[0], $fullCommand);
        fclose($pipes[0]);
        
        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
    
        $errors = stream_get_contents($pipes[2]);
        fclose($pipes[2]);
        
        $returnCode = proc_close($process);
        
        $outputStr = $output;
        if (!empty($errors) && empty($output)) {
            $outputStr = $errors;
        }
    } else {
        $outputStr = "Error al ejecutar el comando";
        $returnCode = 1;
    }
}

if (strlen($outputStr) > 50000) {
    $outputStr = substr($outputStr, 0, 50000) . "\n... (salida truncada)";
}

$logDir = __DIR__ . '/../../logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
$logFile = $logDir . '/termux_commands.log';
$modeStr = $useVPS ? 'VPS' : 'LOCAL';
$logEntry = date('Y-m-d H:i:s') . " | Mode: {$modeStr} | User: {$userId} | CMD: {$command} | RC: {$returnCode}\n";
@file_put_contents($logFile, $logEntry, FILE_APPEND);

echo json_encode([
    'success' => $returnCode === 0,
    'output' => rtrim($outputStr),
    'return_code' => $returnCode,
    'cwd' => $currentDir,
    'mode' => $useVPS ? 'vps' : 'local'
]);
