# TELEGRAM BOT CC CHECKER - IRUMA

<div align="center">

![Header](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=0,1,2,3&height=300&section=header&text=IRUMA%20BOT&fontSize=70&animation=fadeIn&fontAlignY=38&desc=Telegram%20CC%20Checker%20Bot&descAlignY=51&descAlign=62&fontColor=000000&descFontColor=000000)

[![Replit](https://img.shields.io/badge/Desplegado%20en-Replit-FF5722?style=for-the-badge&logo=replit&logoColor=white&labelColor=000000)](https://replit.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-FF0000?style=for-the-badge&logo=php&logoColor=white&labelColor=000000)](https://php.net)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Replit-DC143C?style=for-the-badge&logo=postgresql&logoColor=white&labelColor=1a1a1a)](https://postgresql.org)
[![WebSocket](https://img.shields.io/badge/WebSocket-Enabled-00C853?style=for-the-badge&logo=socket.io&logoColor=white&labelColor=000000)](https://websocket.org)

</div>

---

## Descripcion

Bot de Telegram para validacion de tarjetas con multiples gateways, WebSocket server, sistema premium, y procesamiento masivo multi-hilo.

---

## INSTALACION RAPIDA EN VPS HOSTINGER

### Paso 1: Descargar desde Replit

1. En Replit ve a **Files** > clic en **...** > **Download as zip**
2. Sube el zip a tu VPS

### Paso 2: Subir a VPS y Ejecutar Instalador

```bash
# Conectar a VPS
ssh root@tu-ip-vps

# Crear directorio y subir archivos
mkdir -p /var/www/telegram-bot
cd /var/www/telegram-bot

# Descomprimir archivos (sube el zip primero)
unzip proyecto.zip

# Dar permisos al instalador
chmod +x install_vps.sh

# Ejecutar instalador completo
sudo bash install_vps.sh
```

El instalador te pedira:
- Token del bot de Telegram
- Tu ID de Telegram  
- Dominio o IP del servidor

**NOTA:** En Replit NO necesitas configurar base de datos, ya esta automatica.

---

## SCRIPT BASH COMPLETO PARA VPS

Copia y pega este script completo en tu VPS:

```bash
#!/bin/bash

# ============================================
# INSTALADOR COMPLETO VPS - TELEGRAM BOT IRUMA
# ============================================

# Colores
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

echo -e "${GREEN}============================================${NC}"
echo -e "${GREEN}   INSTALADOR TELEGRAM BOT IRUMA${NC}"
echo -e "${GREEN}============================================${NC}"

# Verificar root
if [ "$EUID" -ne 0 ]; then
    echo -e "${RED}Ejecuta como root: sudo bash install.sh${NC}"
    exit 1
fi

# Configuracion
BOT_DIR="/var/www/telegram-bot"
read -p "Token del Bot: " BOT_TOKEN
read -p "Tu ID Telegram: " OWNER_ID
read -p "Dominio/IP (sin https://): " DOMAIN
# Generar password automatico
DB_PASS=$(openssl rand -base64 12 | tr -dc 'a-zA-Z0-9' | head -c 16)
echo "Password PostgreSQL: $DB_PASS (guarda esto)"

# Actualizar sistema
echo -e "${YELLOW}[1/10] Actualizando sistema...${NC}"
apt update && apt upgrade -y

# Instalar PHP 8.2
echo -e "${YELLOW}[2/10] Instalando PHP 8.2...${NC}"
apt install -y software-properties-common
add-apt-repository ppa:ondrej/php -y
apt update
apt install -y php8.2 php8.2-fpm php8.2-cli php8.2-pgsql php8.2-curl \
    php8.2-mbstring php8.2-xml php8.2-zip php8.2-gd php8.2-sockets php8.2-bcmath

# Instalar PostgreSQL
echo -e "${YELLOW}[3/10] Instalando PostgreSQL...${NC}"
apt install -y postgresql postgresql-contrib
systemctl start postgresql
systemctl enable postgresql

# Crear base de datos
echo -e "${YELLOW}[4/10] Configurando base de datos...${NC}"
sudo -u postgres psql << EOF
DROP DATABASE IF EXISTS telegram_bot;
DROP USER IF EXISTS bot_user;
CREATE USER bot_user WITH PASSWORD '$DB_PASS';
CREATE DATABASE telegram_bot OWNER bot_user;
GRANT ALL PRIVILEGES ON DATABASE telegram_bot TO bot_user;
EOF

# Instalar Composer
echo -e "${YELLOW}[5/10] Instalando Composer...${NC}"
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# Instalar Nginx
echo -e "${YELLOW}[6/10] Instalando Nginx...${NC}"
apt install -y nginx certbot python3-certbot-nginx
systemctl start nginx
systemctl enable nginx

# Crear directorio
echo -e "${YELLOW}[7/10] Configurando directorio...${NC}"
mkdir -p $BOT_DIR/logs $BOT_DIR/data
cd $BOT_DIR

# Crear archivo .env
cat > $BOT_DIR/.env << EOF
DATABASE_URL=postgresql://bot_user:$DB_PASS@localhost:5432/telegram_bot
PGHOST=localhost
PGPORT=5432
PGUSER=bot_user
PGPASSWORD=$DB_PASS
PGDATABASE=telegram_bot
TELEGRAM_BOT_TOKEN=$BOT_TOKEN
TELEGRAM_OWNER_ID=$OWNER_ID
REPLIT_DEV_DOMAIN=$DOMAIN
WEBSOCKET_PORT=8080
EOF

# Crear WebSocket Server
echo -e "${YELLOW}[8/10] Creando WebSocket Server...${NC}"
cat > $BOT_DIR/websocket_server.php << 'WSPHP'
<?php
error_reporting(E_ALL);
set_time_limit(0);
ob_implicit_flush();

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

echo "=== WEBSOCKET SERVER ===\n";
echo "Puerto: $port\n";
echo "URL: ws://$host:$port\n";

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

# Configurar Nginx
echo -e "${YELLOW}[9/10] Configurando Nginx...${NC}"
cat > /etc/nginx/sites-available/telegram-bot << EOF
server {
    listen 80;
    server_name $DOMAIN;
    root $BOT_DIR;
    index index.php;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php\$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
    }

    location /ws {
        proxy_pass http://127.0.0.1:8080;
        proxy_http_version 1.1;
        proxy_set_header Upgrade \$http_upgrade;
        proxy_set_header Connection "upgrade";
        proxy_read_timeout 86400;
    }
}
EOF

ln -sf /etc/nginx/sites-available/telegram-bot /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default
nginx -t && systemctl reload nginx

# Crear servicios Systemd
echo -e "${YELLOW}[10/10] Creando servicios...${NC}"
cat > /etc/systemd/system/telegram-bot.service << EOF
[Unit]
Description=Telegram Bot
After=network.target postgresql.service

[Service]
Type=simple
User=www-data
WorkingDirectory=$BOT_DIR
EnvironmentFile=$BOT_DIR/.env
ExecStart=/usr/bin/php $BOT_DIR/index.php
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
EOF

cat > /etc/systemd/system/telegram-ws.service << EOF
[Unit]
Description=Telegram WebSocket
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=$BOT_DIR
EnvironmentFile=$BOT_DIR/.env
ExecStart=/usr/bin/php $BOT_DIR/websocket_server.php
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
EOF

# Permisos
chown -R www-data:www-data $BOT_DIR
chmod -R 755 $BOT_DIR

# Firewall
ufw allow 22/tcp
ufw allow 80/tcp
ufw allow 443/tcp
ufw allow 8080/tcp
ufw --force enable

# Habilitar servicios
systemctl daemon-reload
systemctl enable telegram-bot telegram-ws
systemctl start telegram-bot telegram-ws

# Webhook
curl -s -F "url=https://$DOMAIN/index.php" "https://api.telegram.org/bot$BOT_TOKEN/setWebhook"

echo ""
echo -e "${GREEN}============================================${NC}"
echo -e "${GREEN}   INSTALACION COMPLETADA${NC}"
echo -e "${GREEN}============================================${NC}"
echo ""
echo "Bot: https://$DOMAIN"
echo "WebSocket: ws://$DOMAIN:8080"
echo ""
echo "Comandos utiles:"
echo "  systemctl status telegram-bot"
echo "  systemctl status telegram-ws"
echo "  journalctl -u telegram-bot -f"
echo "  journalctl -u telegram-ws -f"
echo ""
echo "Instalar SSL:"
echo "  sudo certbot --nginx -d $DOMAIN"
```

---

## COMANDOS RAPIDOS VPS

```bash
# Ver estado de servicios
systemctl status telegram-bot
systemctl status telegram-ws

# Reiniciar servicios
systemctl restart telegram-bot
systemctl restart telegram-ws

# Ver logs en tiempo real
journalctl -u telegram-bot -f
journalctl -u telegram-ws -f

# Verificar webhook
curl "https://api.telegram.org/bot$TELEGRAM_BOT_TOKEN/getWebhookInfo"

# Instalar SSL
sudo certbot --nginx -d tu-dominio.com

# Reiniciar Nginx
systemctl restart nginx
```

---

## WEBSOCKET - USO

El WebSocket server corre en el puerto 8080 y soporta:

**Conectar desde JavaScript:**
```javascript
const ws = new WebSocket('ws://tu-dominio.com:8080');

ws.onopen = () => {
    console.log('Conectado');
    ws.send(JSON.stringify({type: 'ping'}));
};

ws.onmessage = (e) => {
    const data = JSON.parse(e.data);
    console.log('Recibido:', data);
};

// Enviar mensaje a Telegram
ws.send(JSON.stringify({
    type: 'telegram',
    chat_id: '123456789',
    text: 'Hola desde WebSocket!'
}));

// Broadcast a todos los clientes
ws.send(JSON.stringify({
    type: 'broadcast',
    data: 'Mensaje para todos'
}));

// Ver estado
ws.send(JSON.stringify({type: 'status'}));
```

---

## ESTRUCTURA DEL PROYECTO

```
telegram-bot/
├── admin/                  # Panel admin
├── adyen/                  # Encriptacion Adyen
├── Capsolver/              # Resolver CAPTCHA
├── data/                   # JSON (users, premium, admins)
├── Gateway/                # Gateways de validacion
│   ├── CCN/               # Premium
│   ├── CCN CHARGED/       # Con cargo
│   ├── Free/              # Gratuitos
│   └── mass/              # Masivo
├── logs/                   # Logs
├── MultiHilos/             # Multi-threading
├── Tool/                   # Herramientas
├── vendor/                 # Composer
├── config.php              # Configuracion
├── index.php               # Webhook principal
├── websocket_server.php    # WebSocket server
├── start.sh                # Inicio Replit
├── install_vps.sh          # Instalador VPS
└── .env                    # Variables entorno
```

---

## COMANDOS DEL BOT

| Comando | Descripcion |
|---------|-------------|
| `!chk` | Validar tarjeta |
| `!mass` | Validacion masiva |
| `!bin` | Info del BIN |
| `!gen` | Generar tarjetas |
| `.ban` | Banear usuario |
| `.gn` | Generar keys |
| `.stats` | Estadisticas |

---

## CONTACTO

| Telegram | [@MAT3810](https://t.me/MAT3810) |
|----------|----------------------------------|
| Bot | [@JRUMACHK_BOT](https://t.me/JRUMACHK_BOT) |

---

<div align="center">

![Footer](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=0,1,2,3&height=100&section=footer)

**Actualizado**: Diciembre 2025

</div>
