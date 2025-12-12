# TELEGRAM BOT CC CHECKER - IRUMA

<div align="center">

![Header](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=0,1,2,3&height=300&section=header&text=IRUMA%20BOT&fontSize=70&animation=fadeIn&fontAlignY=38&desc=Telegram%20CC%20Checker%20Bot&descAlignY=51&descAlign=62&fontColor=000000&descFontColor=000000)

[![PHP](https://img.shields.io/badge/PHP-8.2+-FF0000?style=for-the-badge&logo=php&logoColor=white&labelColor=000000)](https://php.net)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-DC143C?style=for-the-badge&logo=postgresql&logoColor=white&labelColor=1a1a1a)](https://postgresql.org)
[![Polling](https://img.shields.io/badge/Modo-POLLING-00C853?style=for-the-badge&logo=telegram&logoColor=white&labelColor=000000)](https://core.telegram.org/bots/api)

</div>

---

## REQUISITOS

| Herramienta | Descripcion | Descarga |
|-------------|-------------|----------|
| **PuTTY** | Consola SSH para ejecutar comandos | [putty.org](https://www.putty.org/) |
| **WinSCP** | Subir archivos al VPS (arrastrar y soltar) | [winscp.net](https://winscp.net/eng/download.php) |
| **VPS Linux** | Ubuntu 20.04/22.04 o Debian 11/12 | Hostinger, DigitalOcean, Vultr |

---

# INSTALACION COMPLETA - SOLO COPIA Y PEGA

## PASO 1: Conectar al VPS con PuTTY

```
Host Name: TU-IP-VPS
Port: 22
Connection type: SSH
```

Login:
```
login as: root
Password: tu-contraseña
```

---

## PASO 2: Preparar Sistema (Copiar y Pegar)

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
apt install -y php8.2 php8.2-cli php8.2-pgsql php8.2-curl php8.2-mbstring php8.2-xml php8.2-zip php8.2-gd php8.2-sockets php8.2-bcmath unzip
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
sudo -u postgres psql -c "CREATE USER bot_user WITH PASSWORD 'BotPass2024';"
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

```bash
cd /var/www/telegram-bot
```

---

## PASO 8: Subir Archivos con WinSCP

1. Abre **WinSCP**
2. Conecta: `SFTP` | `TU-IP-VPS` | Puerto `22` | Usuario `root`
3. Navega a `/var/www/telegram-bot`
4. Arrastra todos los archivos del proyecto aqui

---

## PASO 9: Crear Archivo .env

**IMPORTANTE: Cambia TU-TOKEN-AQUI y TU-ID-AQUI por tus datos reales**

```bash
cat > /var/www/telegram-bot/.env << 'EOF'
DATABASE_URL=postgresql://bot_user:BotPass2024@localhost:5432/telegram_bot
PGHOST=localhost
PGPORT=5432
PGUSER=bot_user
PGPASSWORD=BotPass2024
PGDATABASE=telegram_bot
TELEGRAM_BOT_TOKEN=TU-TOKEN-AQUI
TELEGRAM_OWNER_ID=TU-ID-AQUI
WEBSOCKET_PORT=8080
EOF
```

---

## PASO 10: Crear Bot con Polling

```bash
cat > /var/www/telegram-bot/polling.php << 'POLLINGPHP'
<?php
error_reporting(E_ALL);
set_time_limit(0);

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
echo "   IRUMA BOT - POLLING MODE\n";
echo "========================================\n";
echo "Token: " . substr($token, 0, 10) . "...\n";
echo "Owner ID: $ownerId\n";
echo "Iniciando polling...\n\n";

// Eliminar webhook para usar polling
$ch = curl_init("https://api.telegram.org/bot{$token}/deleteWebhook");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_exec($ch);
curl_close($ch);

function sendMessage($token, $chatId, $text, $parseMode = 'HTML') {
    $ch = curl_init("https://api.telegram.org/bot{$token}/sendMessage");
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => $parseMode
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false
    ]);
    $result = curl_exec($ch);
    curl_close($ch);
    return json_decode($result, true);
}

function getUpdates($token, $offset) {
    $ch = curl_init("https://api.telegram.org/bot{$token}/getUpdates?offset={$offset}&timeout=30");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT => 35
    ]);
    $result = curl_exec($ch);
    curl_close($ch);
    return json_decode($result, true);
}

// Incluir el index.php para procesar comandos
if (file_exists(__DIR__ . '/index.php')) {
    // Definir constantes necesarias
    define('POLLING_MODE', true);
}

while (true) {
    try {
        $updates = getUpdates($token, $offset);
        
        if ($updates && $updates['ok'] && !empty($updates['result'])) {
            foreach ($updates['result'] as $update) {
                $offset = $update['update_id'] + 1;
                
                // Simular input para index.php
                $input = json_encode($update);
                file_put_contents('php://input', $input);
                
                // Procesar el update
                if (isset($update['message'])) {
                    $message = $update['message'];
                    $chatId = $message['chat']['id'];
                    $text = $message['text'] ?? '';
                    $userId = $message['from']['id'];
                    $username = $message['from']['username'] ?? 'Sin username';
                    
                    echo "[" . date('H:i:s') . "] @$username ($userId): $text\n";
                    
                    // Procesar con index.php si existe
                    if (file_exists(__DIR__ . '/index.php')) {
                        $_POST['update'] = $update;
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
    
    usleep(100000); // 100ms delay
}
POLLINGPHP
```

---

## PASO 11: Crear WebSocket Server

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
echo "URL: ws://0.0.0.0:$port\n\n";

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
            echo "[".date('H:i:s')."] Cliente #$id conectado\n";
            socket_write($new, mask(json_encode(['type'=>'connected','id'=>$id])));
        }
        unset($read[array_search($socket, $read)]);
    }
    
    foreach ($clients as $k => $c) {
        if (in_array($c, $read)) {
            $data = @socket_read($c, 5000);
            if (!$data) { unset($clients[$k]); socket_close($c); continue; }
            $msg = json_decode(unmask($data), true);
            if ($msg) {
                echo "[".date('H:i:s')."] ".json_encode($msg)."\n";
                switch ($msg['type'] ?? '') {
                    case 'ping': socket_write($c, mask(json_encode(['type'=>'pong']))); break;
                    case 'telegram': 
                        if (!empty($msg['chat_id']) && !empty($msg['text'])) {
                            telegram($msg['chat_id'], $msg['text'], $botToken);
                        }
                        break;
                    case 'broadcast': broadcast(['type'=>'msg','data'=>$msg['data']??''], $clients); break;
                    case 'status': socket_write($c, mask(json_encode(['type'=>'status','clients'=>count($clients)]))); break;
                }
            }
        }
    }
}
WSPHP
```

---

## PASO 12: Crear Servicios Systemd

### Servicio del Bot (Polling):

```bash
cat > /etc/systemd/system/telegram-bot.service << 'EOF'
[Unit]
Description=Telegram Bot IRUMA - Polling Mode
After=network.target postgresql.service

[Service]
Type=simple
User=root
WorkingDirectory=/var/www/telegram-bot
EnvironmentFile=/var/www/telegram-bot/.env
ExecStart=/usr/bin/php /var/www/telegram-bot/polling.php
Restart=always
RestartSec=5

[Install]
WantedBy=multi-user.target
EOF
```

### Servicio WebSocket:

```bash
cat > /etc/systemd/system/telegram-ws.service << 'EOF'
[Unit]
Description=Telegram WebSocket Server
After=network.target

[Service]
Type=simple
User=root
WorkingDirectory=/var/www/telegram-bot
EnvironmentFile=/var/www/telegram-bot/.env
ExecStart=/usr/bin/php /var/www/telegram-bot/websocket_server.php
Restart=always
RestartSec=5

[Install]
WantedBy=multi-user.target
EOF
```

---

## PASO 13: Dar Permisos

```bash
chown -R root:root /var/www/telegram-bot && chmod -R 755 /var/www/telegram-bot
```

---

## PASO 14: Abrir Puertos Firewall

```bash
ufw allow 22/tcp && ufw allow 80/tcp && ufw allow 443/tcp && ufw allow 8080/tcp && ufw --force enable
```

---

## PASO 15: Activar Servicios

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

## PASO 16: Verificar que Todo Funciona

```bash
systemctl status telegram-bot
```

```bash
systemctl status telegram-ws
```

---

# CAMBIAR TOKEN DEL BOT

## Opcion 1: Con WinSCP (Facil)

1. Conecta WinSCP a tu VPS
2. Ve a `/var/www/telegram-bot/.env`
3. Clic derecho > Editar
4. Cambia `TELEGRAM_BOT_TOKEN=TU-NUEVO-TOKEN`
5. Guarda (Ctrl+S)
6. En PuTTY ejecuta: `systemctl restart telegram-bot`

## Opcion 2: Con Comando (Rapido)

**Cambia NUEVO-TOKEN por tu token real:**

```bash
sed -i 's/TELEGRAM_BOT_TOKEN=.*/TELEGRAM_BOT_TOKEN=NUEVO-TOKEN/' /var/www/telegram-bot/.env && systemctl restart telegram-bot
```

## Opcion 3: Con Nano (Editor)

```bash
nano /var/www/telegram-bot/.env
```

Edita la linea del token, luego:
- `Ctrl+O` = Guardar
- `Enter` = Confirmar
- `Ctrl+X` = Salir

Despues reinicia:

```bash
systemctl restart telegram-bot
```

---

# COMANDOS DE CONTROL

## Bot Principal

```bash
systemctl start telegram-bot
```

```bash
systemctl stop telegram-bot
```

```bash
systemctl restart telegram-bot
```

```bash
systemctl status telegram-bot
```

```bash
journalctl -u telegram-bot -f
```

## WebSocket

```bash
systemctl start telegram-ws
```

```bash
systemctl stop telegram-ws
```

```bash
systemctl restart telegram-ws
```

```bash
systemctl status telegram-ws
```

```bash
journalctl -u telegram-ws -f
```

## Reiniciar Todo

```bash
systemctl restart telegram-bot telegram-ws
```

---

# COMANDOS DEL BOT EN TELEGRAM

| Comando | Descripcion |
|---------|-------------|
| `!chk CC` | Validar una tarjeta |
| `!mass` | Validacion masiva |
| `!bin 123456` | Info del BIN |
| `!gen 424242` | Generar tarjetas |
| `.ban @user` | Banear usuario |
| `.unban @user` | Desbanear |
| `.gn` | Generar keys premium |
| `.stats` | Estadisticas |
| `.addadmin ID` | Agregar admin |
| `.deladmin ID` | Quitar admin |

---

# SOLUCION DE PROBLEMAS

## Bot no responde

```bash
systemctl status telegram-bot
```

```bash
journalctl -u telegram-bot -f
```

```bash
systemctl restart telegram-bot
```

## Error de base de datos

```bash
systemctl status postgresql
```

```bash
systemctl restart postgresql
```

## Ver logs en tiempo real

```bash
journalctl -u telegram-bot -f
```

## Verificar PHP

```bash
php -v
```

## Verificar token

```bash
cat /var/www/telegram-bot/.env | grep TOKEN
```

---

# ESTRUCTURA DEL PROYECTO

```
/var/www/telegram-bot/
├── polling.php             # Bot principal (POLLING)
├── websocket_server.php    # WebSocket server
├── index.php               # Procesador de comandos
├── config.php              # Configuracion
├── .env                    # Variables (TOKEN, DB)
├── data/                   # JSON usuarios
│   ├── users.json
│   ├── premium.json
│   ├── admins.json
│   └── keys.json
├── Gateway/                # Gateways
│   ├── CCN/               # Premium
│   ├── Free/              # Gratuitos
│   └── mass/              # Masivo
├── Tool/                   # Herramientas
├── logs/                   # Logs
└── vendor/                 # Composer
```

---

# RESUMEN RAPIDO

| Accion | Comando |
|--------|---------|
| Iniciar bot | `systemctl start telegram-bot` |
| Parar bot | `systemctl stop telegram-bot` |
| Reiniciar bot | `systemctl restart telegram-bot` |
| Ver estado | `systemctl status telegram-bot` |
| Ver logs | `journalctl -u telegram-bot -f` |
| Editar token | `nano /var/www/telegram-bot/.env` |
| Reiniciar todo | `systemctl restart telegram-bot telegram-ws` |

---

<div align="center">

![Footer](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=0,1,2,3&height=100&section=footer)

**IRUMA BOT** - Polling Mode - Diciembre 2025

</div>
