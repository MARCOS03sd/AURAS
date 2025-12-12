#!/bin/bash

echo "=============================================="
echo "   INSTALADOR COMPLETO REMOTO PARA VPS"
echo "   TELEGRAM BOT IRUMA"
echo "=============================================="
echo ""

GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m'

read -p "IP o dominio de tu VPS: " VPS_HOST
if [ -z "$VPS_HOST" ]; then
    echo -e "${RED}Error: La IP/dominio es obligatorio${NC}"
    exit 1
fi

read -p "Usuario SSH (ej: root): " VPS_USER
VPS_USER=${VPS_USER:-root}

read -p "Puerto SSH [22]: " VPS_PORT
VPS_PORT=${VPS_PORT:-22}

read -p "Dominio para el bot (con HTTPS, ej: bot.tudominio.com): " BOT_DOMAIN
if [ -z "$BOT_DOMAIN" ]; then
    echo -e "${RED}Error: El dominio es obligatorio${NC}"
    exit 1
fi

read -p "Contraseña PostgreSQL [auto-generar]: " DB_PASS
if [ -z "$DB_PASS" ]; then
    DB_PASS=$(cat /dev/urandom | tr -dc 'a-zA-Z0-9' | fold -w 16 | head -n 1)
    echo "Contraseña generada: $DB_PASS"
fi

VPS_DIR="/var/www/telegram-bot"
BOT_TOKEN="${TELEGRAM_BOT_TOKEN:-8392121956:AAFFsk9XBKWnNHduR2kv9uJtzxfK1XTqNik}"
OWNER_ID="${TELEGRAM_OWNER_ID:-5466915332}"

echo ""
echo "=============================================="
echo "Configuracion:"
echo "  VPS: $VPS_USER@$VPS_HOST:$VPS_PORT"
echo "  Dominio: $BOT_DOMAIN"
echo "  Directorio: $VPS_DIR"
echo "  Token: ${BOT_TOKEN:0:20}..."
echo "  Owner ID: $OWNER_ID"
echo "=============================================="
echo ""
read -p "Continuar? (s/n): " CONFIRM
if [ "$CONFIRM" != "s" ] && [ "$CONFIRM" != "S" ]; then
    echo "Cancelado."
    exit 0
fi

echo ""
echo -e "${YELLOW}[1/8] Conectando y preparando VPS...${NC}"
ssh -o StrictHostKeyChecking=no -o ConnectTimeout=10 -p $VPS_PORT $VPS_USER@$VPS_HOST "
    apt update -qq
    apt install -y -qq rsync curl wget unzip
" || { echo -e "${RED}Error conectando a VPS${NC}"; exit 1; }
echo -e "${GREEN}[OK] VPS accesible${NC}"

echo ""
echo -e "${YELLOW}[2/8] Instalando dependencias en VPS...${NC}"
ssh -p $VPS_PORT $VPS_USER@$VPS_HOST "
    export DEBIAN_FRONTEND=noninteractive
    
    # PHP 8.2
    if ! command -v php &> /dev/null; then
        add-apt-repository ppa:ondrej/php -y 2>/dev/null || true
        apt update -qq
        apt install -y -qq php8.2 php8.2-fpm php8.2-cli php8.2-pgsql php8.2-curl php8.2-mbstring php8.2-xml php8.2-zip php8.2-gd php8.2-bcmath
    fi
    
    # PostgreSQL
    if ! command -v psql &> /dev/null; then
        apt install -y -qq postgresql postgresql-contrib
        systemctl start postgresql
        systemctl enable postgresql
    fi
    
    # Nginx
    if ! command -v nginx &> /dev/null; then
        apt install -y -qq nginx
        systemctl start nginx
        systemctl enable nginx
    fi
    
    # Composer
    if ! command -v composer &> /dev/null; then
        curl -sS https://getcomposer.org/installer | php
        mv composer.phar /usr/local/bin/composer
        chmod +x /usr/local/bin/composer
    fi
    
    # Certbot
    apt install -y -qq certbot python3-certbot-nginx
    
    echo 'Dependencias instaladas'
"
echo -e "${GREEN}[OK] Dependencias instaladas${NC}"

echo ""
echo -e "${YELLOW}[3/8] Configurando PostgreSQL...${NC}"
ssh -p $VPS_PORT $VPS_USER@$VPS_HOST "
    sudo -u postgres psql -c \"DROP DATABASE IF EXISTS telegram_bot;\" 2>/dev/null
    sudo -u postgres psql -c \"DROP USER IF EXISTS bot_user;\" 2>/dev/null
    sudo -u postgres psql -c \"CREATE USER bot_user WITH PASSWORD '$DB_PASS';\"
    sudo -u postgres psql -c \"CREATE DATABASE telegram_bot OWNER bot_user;\"
    sudo -u postgres psql -c \"GRANT ALL PRIVILEGES ON DATABASE telegram_bot TO bot_user;\"
    sudo -u postgres psql -d telegram_bot -c \"GRANT ALL ON SCHEMA public TO bot_user;\"
"
echo -e "${GREEN}[OK] Base de datos configurada${NC}"

echo ""
echo -e "${YELLOW}[4/8] Subiendo archivos del bot...${NC}"
ssh -p $VPS_PORT $VPS_USER@$VPS_HOST "mkdir -p $VPS_DIR"
rsync -avz --progress -e "ssh -o StrictHostKeyChecking=no -p $VPS_PORT" \
    --exclude='.git' \
    --exclude='node_modules' \
    --exclude='.cache' \
    --exclude='.upm' \
    --exclude='attached_assets' \
    --exclude='.replit' \
    --exclude='replit.nix' \
    --exclude='.env' \
    --exclude='webhook_config.json' \
    ./ $VPS_USER@$VPS_HOST:$VPS_DIR/
echo -e "${GREEN}[OK] Archivos subidos${NC}"

echo ""
echo -e "${YELLOW}[5/8] Creando archivo .env...${NC}"
ssh -p $VPS_PORT $VPS_USER@$VPS_HOST "cat > $VPS_DIR/.env << 'ENVEOF'
DATABASE_URL=postgresql://bot_user:$DB_PASS@localhost:5432/telegram_bot
PGHOST=localhost
PGPORT=5432
PGUSER=bot_user
PGPASSWORD=$DB_PASS
PGDATABASE=telegram_bot
TELEGRAM_BOT_TOKEN=$BOT_TOKEN
TELEGRAM_OWNER_ID=$OWNER_ID
REPLIT_DEV_DOMAIN=$BOT_DOMAIN
ENVEOF
chmod 600 $VPS_DIR/.env
"
echo -e "${GREEN}[OK] Archivo .env creado${NC}"

echo ""
echo -e "${YELLOW}[6/8] Configurando Nginx...${NC}"
ssh -p $VPS_PORT $VPS_USER@$VPS_HOST "cat > /etc/nginx/sites-available/telegram-bot << 'NGINXEOF'
server {
    listen 80;
    server_name $BOT_DOMAIN;
    root $VPS_DIR;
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

    location ~ /\. {
        deny all;
    }
}
NGINXEOF

ln -sf /etc/nginx/sites-available/telegram-bot /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default 2>/dev/null
nginx -t && systemctl reload nginx
"
echo -e "${GREEN}[OK] Nginx configurado${NC}"

echo ""
echo -e "${YELLOW}[7/8] Configurando permisos e inicializando...${NC}"
ssh -p $VPS_PORT $VPS_USER@$VPS_HOST "
    cd $VPS_DIR
    chown -R www-data:www-data $VPS_DIR
    chmod -R 755 $VPS_DIR
    mkdir -p logs data Cache
    chmod -R 777 logs data Cache
    
    # Cargar variables y ejecutar scripts
    export \$(cat .env | xargs)
    composer install --no-dev --optimize-autoloader 2>/dev/null || true
    php db_init.php 2>/dev/null || true
"
echo -e "${GREEN}[OK] Permisos configurados${NC}"

echo ""
echo -e "${YELLOW}[8/8] Instalando SSL y configurando webhook...${NC}"
echo "Intentando obtener certificado SSL..."
ssh -p $VPS_PORT $VPS_USER@$VPS_HOST "
    certbot --nginx -d $BOT_DOMAIN --non-interactive --agree-tos --email admin@$BOT_DOMAIN 2>/dev/null || echo 'SSL: Ejecutar manualmente: certbot --nginx -d $BOT_DOMAIN'
"

echo ""
echo "Configurando webhook..."
WEBHOOK_RESULT=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/setWebhook?url=https://$BOT_DOMAIN/index.php")
echo "Resultado webhook: $WEBHOOK_RESULT"

echo ""
echo "=============================================="
echo -e "${GREEN}   INSTALACION COMPLETADA${NC}"
echo "=============================================="
echo ""
echo "Tu bot deberia estar funcionando en:"
echo "  https://$BOT_DOMAIN"
echo ""
echo "Verificar webhook:"
echo "  curl \"https://api.telegram.org/bot$BOT_TOKEN/getWebhookInfo\""
echo ""
echo "Si SSL fallo, ejecutar en VPS:"
echo "  certbot --nginx -d $BOT_DOMAIN"
echo ""
echo "Ver logs en VPS:"
echo "  ssh -p $VPS_PORT $VPS_USER@$VPS_HOST"
echo "  tail -f $VPS_DIR/error_log.txt"
echo ""
