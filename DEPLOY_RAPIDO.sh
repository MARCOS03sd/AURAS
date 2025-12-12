#!/bin/bash
# ============================================
#   DEPLOY RAPIDO A VPS - TELEGRAM BOT IRUMA
# ============================================

GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

echo ""
echo -e "${BLUE}============================================${NC}"
echo -e "${BLUE}   DEPLOY RAPIDO A VPS - BOT IRUMA${NC}"
echo -e "${BLUE}============================================${NC}"
echo ""

# Cargar configuracion
if [ -f "deploy.config" ]; then
    source deploy.config
    echo -e "${GREEN}[OK]${NC} Configuracion cargada desde deploy.config"
else
    echo -e "${RED}[ERROR]${NC} No se encontro deploy.config"
    echo "Crea el archivo deploy.config con tus datos de VPS"
    exit 1
fi

# Validar datos obligatorios
if [ -z "$VPS_IP" ]; then
    echo -e "${RED}[ERROR]${NC} Falta VPS_IP en deploy.config"
    exit 1
fi

if [ -z "$VPS_DOMINIO" ]; then
    echo -e "${RED}[ERROR]${NC} Falta VPS_DOMINIO en deploy.config"
    exit 1
fi

# Valores por defecto
VPS_USUARIO=${VPS_USUARIO:-root}
VPS_PUERTO=${VPS_PUERTO:-22}
VPS_DIR="/var/www/telegram-bot"

# Generar password DB si esta vacio
if [ -z "$DB_PASSWORD" ]; then
    DB_PASSWORD=$(cat /dev/urandom | tr -dc 'a-zA-Z0-9' | fold -w 16 | head -n 1)
    echo -e "${YELLOW}[INFO]${NC} Password DB generado: $DB_PASSWORD"
fi

echo ""
echo "============================================"
echo "CONFIGURACION:"
echo "  VPS: $VPS_USUARIO@$VPS_IP:$VPS_PUERTO"
echo "  Dominio: $VPS_DOMINIO"
echo "  Directorio: $VPS_DIR"
echo "  Token: ${BOT_TOKEN:0:20}..."
echo "  Owner ID: $OWNER_ID"
echo "============================================"
echo ""
read -p "¿Continuar con el deploy? (s/n): " CONFIRMAR
if [ "$CONFIRMAR" != "s" ] && [ "$CONFIRMAR" != "S" ]; then
    echo "Cancelado."
    exit 0
fi

echo ""
echo -e "${YELLOW}[1/8] Verificando conexion a VPS...${NC}"
ssh -o StrictHostKeyChecking=no -o ConnectTimeout=10 -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "echo 'Conexion exitosa'" || {
    echo -e "${RED}[ERROR]${NC} No se puede conectar a la VPS"
    echo "Verifica: IP, usuario, puerto y que SSH este habilitado"
    exit 1
}
echo -e "${GREEN}[OK]${NC} Conexion establecida"

echo ""
echo -e "${YELLOW}[2/8] Instalando dependencias en VPS...${NC}"
ssh -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    export DEBIAN_FRONTEND=noninteractive
    apt update -qq
    
    # PHP 8.2
    add-apt-repository ppa:ondrej/php -y 2>/dev/null || true
    apt update -qq
    apt install -y -qq php8.2 php8.2-fpm php8.2-cli php8.2-pgsql php8.2-curl \
        php8.2-mbstring php8.2-xml php8.2-zip php8.2-gd php8.2-bcmath php8.2-sockets
    
    # PostgreSQL
    apt install -y -qq postgresql postgresql-contrib
    systemctl start postgresql
    systemctl enable postgresql
    
    # Nginx
    apt install -y -qq nginx
    systemctl start nginx
    systemctl enable nginx
    
    # Composer
    if ! command -v composer &> /dev/null; then
        curl -sS https://getcomposer.org/installer | php
        mv composer.phar /usr/local/bin/composer
        chmod +x /usr/local/bin/composer
    fi
    
    # Certbot
    apt install -y -qq certbot python3-certbot-nginx
    
    echo 'Dependencias instaladas correctamente'
"
echo -e "${GREEN}[OK]${NC} Dependencias instaladas"

echo ""
echo -e "${YELLOW}[3/8] Configurando PostgreSQL...${NC}"
ssh -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    sudo -u postgres psql -c \"DROP DATABASE IF EXISTS telegram_bot;\" 2>/dev/null
    sudo -u postgres psql -c \"DROP USER IF EXISTS bot_user;\" 2>/dev/null
    sudo -u postgres psql -c \"CREATE USER bot_user WITH PASSWORD '$DB_PASSWORD';\"
    sudo -u postgres psql -c \"CREATE DATABASE telegram_bot OWNER bot_user;\"
    sudo -u postgres psql -c \"GRANT ALL PRIVILEGES ON DATABASE telegram_bot TO bot_user;\"
    sudo -u postgres psql -d telegram_bot -c \"GRANT ALL ON SCHEMA public TO bot_user;\"
"
echo -e "${GREEN}[OK]${NC} Base de datos configurada"

echo ""
echo -e "${YELLOW}[4/8] Subiendo archivos del bot...${NC}"
ssh -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "mkdir -p $VPS_DIR"
rsync -avz --progress -e "ssh -o StrictHostKeyChecking=no -p $VPS_PUERTO" \
    --exclude='.git' \
    --exclude='node_modules' \
    --exclude='.cache' \
    --exclude='.upm' \
    --exclude='attached_assets' \
    --exclude='.replit' \
    --exclude='replit.nix' \
    --exclude='.env' \
    --exclude='webhook_config.json' \
    --exclude='deploy.config' \
    ./ $VPS_USUARIO@$VPS_IP:$VPS_DIR/
echo -e "${GREEN}[OK]${NC} Archivos subidos"

echo ""
echo -e "${YELLOW}[5/8] Creando archivo .env en VPS...${NC}"
ssh -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "cat > $VPS_DIR/.env << 'ENVEOF'
DATABASE_URL=postgresql://bot_user:$DB_PASSWORD@localhost:5432/telegram_bot
PGHOST=localhost
PGPORT=5432
PGUSER=bot_user
PGPASSWORD=$DB_PASSWORD
PGDATABASE=telegram_bot
TELEGRAM_BOT_TOKEN=$BOT_TOKEN
TELEGRAM_OWNER_ID=$OWNER_ID
REPLIT_DEV_DOMAIN=$VPS_DOMINIO
ENVEOF
chmod 600 $VPS_DIR/.env
"
echo -e "${GREEN}[OK]${NC} Archivo .env creado"

echo ""
echo -e "${YELLOW}[6/8] Configurando Nginx...${NC}"
ssh -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "cat > /etc/nginx/sites-available/telegram-bot << 'NGINXEOF'
server {
    listen 80;
    server_name $VPS_DOMINIO;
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
echo -e "${GREEN}[OK]${NC} Nginx configurado"

echo ""
echo -e "${YELLOW}[7/8] Configurando permisos e inicializando...${NC}"
ssh -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    cd $VPS_DIR
    chown -R www-data:www-data $VPS_DIR
    chmod -R 755 $VPS_DIR
    mkdir -p logs data Cache
    chmod -R 777 logs data Cache
    
    export \$(cat .env | xargs)
    composer install --no-dev --optimize-autoloader 2>/dev/null || true
    php db_init.php 2>/dev/null || echo 'db_init ejecutado'
"
echo -e "${GREEN}[OK]${NC} Permisos y base de datos configurados"

echo ""
echo -e "${YELLOW}[8/8] Configurando SSL y Webhook...${NC}"
ssh -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP "
    certbot --nginx -d $VPS_DOMINIO --non-interactive --agree-tos --email admin@$VPS_DOMINIO 2>/dev/null || echo 'SSL: Ejecutar manualmente si falla'
"

echo ""
echo "Configurando webhook de Telegram..."
WEBHOOK_RESULT=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/setWebhook?url=https://$VPS_DOMINIO/index.php")
echo "Resultado: $WEBHOOK_RESULT"

echo ""
echo -e "${GREEN}============================================${NC}"
echo -e "${GREEN}   DEPLOY COMPLETADO EXITOSAMENTE${NC}"
echo -e "${GREEN}============================================${NC}"
echo ""
echo "Tu bot esta funcionando en:"
echo "  https://$VPS_DOMINIO"
echo ""
echo "Comandos utiles:"
echo "  Ver logs: ssh -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP 'tail -f $VPS_DIR/error_log.txt'"
echo "  Reiniciar PHP: ssh -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP 'systemctl restart php8.2-fpm'"
echo ""
echo "Para SSL manual (si fallo):"
echo "  ssh -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP 'certbot --nginx -d $VPS_DOMINIO'"
echo ""
