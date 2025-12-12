# TELEGRAM BOT CC CHECKER - IRUMA

<div align="center">

![Header](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=0,1,2,3&height=300&section=header&text=IRUMA%20BOT&fontSize=70&animation=fadeIn&fontAlignY=38&desc=Telegram%20CC%20Checker%20Bot&descAlignY=51&descAlign=62&fontColor=000000&descFontColor=000000)

[![PHP](https://img.shields.io/badge/PHP-8.2+-FF0000?style=for-the-badge&logo=php&logoColor=white&labelColor=000000)](https://php.net)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-DC143C?style=for-the-badge&logo=postgresql&logoColor=white&labelColor=1a1a1a)](https://postgresql.org)
[![Polling](https://img.shields.io/badge/Modo-POLLING-00C853?style=for-the-badge&logo=telegram&logoColor=white&labelColor=000000)](https://core.telegram.org/bots/api)

</div>

---

# INSTALACION COMPLETA VPS UBUNTU - SOLO COPIA Y PEGA

## Herramientas Necesarias

| Herramienta | Para que sirve | Descarga |
|-------------|----------------|----------|
| **PuTTY** | Consola SSH (ejecutar comandos) | [putty.org](https://www.putty.org/) |
| **WinSCP** | Subir archivos (arrastrar y soltar) | [winscp.net](https://winscp.net/eng/download.php) |

---

## PASO 1: Conectar al VPS con PuTTY

Abre PuTTY y configura:
```
Host Name: TU-IP-DEL-VPS
Port: 22
Connection type: SSH
```

Clic en "Open" y haz login:
```
login as: root
Password: (escribe tu contraseña, no se ve)
```

---

## PASO 2: Actualizar Sistema

```bash
apt update && apt upgrade -y
```

---

## PASO 3: Instalar PHP 8.2

```bash
apt install -y software-properties-common
```

```bash
add-apt-repository ppa:ondrej/php -y
```

```bash
apt update
```

```bash
apt install -y php8.2 php8.2-cli php8.2-pgsql php8.2-curl php8.2-mbstring php8.2-xml php8.2-zip php8.2-gd php8.2-sockets php8.2-bcmath unzip screen
```

---

## PASO 4: Instalar PostgreSQL

```bash
apt install -y postgresql postgresql-contrib
```

```bash
systemctl start postgresql && systemctl enable postgresql
```

---

## PASO 5: Crear Base de Datos

```bash
sudo -u postgres psql -c "CREATE USER bot_user WITH PASSWORD 'IrumaBot2024Pass';"
```

```bash
sudo -u postgres psql -c "CREATE DATABASE telegram_bot OWNER bot_user;"
```

```bash
sudo -u postgres psql -c "GRANT ALL PRIVILEGES ON DATABASE telegram_bot TO bot_user;"
```

---

## PASO 6: Instalar Composer

```bash
curl -sS https://getcomposer.org/installer | php && mv composer.phar /usr/local/bin/composer
```

---

## PASO 7: Crear Carpeta del Bot

```bash
mkdir -p /var/www/telegram-bot/logs /var/www/telegram-bot/data
```

---

## PASO 8: Subir Archivos con WinSCP

1. Abre **WinSCP**
2. Protocolo: **SFTP**
3. Servidor: **TU-IP-DEL-VPS**
4. Puerto: **22**
5. Usuario: **root**
6. Contraseña: tu contraseña
7. Clic **Conectar**
8. En el panel derecho navega a: `/var/www/telegram-bot`
9. Arrastra TODOS los archivos del proyecto a esa carpeta

---

## PASO 9: Crear Archivo de Configuracion .env

```bash
cat > /var/www/telegram-bot/.env << 'EOF'
DATABASE_URL=postgresql://bot_user:IrumaBot2024Pass@localhost:5432/telegram_bot
PGHOST=localhost
PGPORT=5432
PGUSER=bot_user
PGPASSWORD=IrumaBot2024Pass
PGDATABASE=telegram_bot
TELEGRAM_BOT_TOKEN=8392121956:AAFFsk9XBKWnNHduR2kv9uJtzxfK1XTqNik
TELEGRAM_OWNER_ID=5466915332
WEBSOCKET_PORT=8080
EOF
```

---

## PASO 10: Crear Script de Inicio (start.sh)

```bash
cat > /var/www/telegram-bot/start.sh << 'STARTSH'
#!/bin/bash

# Colores
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m'

cd /var/www/telegram-bot

# Cargar variables de entorno
export $(cat .env | xargs)

echo -e "${CYAN}========================================${NC}"
echo -e "${CYAN}   IRUMA BOT - INICIANDO...${NC}"
echo -e "${CYAN}========================================${NC}"

# Matar procesos anteriores
pkill -f "php.*polling.php" 2>/dev/null
pkill -f "php.*websocket_server.php" 2>/dev/null
sleep 2

# Iniciar WebSocket en background
echo -e "${YELLOW}[1/2] Iniciando WebSocket Server...${NC}"
php websocket_server.php > logs/websocket.log 2>&1 &
WS_PID=$!
echo -e "${GREEN}WebSocket PID: $WS_PID${NC}"

sleep 2

# Iniciar Bot Polling
echo -e "${YELLOW}[2/2] Iniciando Bot Polling...${NC}"
php polling.php > logs/bot.log 2>&1 &
BOT_PID=$!
echo -e "${GREEN}Bot PID: $BOT_PID${NC}"

echo ""
echo -e "${GREEN}========================================${NC}"
echo -e "${GREEN}   BOT ACTIVO - POLLING MODE${NC}"
echo -e "${GREEN}========================================${NC}"
echo ""
echo -e "Token: ${CYAN}${TELEGRAM_BOT_TOKEN:0:15}...${NC}"
echo -e "Owner: ${CYAN}$TELEGRAM_OWNER_ID${NC}"
echo ""
echo -e "${YELLOW}Comandos utiles:${NC}"
echo -e "  Ver logs bot:      ${CYAN}tail -f /var/www/telegram-bot/logs/bot.log${NC}"
echo -e "  Ver logs websocket: ${CYAN}tail -f /var/www/telegram-bot/logs/websocket.log${NC}"
echo -e "  Detener todo:      ${CYAN}pkill -f polling.php && pkill -f websocket${NC}"
echo ""

# Mantener el script corriendo
wait
STARTSH
```

```bash
chmod +x /var/www/telegram-bot/start.sh
```

---

## PASO 11: Crear Bot Polling

```bash
cat > /var/www/telegram-bot/polling.php << 'POLLINGPHP'
<?php
error_reporting(E_ALL);
set_time_limit(0);
ini_set('memory_limit', '256M');

// Cargar .env
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            putenv(trim($key) . '=' . trim($value));
            $_ENV[trim($key)] = trim($value);
        }
    }
}

$token = getenv('TELEGRAM_BOT_TOKEN');
$ownerId = getenv('TELEGRAM_OWNER_ID');
$offset = 0;

echo "========================================\n";
echo "   IRUMA BOT - POLLING MODE ACTIVO\n";
echo "========================================\n";
echo "Token: " . substr($token, 0, 15) . "...\n";
echo "Owner ID: $ownerId\n";
echo "Tiempo: " . date('Y-m-d H:i:s') . "\n";
echo "========================================\n\n";

// Eliminar webhook para usar polling
$ch = curl_init("https://api.telegram.org/bot{$token}/deleteWebhook");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$result = curl_exec($ch);
curl_close($ch);
echo "[INIT] Webhook eliminado, usando polling\n";

// Funciones de Telegram
function sendTelegram($token, $method, $params = []) {
    $ch = curl_init("https://api.telegram.org/bot{$token}/{$method}");
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $params,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT => 60
    ]);
    $result = curl_exec($ch);
    curl_close($ch);
    return json_decode($result, true);
}

function sendMessage($token, $chatId, $text, $parseMode = 'HTML', $replyMarkup = null) {
    $params = [
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => $parseMode
    ];
    if ($replyMarkup) {
        $params['reply_markup'] = json_encode($replyMarkup);
    }
    return sendTelegram($token, 'sendMessage', $params);
}

function getUpdates($token, $offset) {
    $ch = curl_init("https://api.telegram.org/bot{$token}/getUpdates?offset={$offset}&timeout=30&allowed_updates=" . urlencode('["message","callback_query"]'));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT => 35
    ]);
    $result = curl_exec($ch);
    curl_close($ch);
    return json_decode($result, true);
}

// Cargar archivos del bot si existen
$configFile = __DIR__ . '/config.php';
if (file_exists($configFile)) {
    require_once $configFile;
}

// Loop principal de polling
echo "[POLLING] Iniciando bucle principal...\n\n";

while (true) {
    try {
        $updates = getUpdates($token, $offset);
        
        if ($updates && isset($updates['ok']) && $updates['ok'] && !empty($updates['result'])) {
            foreach ($updates['result'] as $update) {
                $offset = $update['update_id'] + 1;
                
                if (isset($update['message'])) {
                    $message = $update['message'];
                    $chatId = $message['chat']['id'];
                    $text = $message['text'] ?? '';
                    $userId = $message['from']['id'] ?? 0;
                    $username = $message['from']['username'] ?? 'N/A';
                    $firstName = $message['from']['first_name'] ?? 'Usuario';
                    
                    echo "[" . date('H:i:s') . "] @$username ($userId): $text\n";
                    
                    // Simular la peticion para index.php
                    $_SERVER['REQUEST_METHOD'] = 'POST';
                    $GLOBALS['telegram_update'] = $update;
                    $GLOBALS['polling_mode'] = true;
                    
                    // Intentar cargar index.php para procesar comandos
                    $indexFile = __DIR__ . '/index.php';
                    if (file_exists($indexFile)) {
                        ob_start();
                        try {
                            // Pasar el update como input
                            $tempInput = tempnam(sys_get_temp_dir(), 'tg_');
                            file_put_contents($tempInput, json_encode($update));
                            
                            // Override php://input
                            $GLOBALS['HTTP_RAW_POST_DATA'] = json_encode($update);
                            
                            include $indexFile;
                        } catch (Exception $e) {
                            echo "[ERROR] " . $e->getMessage() . "\n";
                        }
                        ob_end_clean();
                    }
                }
                
                // Callback queries
                if (isset($update['callback_query'])) {
                    $callback = $update['callback_query'];
                    $callbackId = $callback['id'];
                    $data = $callback['data'] ?? '';
                    $userId = $callback['from']['id'] ?? 0;
                    
                    echo "[" . date('H:i:s') . "] Callback: $data (User: $userId)\n";
                    
                    // Procesar callback
                    $GLOBALS['telegram_update'] = $update;
                    if (file_exists(__DIR__ . '/index.php')) {
                        ob_start();
                        include __DIR__ . '/index.php';
                        ob_end_clean();
                    }
                }
            }
        }
    } catch (Exception $e) {
        echo "[ERROR] " . $e->getMessage() . "\n";
        sleep(5);
    }
    
    usleep(100000); // 100ms delay entre requests
}
POLLINGPHP
```

---

## PASO 12: Crear WebSocket Server

```bash
cat > /var/www/telegram-bot/websocket_server.php << 'WSPHP'
<?php
error_reporting(E_ALL);
set_time_limit(0);
ob_implicit_flush();

// Cargar .env
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            putenv(trim($key) . '=' . trim($value));
        }
    }
}

$host = '0.0.0.0';
$port = getenv('WEBSOCKET_PORT') ?: 8080;
$clients = [];
$botToken = getenv('TELEGRAM_BOT_TOKEN');

function unmask($payload) {
    $length = ord($payload[1]) & 127;
    if ($length == 126) { $masks = substr($payload, 4, 4); $data = substr($payload, 8); }
    elseif ($length == 127) { $masks = substr($payload, 10, 4); $data = substr($payload, 14); }
    else { $masks = substr($payload, 2, 4); $data = substr($payload, 6); }
    $text = '';
    for ($i = 0; $i < strlen($data); ++$i) { $text .= $data[$i] ^ $masks[$i % 4]; }
    return $text;
}

function mask($text) {
    $b1 = 0x80 | (0x1 & 0x0f);
    $length = strlen($text);
    if ($length <= 125) $header = pack('CC', $b1, $length);
    elseif ($length < 65536) $header = pack('CCn', $b1, 126, $length);
    else $header = pack('CCNN', $b1, 127, 0, $length);
    return $header . $text;
}

function handshake($client, $headers) {
    if (preg_match("/Sec-WebSocket-Key: (.*)\r\n/", $headers, $match)) {
        $key = base64_encode(sha1($match[1] . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11', true));
        $response = "HTTP/1.1 101 Switching Protocols\r\nUpgrade: websocket\r\nConnection: Upgrade\r\nSec-WebSocket-Accept: $key\r\n\r\n";
        socket_write($client, $response);
        return true;
    }
    return false;
}

function broadcast($msg, $clients) {
    $data = mask(json_encode($msg));
    foreach ($clients as $c) { @socket_write($c, $data); }
}

function telegram($chatId, $text, $token) {
    $ch = curl_init("https://api.telegram.org/bot{$token}/sendMessage");
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => ['chat_id' => $chatId, 'text' => $text, 'parse_mode' => 'HTML'], CURLOPT_RETURNTRANSFER => true, CURLOPT_SSL_VERIFYPEER => false]);
    $r = curl_exec($ch); curl_close($ch);
    return json_decode($r, true);
}

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
socket_set_option($socket, SOL_SOCKET, SO_REUSEADDR, 1);
socket_bind($socket, $host, $port);
socket_listen($socket);

echo "========================================\n";
echo "   WEBSOCKET SERVER ACTIVO\n";
echo "========================================\n";
echo "Puerto: $port\n";
echo "Escuchando en: ws://0.0.0.0:$port\n";
echo "Tiempo: " . date('Y-m-d H:i:s') . "\n";
echo "========================================\n\n";

while (true) {
    $read = array_merge([$socket], $clients);
    $w = $e = null;
    if (socket_select($read, $w, $e, 0, 10000) < 1) continue;
    
    if (in_array($socket, $read)) {
        $new = socket_accept($socket);
        $h = socket_read($new, 1024);
        if (handshake($new, $h)) {
            $clients[] = $new;
            $id = array_search($new, $clients);
            echo "[".date('H:i:s')."] Cliente #$id conectado (" . count($clients) . " total)\n";
            socket_write($new, mask(json_encode(['type'=>'connected','id'=>$id,'clients'=>count($clients)])));
        }
        unset($read[array_search($socket, $read)]);
    }
    
    foreach ($clients as $k => $c) {
        if (in_array($c, $read)) {
            $data = @socket_read($c, 5000);
            if (!$data) { 
                echo "[".date('H:i:s')."] Cliente #$k desconectado\n";
                unset($clients[$k]); 
                socket_close($c); 
                continue; 
            }
            $msg = json_decode(unmask($data), true);
            if ($msg) {
                echo "[".date('H:i:s')."] Mensaje: ".json_encode($msg)."\n";
                switch ($msg['type'] ?? '') {
                    case 'ping': 
                        socket_write($c, mask(json_encode(['type'=>'pong','time'=>time()]))); 
                        break;
                    case 'telegram': 
                        if (!empty($msg['chat_id']) && !empty($msg['text'])) {
                            $result = telegram($msg['chat_id'], $msg['text'], $botToken);
                            socket_write($c, mask(json_encode(['type'=>'telegram_sent','success'=>$result['ok']??false])));
                        }
                        break;
                    case 'broadcast': 
                        broadcast(['type'=>'broadcast','data'=>$msg['data']??'','from'=>$k], $clients); 
                        break;
                    case 'status': 
                        socket_write($c, mask(json_encode(['type'=>'status','clients'=>count($clients),'uptime'=>time()]))); 
                        break;
                }
            }
        }
    }
}
WSPHP
```

---

## PASO 13: Crear Servicios Systemd (Auto-inicio)

### Servicio del Bot:

```bash
cat > /etc/systemd/system/telegram-bot.service << 'EOF'
[Unit]
Description=IRUMA Telegram Bot - Polling Mode
After=network.target postgresql.service

[Service]
Type=simple
User=root
WorkingDirectory=/var/www/telegram-bot
EnvironmentFile=/var/www/telegram-bot/.env
ExecStart=/usr/bin/php /var/www/telegram-bot/polling.php
Restart=always
RestartSec=5
StandardOutput=append:/var/www/telegram-bot/logs/bot.log
StandardError=append:/var/www/telegram-bot/logs/bot_error.log

[Install]
WantedBy=multi-user.target
EOF
```

### Servicio WebSocket:

```bash
cat > /etc/systemd/system/telegram-ws.service << 'EOF'
[Unit]
Description=IRUMA WebSocket Server
After=network.target

[Service]
Type=simple
User=root
WorkingDirectory=/var/www/telegram-bot
EnvironmentFile=/var/www/telegram-bot/.env
ExecStart=/usr/bin/php /var/www/telegram-bot/websocket_server.php
Restart=always
RestartSec=5
StandardOutput=append:/var/www/telegram-bot/logs/websocket.log
StandardError=append:/var/www/telegram-bot/logs/websocket_error.log

[Install]
WantedBy=multi-user.target
EOF
```

---

## PASO 14: Permisos

```bash
chown -R root:root /var/www/telegram-bot && chmod -R 755 /var/www/telegram-bot
```

---

## PASO 15: Abrir Puertos

```bash
ufw allow 22/tcp && ufw allow 80/tcp && ufw allow 443/tcp && ufw allow 8080/tcp && ufw --force enable
```

---

## PASO 16: Activar y Ejecutar Servicios

```bash
systemctl daemon-reload
```

```bash
systemctl enable telegram-bot telegram-ws
```

```bash
systemctl start telegram-bot telegram-ws
```

---

## PASO 17: Verificar que Todo Funciona

```bash
systemctl status telegram-bot
```

```bash
systemctl status telegram-ws
```

Si ves "active (running)" en verde, **EL BOT YA ESTA FUNCIONANDO!**

---

# COMANDOS DE CONTROL

## Iniciar Bot

```bash
systemctl start telegram-bot
```

## Detener Bot

```bash
systemctl stop telegram-bot
```

## Reiniciar Bot

```bash
systemctl restart telegram-bot
```

## Ver Estado

```bash
systemctl status telegram-bot
```

## Ver Logs en Tiempo Real

```bash
tail -f /var/www/telegram-bot/logs/bot.log
```

## Reiniciar Todo (Bot + WebSocket)

```bash
systemctl restart telegram-bot telegram-ws
```

---

# CAMBIAR TOKEN

## Metodo Rapido (Una Linea)

```bash
sed -i 's/TELEGRAM_BOT_TOKEN=.*/TELEGRAM_BOT_TOKEN=NUEVO-TOKEN-AQUI/' /var/www/telegram-bot/.env && systemctl restart telegram-bot
```

## Metodo Manual (Nano)

```bash
nano /var/www/telegram-bot/.env
```

Edita la linea `TELEGRAM_BOT_TOKEN=`, guarda con `Ctrl+O`, `Enter`, `Ctrl+X`

```bash
systemctl restart telegram-bot
```

---

# INICIO MANUAL CON SCREEN (Alternativa)

Si prefieres ver los logs en vivo:

```bash
cd /var/www/telegram-bot && screen -S bot bash start.sh
```

Para salir sin cerrar: `Ctrl+A` luego `D`

Para volver a ver: `screen -r bot`

---

# COMANDOS DEL BOT EN TELEGRAM

| Comando | Descripcion |
|---------|-------------|
| `!chk 4111111111111111\|12\|25\|123` | Validar tarjeta |
| `!mass` | Validacion masiva (responder con lista) |
| `!bin 411111` | Info del BIN |
| `!gen 424242` | Generar CCs |
| `/start` | Menu inicio |
| `.ban @usuario` | Banear |
| `.unban @usuario` | Desbanear |
| `.addadmin ID` | Agregar admin |
| `.gn 5` | Generar 5 keys |
| `.stats` | Estadisticas |

---

# SOLUCION DE PROBLEMAS

## Bot no responde

```bash
systemctl status telegram-bot
```

```bash
tail -50 /var/www/telegram-bot/logs/bot.log
```

```bash
systemctl restart telegram-bot
```

## Error de PostgreSQL

```bash
systemctl status postgresql
```

```bash
systemctl restart postgresql
```

## Ver errores

```bash
tail -f /var/www/telegram-bot/logs/bot_error.log
```

## Verificar PHP instalado

```bash
php -v
```

## Ver configuracion actual

```bash
cat /var/www/telegram-bot/.env
```

---

# CONFIGURACION ACTUAL

```
TOKEN: 8392121956:AAFFsk9XBKWnNHduR2kv9uJtzxfK1XTqNik
OWNER: 5466915332
DATABASE: telegram_bot
DB USER: bot_user
DB PASS: IrumaBot2024Pass
WEBSOCKET: Puerto 8080
```

---

# ESTRUCTURA

```
/var/www/telegram-bot/
├── polling.php          # Bot principal (POLLING)
├── websocket_server.php # WebSocket
├── start.sh             # Script inicio manual
├── index.php            # Procesador comandos
├── config.php           # Configuracion
├── .env                 # Variables entorno
├── logs/                # Logs
├── data/                # JSON usuarios
├── Gateway/             # Gateways CC
└── Tool/                # Herramientas
```

---

<div align="center">

![Footer](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=0,1,2,3&height=100&section=footer)

**IRUMA BOT** - Diciembre 2025

</div>
