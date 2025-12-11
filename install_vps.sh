#!/bin/bash

echo "=============================================="
echo "   INSTALADOR COMPLETO PARA VPS HOSTINGER"
echo "   TELEGRAM BOT IRUMA - CC CHECKER"
echo "=============================================="
echo ""

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

print_ok() { echo -e "${GREEN}[OK]${NC} $1"; }
print_error() { echo -e "${RED}[ERROR]${NC} $1"; }
print_info() { echo -e "${BLUE}[INFO]${NC} $1"; }
print_warn() { echo -e "${YELLOW}[WARN]${NC} $1"; }

if [ "$EUID" -ne 0 ]; then
    print_error "Ejecuta este script como root: sudo bash install_vps.sh"
    exit 1
fi

BOT_DIR="/var/www/telegram-bot"
read -p "Directorio de instalacion [$BOT_DIR]: " input_dir
BOT_DIR=${input_dir:-$BOT_DIR}

read -p "Token del Bot de Telegram: " BOT_TOKEN
if [ -z "$BOT_TOKEN" ]; then
    print_error "El token del bot es obligatorio"
    exit 1
fi

read -p "Tu ID de Telegram (Owner): " OWNER_ID
if [ -z "$OWNER_ID" ]; then
    print_error "El ID del owner es obligatorio"
    exit 1
fi

read -p "Dominio o IP del servidor (sin https://): " DOMAIN
if [ -z "$DOMAIN" ]; then
    print_error "El dominio/IP es obligatorio"
    exit 1
fi

# Generar contrasena automatica para PostgreSQL
DB_PASS=$(openssl rand -base64 12 | tr -dc 'a-zA-Z0-9' | head -c 16)
echo "Contrasena PostgreSQL generada automaticamente: $DB_PASS"

read -p "Puerto para WebSocket [8080]: " WS_PORT
WS_PORT=${WS_PORT:-8080}

echo ""
print_info "Actualizando sistema..."
apt update && apt upgrade -y
print_ok "Sistema actualizado"

print_info "Instalando dependencias del sistema..."
apt install -y \
    curl \
    wget \
    git \
    unzip \
    zip \
    software-properties-common \
    apt-transport-https \
    ca-certificates \
    gnupg \
    lsb-release
print_ok "Dependencias del sistema instaladas"

print_info "Instalando PHP 8.2 y extensiones..."
add-apt-repository ppa:ondrej/php -y 2>/dev/null || true
apt update
apt install -y \
    php8.2 \
    php8.2-fpm \
    php8.2-cli \
    php8.2-common \
    php8.2-pgsql \
    php8.2-curl \
    php8.2-json \
    php8.2-mbstring \
    php8.2-xml \
    php8.2-zip \
    php8.2-gd \
    php8.2-bcmath \
    php8.2-sockets \
    php8.2-intl
print_ok "PHP 8.2 instalado"

print_info "Instalando PostgreSQL..."
apt install -y postgresql postgresql-contrib
systemctl start postgresql
systemctl enable postgresql
print_ok "PostgreSQL instalado"

print_info "Configurando base de datos..."
sudo -u postgres psql << EOF
DROP DATABASE IF EXISTS telegram_bot;
DROP USER IF EXISTS bot_user;
CREATE USER bot_user WITH PASSWORD '$DB_PASS';
CREATE DATABASE telegram_bot OWNER bot_user;
GRANT ALL PRIVILEGES ON DATABASE telegram_bot TO bot_user;
\c telegram_bot
GRANT ALL ON SCHEMA public TO bot_user;
EOF
print_ok "Base de datos configurada"

print_info "Instalando Composer..."
if ! command -v composer &> /dev/null; then
    curl -sS https://getcomposer.org/installer | php
    mv composer.phar /usr/local/bin/composer
    chmod +x /usr/local/bin/composer
fi
print_ok "Composer instalado"

print_info "Instalando Nginx..."
apt install -y nginx
systemctl start nginx
systemctl enable nginx
print_ok "Nginx instalado"

print_info "Instalando Certbot para SSL..."
apt install -y certbot python3-certbot-nginx
print_ok "Certbot instalado"

print_info "Creando directorio del bot..."
mkdir -p $BOT_DIR
cd $BOT_DIR
print_ok "Directorio creado: $BOT_DIR"

if [ -f "index.php" ]; then
    print_info "Archivos del bot detectados, saltando descarga..."
else
    print_warn "Coloca los archivos del bot en $BOT_DIR"
    print_warn "Descargalos desde Replit: Files > ... > Download as zip"
fi

print_info "Creando archivo de entorno..."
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
WEBSOCKET_PORT=$WS_PORT
EOF
print_ok "Archivo .env creado"

print_info "Creando WebSocket Server..."
cat > $BOT_DIR/websocket_server.php << 'WSEOF'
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
    if ($length == 126) {
        $masks = substr($payload, 4, 4);
        $data = substr($payload, 8);
    } elseif ($length == 127) {
        $masks = substr($payload, 10, 4);
        $data = substr($payload, 14);
    } else {
        $masks = substr($payload, 2, 4);
        $data = substr($payload, 6);
    }
    $text = '';
    for ($i = 0; $i < strlen($data); ++$i) {
        $text .= $data[$i] ^ $masks[$i % 4];
    }
    return $text;
}

function mask($text) {
    $b1 = 0x80 | (0x1 & 0x0f);
    $length = strlen($text);
    if ($length <= 125)
        $header = pack('CC', $b1, $length);
    elseif ($length > 125 && $length < 65536)
        $header = pack('CCn', $b1, 126, $length);
    else
        $header = pack('CCNN', $b1, 127, 0, $length);
    return $header . $text;
}

function handshake($client, $headers) {
    if (preg_match("/Sec-WebSocket-Key: (.*)\r\n/", $headers, $match)) {
        $key = base64_encode(sha1($match[1] . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11', true));
        $response = "HTTP/1.1 101 Switching Protocols\r\n";
        $response .= "Upgrade: websocket\r\n";
        $response .= "Connection: Upgrade\r\n";
        $response .= "Sec-WebSocket-Accept: $key\r\n\r\n";
        socket_write($client, $response, strlen($response));
        return true;
    }
    return false;
}

function broadcast($message, $clients) {
    $msg = mask(json_encode($message));
    foreach ($clients as $client) {
        @socket_write($client, $msg, strlen($msg));
    }
}

function sendToTelegram($chatId, $text, $botToken) {
    $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
    $data = ['chat_id' => $chatId, 'text' => $text, 'parse_mode' => 'HTML'];
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $result = curl_exec($ch);
    curl_close($ch);
    return json_decode($result, true);
}

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
socket_set_option($socket, SOL_SOCKET, SO_REUSEADDR, 1);
socket_bind($socket, $host, $port);
socket_listen($socket);

echo "==========================================\n";
echo "   WEBSOCKET SERVER INICIADO\n";
echo "==========================================\n";
echo "Host: $host\n";
echo "Puerto: $port\n";
echo "URL: ws://$host:$port\n";
echo "==========================================\n";

while (true) {
    $read = array_merge([$socket], $clients);
    $write = $except = null;
    
    if (socket_select($read, $write, $except, 0, 10000) < 1) {
        continue;
    }
    
    if (in_array($socket, $read)) {
        $newClient = socket_accept($socket);
        $header = socket_read($newClient, 1024);
        if (handshake($newClient, $header)) {
            $clients[] = $newClient;
            $clientId = array_search($newClient, $clients);
            echo "[" . date('Y-m-d H:i:s') . "] Cliente conectado: #$clientId\n";
            
            $welcome = ['type' => 'connection', 'status' => 'connected', 'client_id' => $clientId];
            socket_write($newClient, mask(json_encode($welcome)), strlen(mask(json_encode($welcome))));
        }
        $key = array_search($socket, $read);
        unset($read[$key]);
    }
    
    foreach ($clients as $key => $client) {
        if (in_array($client, $read)) {
            $data = @socket_read($client, 5000);
            if ($data === false || $data === '') {
                echo "[" . date('Y-m-d H:i:s') . "] Cliente desconectado: #$key\n";
                unset($clients[$key]);
                socket_close($client);
                continue;
            }
            
            $message = unmask($data);
            $decoded = json_decode($message, true);
            
            if ($decoded) {
                echo "[" . date('Y-m-d H:i:s') . "] Mensaje recibido: " . json_encode($decoded) . "\n";
                
                switch ($decoded['type'] ?? '') {
                    case 'check':
                        $response = ['type' => 'check_result', 'card' => $decoded['card'] ?? '', 'status' => 'processing'];
                        socket_write($client, mask(json_encode($response)), strlen(mask(json_encode($response))));
                        break;
                        
                    case 'telegram':
                        if (!empty($decoded['chat_id']) && !empty($decoded['message'])) {
                            $result = sendToTelegram($decoded['chat_id'], $decoded['message'], $botToken);
                            $response = ['type' => 'telegram_result', 'success' => $result['ok'] ?? false];
                            socket_write($client, mask(json_encode($response)), strlen(mask(json_encode($response))));
                        }
                        break;
                        
                    case 'broadcast':
                        broadcast(['type' => 'broadcast', 'message' => $decoded['message'] ?? ''], $clients);
                        break;
                        
                    case 'ping':
                        $response = ['type' => 'pong', 'timestamp' => time()];
                        socket_write($client, mask(json_encode($response)), strlen(mask(json_encode($response))));
                        break;
                        
                    case 'status':
                        $response = ['type' => 'status', 'clients' => count($clients), 'uptime' => time()];
                        socket_write($client, mask(json_encode($response)), strlen(mask(json_encode($response))));
                        break;
                }
            }
        }
    }
}

socket_close($socket);
WSEOF
print_ok "WebSocket Server creado"

print_info "Instalando dependencias PHP..."
cd $BOT_DIR
if [ -f "composer.json" ]; then
    composer install --no-dev --optimize-autoloader
fi

if [ -d "Capsolver" ]; then
    cd Capsolver && composer install --no-dev 2>/dev/null && cd ..
fi

if [ -d "V2SOLVER" ]; then
    cd V2SOLVER && composer install --no-dev 2>/dev/null && cd ..
fi

if [ -d "traductor" ]; then
    cd traductor && composer install --no-dev 2>/dev/null && cd ..
fi
print_ok "Dependencias PHP instaladas"

print_info "Configurando permisos..."
chown -R www-data:www-data $BOT_DIR
find $BOT_DIR -type f -exec chmod 644 {} \;
find $BOT_DIR -type d -exec chmod 755 {} \;
chmod -R 775 $BOT_DIR/logs 2>/dev/null || mkdir -p $BOT_DIR/logs && chmod -R 775 $BOT_DIR/logs
chmod -R 775 $BOT_DIR/data 2>/dev/null || mkdir -p $BOT_DIR/data && chmod -R 775 $BOT_DIR/data
chmod +x $BOT_DIR/*.sh 2>/dev/null
print_ok "Permisos configurados"

print_info "Configurando Nginx..."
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
        fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name;
        include fastcgi_params;
    }

    location /ws {
        proxy_pass http://127.0.0.1:$WS_PORT;
        proxy_http_version 1.1;
        proxy_set_header Upgrade \$http_upgrade;
        proxy_set_header Connection "upgrade";
        proxy_set_header Host \$host;
        proxy_set_header X-Real-IP \$remote_addr;
        proxy_read_timeout 86400;
    }

    location ~ /\. {
        deny all;
    }
}
EOF

ln -sf /etc/nginx/sites-available/telegram-bot /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default 2>/dev/null
nginx -t && systemctl reload nginx
print_ok "Nginx configurado"

print_info "Creando servicios Systemd..."

cat > /etc/systemd/system/telegram-bot.service << EOF
[Unit]
Description=Telegram Bot IRUMA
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

cat > /etc/systemd/system/telegram-websocket.service << EOF
[Unit]
Description=Telegram Bot WebSocket Server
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

systemctl daemon-reload
systemctl enable telegram-bot
systemctl enable telegram-websocket
print_ok "Servicios Systemd creados"

print_info "Configurando Firewall..."
ufw allow 22/tcp
ufw allow 80/tcp
ufw allow 443/tcp
ufw allow $WS_PORT/tcp
ufw --force enable
print_ok "Firewall configurado"

print_info "Inicializando base de datos..."
cd $BOT_DIR
export $(cat .env | xargs)
php db_init.php 2>/dev/null || print_warn "db_init.php no encontrado, ejecutar manualmente"
print_ok "Base de datos inicializada"

print_info "Configurando Webhook de Telegram..."
curl -s -F "url=https://$DOMAIN/index.php" \
     "https://api.telegram.org/bot$BOT_TOKEN/setWebhook" > /dev/null
print_ok "Webhook configurado"

print_info "Iniciando servicios..."
systemctl start telegram-bot
systemctl start telegram-websocket
print_ok "Servicios iniciados"

echo ""
echo "=============================================="
echo -e "${GREEN}   INSTALACION COMPLETADA${NC}"
echo "=============================================="
echo ""
echo "RESUMEN:"
echo "  Bot Directory: $BOT_DIR"
echo "  Domain: $DOMAIN"
echo "  WebSocket: ws://$DOMAIN:$WS_PORT"
echo "  Database: telegram_bot (user: bot_user)"
echo ""
echo "COMANDOS UTILES:"
echo "  Ver estado del bot:      systemctl status telegram-bot"
echo "  Ver estado WebSocket:    systemctl status telegram-websocket"
echo "  Reiniciar bot:           systemctl restart telegram-bot"
echo "  Reiniciar WebSocket:     systemctl restart telegram-websocket"
echo "  Ver logs del bot:        journalctl -u telegram-bot -f"
echo "  Ver logs WebSocket:      journalctl -u telegram-websocket -f"
echo ""
echo "INSTALAR SSL (recomendado):"
echo "  sudo certbot --nginx -d $DOMAIN"
echo ""
echo "VERIFICAR WEBHOOK:"
echo "  curl https://api.telegram.org/bot$BOT_TOKEN/getWebhookInfo"
echo ""
echo "=============================================="
