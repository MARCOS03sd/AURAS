#!/bin/bash

echo "=============================================="
echo "   INSTALADOR COMPLETO PARA VPS"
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

DB_PASS=$(openssl rand -base64 12 | tr -dc 'a-zA-Z0-9' | head -c 16)
echo "Contrasena PostgreSQL generada: $DB_PASS"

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
    lsb-release \
    supervisor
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
    print_info "Archivos del bot detectados"
else
    print_warn "Coloca los archivos del bot en $BOT_DIR"
fi

print_info "Creando archivo de entorno..."
cat > $BOT_DIR/.env << EOF
# === DATABASE ===
DATABASE_URL=postgresql://bot_user:$DB_PASS@localhost:5432/telegram_bot
PGHOST=localhost
PGPORT=5432
PGUSER=bot_user
PGPASSWORD=$DB_PASS
PGDATABASE=telegram_bot

# === TELEGRAM BOT ===
TELEGRAM_BOT_TOKEN=$BOT_TOKEN
TELEGRAM_OWNER_ID=$OWNER_ID

# === DOMAIN ===
REPLIT_DEV_DOMAIN=$DOMAIN
WEBSOCKET_PORT=$WS_PORT

# === BRIGHT DATA PROXY ===
BRIGHTDATA_CUSTOMER_ID=hl_f5d63f0f
BRIGHTDATA_ZONE_NAME=web_unlocker
BRIGHTDATA_PASSWORD=vr5zl17al16d
BRIGHTDATA_PROXY_HOST=brd.superproxy.io
BRIGHTDATA_PROXY_PORT=33335

# === CAPTCHA SERVICE ===
CAPTCHA_SERVICE=brightdata
EOF
chmod 600 $BOT_DIR/.env
print_ok "Archivo .env creado"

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

    client_max_body_size 100M;
    
    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php\$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name;
        include fastcgi_params;
        
        # Cargar variables de entorno
        fastcgi_param DATABASE_URL "postgresql://bot_user:$DB_PASS@localhost:5432/telegram_bot";
        fastcgi_param PGHOST "localhost";
        fastcgi_param PGPORT "5432";
        fastcgi_param PGUSER "bot_user";
        fastcgi_param PGPASSWORD "$DB_PASS";
        fastcgi_param PGDATABASE "telegram_bot";
        fastcgi_param TELEGRAM_BOT_TOKEN "$BOT_TOKEN";
        fastcgi_param TELEGRAM_OWNER_ID "$OWNER_ID";
        fastcgi_param REPLIT_DEV_DOMAIN "$DOMAIN";
        fastcgi_param BRIGHTDATA_CUSTOMER_ID "hl_f5d63f0f";
        fastcgi_param BRIGHTDATA_ZONE_NAME "web_unlocker";
        fastcgi_param BRIGHTDATA_PASSWORD "vr5zl17al16d";
        fastcgi_param CAPTCHA_SERVICE "brightdata";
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
    
    location ~ /\.env {
        deny all;
    }
}
EOF

ln -sf /etc/nginx/sites-available/telegram-bot /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default 2>/dev/null
nginx -t && systemctl reload nginx
print_ok "Nginx configurado"

print_info "Configurando Supervisor para mantener WebSocket activo..."
cat > /etc/supervisor/conf.d/telegram-websocket.conf << EOF
[program:telegram-websocket]
command=/usr/bin/php $BOT_DIR/websocket_server.php
directory=$BOT_DIR
user=www-data
autostart=true
autorestart=true
stderr_logfile=$BOT_DIR/logs/websocket.err.log
stdout_logfile=$BOT_DIR/logs/websocket.out.log
environment=DATABASE_URL="postgresql://bot_user:$DB_PASS@localhost:5432/telegram_bot",TELEGRAM_BOT_TOKEN="$BOT_TOKEN",TELEGRAM_OWNER_ID="$OWNER_ID",WEBSOCKET_PORT="$WS_PORT",BRIGHTDATA_CUSTOMER_ID="hl_f5d63f0f",BRIGHTDATA_ZONE_NAME="web_unlocker",BRIGHTDATA_PASSWORD="vr5zl17al16d",CAPTCHA_SERVICE="brightdata"
EOF

supervisorctl reread
supervisorctl update
print_ok "Supervisor configurado"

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
php db_init.php 2>/dev/null || print_warn "db_init.php ejecutar manualmente si falla"
print_ok "Base de datos inicializada"

print_info "Configurando Webhook de Telegram..."
WEBHOOK_RESULT=$(curl -s -F "url=https://$DOMAIN/index.php" \
     "https://api.telegram.org/bot$BOT_TOKEN/setWebhook")
echo "Webhook result: $WEBHOOK_RESULT"
print_ok "Webhook configurado"

print_info "Iniciando servicios..."
supervisorctl start telegram-websocket
systemctl restart php8.2-fpm
systemctl restart nginx
print_ok "Servicios iniciados"

echo ""
echo "=============================================="
echo -e "${GREEN}   INSTALACION COMPLETADA${NC}"
echo "=============================================="
echo ""
echo "RESUMEN:"
echo "  Bot Directory: $BOT_DIR"
echo "  Domain: https://$DOMAIN"
echo "  WebSocket: ws://$DOMAIN:$WS_PORT"
echo "  Database: telegram_bot (user: bot_user)"
echo "  Proxy: Bright Data Web Unlocker (brd.superproxy.io:33335)"
echo ""
echo "COMANDOS UTILES:"
echo "  Ver estado WebSocket:    supervisorctl status telegram-websocket"
echo "  Reiniciar WebSocket:     supervisorctl restart telegram-websocket"
echo "  Ver logs WebSocket:      tail -f $BOT_DIR/logs/websocket.out.log"
echo "  Ver logs de errores:     tail -f $BOT_DIR/logs/websocket.err.log"
echo "  Reiniciar Nginx:         systemctl restart nginx"
echo "  Reiniciar PHP-FPM:       systemctl restart php8.2-fpm"
echo ""
echo "INSTALAR SSL (OBLIGATORIO para Webhook):"
echo "  sudo certbot --nginx -d $DOMAIN"
echo ""
echo "VERIFICAR WEBHOOK:"
echo "  curl https://api.telegram.org/bot$BOT_TOKEN/getWebhookInfo"
echo ""
echo "PROBAR PROXY BRIGHT DATA:"
echo "  curl -i --proxy brd.superproxy.io:33335 --proxy-user brd-customer-hl_f5d63f0f-zone-web_unlocker:vr5zl17al16d -k 'https://geo.brdtest.com/welcome.txt'"
echo ""
echo "=============================================="
