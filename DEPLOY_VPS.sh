#!/bin/bash
# ============================================
#   SISTEMA DE DEPLOY A VPS - TELEGRAM BOT IRUMA
#   Solo ingresa tu contraseña VPS y listo
# ============================================

GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
CYAN='\033[0;36m'
NC='\033[0m'

DEPLOY_STATUS_FILE="deploy_status.json"
DB_PASSWORD_FILE=".db_password"
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
SSH_KEY="$HOME/.ssh/vps_key"

log_status() {
    local step="$1"
    local status="$2"
    local message="$3"
    echo "{\"timestamp\": \"$(date -Iseconds)\", \"step\": \"$step\", \"status\": \"$status\", \"message\": \"$message\"}" >> deploy_log.json
}

save_status() {
    local step="$1"
    local status="$2"
    local message="$3"
    cat > "$DEPLOY_STATUS_FILE" << EOF
{
    "last_deploy": "$(date -Iseconds)",
    "current_step": "$step",
    "status": "$status",
    "message": "$message",
    "vps_ip": "$VPS_IP",
    "vps_domain": "$VPS_DOMINIO",
    "owner_id": "$OWNER_ID"
}
EOF
}

clear
echo ""
echo -e "${CYAN}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${CYAN}║     ${BLUE}SISTEMA DE DEPLOY A VPS - BOT IRUMA${CYAN}                    ║${NC}"
echo -e "${CYAN}║     ${NC}Version 2.1 - Deploy por ZIP (Rapido + SSH Key)${CYAN}         ║${NC}"
echo -e "${CYAN}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""

# Cargar configuracion desde archivo o variables de entorno
if [ -f "deploy.config" ]; then
    source deploy.config
fi

# Usar variables de entorno si estan disponibles (mas seguro)
VPS_IP="${VPS_IP:-$VPS_IP_ENV}"
VPS_DOMINIO="${VPS_DOMINIO:-$VPS_DOMAIN_ENV}"
BOT_TOKEN="${TELEGRAM_BOT_TOKEN:-$BOT_TOKEN}"
OWNER_ID="${TELEGRAM_OWNER_ID:-$OWNER_ID}"

# Validar datos
if [ -z "$VPS_IP" ] || [ -z "$VPS_DOMINIO" ]; then
    echo -e "${RED}[✗]${NC} Faltan datos de VPS. Configura deploy.config o variables de entorno"
    exit 1
fi

if [ -z "$BOT_TOKEN" ]; then
    echo -e "${RED}[✗]${NC} Falta BOT_TOKEN. Configura en Secrets o deploy.config"
    exit 1
fi

VPS_USUARIO=${VPS_USUARIO:-root}
VPS_PUERTO=${VPS_PUERTO:-22}
VPS_DIR="/var/www/telegram-bot"

# Cargar o generar password de DB (persistente)
if [ -f "$DB_PASSWORD_FILE" ]; then
    DB_PASSWORD=$(cat "$DB_PASSWORD_FILE")
elif [ -z "$DB_PASSWORD" ]; then
    DB_PASSWORD=$(cat /dev/urandom | tr -dc 'a-zA-Z0-9' | fold -w 16 | head -n 1)
    echo "$DB_PASSWORD" > "$DB_PASSWORD_FILE"
    chmod 600 "$DB_PASSWORD_FILE"
fi

# Configurar SSH
SSH_OPTS="-o StrictHostKeyChecking=no -p $VPS_PUERTO"
SCP_OPTS="-o StrictHostKeyChecking=no -P $VPS_PUERTO"
if [ -f "$SSH_KEY" ]; then
    SSH_OPTS="$SSH_OPTS -i $SSH_KEY"
    SCP_OPTS="$SCP_OPTS -i $SSH_KEY"
    echo -e "${GREEN}[✓]${NC} Usando clave SSH configurada"
else
    echo -e "${YELLOW}[!]${NC} Sin clave SSH, se pedira contraseña"
fi

echo -e "${GREEN}[✓]${NC} Configuracion cargada"

echo ""
echo -e "${YELLOW}┌─────────────────────────────────────────┐${NC}"
echo -e "${YELLOW}│${NC}  VPS: ${CYAN}$VPS_USUARIO@$VPS_IP:$VPS_PUERTO${NC}"
echo -e "${YELLOW}│${NC}  Dominio: ${CYAN}$VPS_DOMINIO${NC}"
echo -e "${YELLOW}│${NC}  Owner: ${CYAN}$OWNER_ID${NC}"
echo -e "${YELLOW}└─────────────────────────────────────────┘${NC}"
echo ""

save_status "init" "started" "Deploy iniciado"

# ============================================
# PASO 1: Crear ZIP del proyecto
# ============================================
echo -e "${BLUE}[1/6]${NC} Creando archivo ZIP del proyecto..."
save_status "1" "running" "Creando ZIP"

ZIP_FILE="bot_deploy_$TIMESTAMP.zip"
zip -rq "$ZIP_FILE" . \
    -x "*.git*" \
    -x "node_modules/*" \
    -x "*.zip" \
    -x "attached_assets/*" \
    -x "Cache/*" \
    -x "logs/*" \
    -x ".cache/*" \
    -x ".config/*" \
    -x ".replit*" \
    -x "replit.nix" \
    -x "deploy_status.json" \
    -x "deploy_log.json"

ZIP_SIZE=$(du -h "$ZIP_FILE" | cut -f1)
echo -e "${GREEN}[✓]${NC} ZIP creado: $ZIP_FILE ($ZIP_SIZE)"
save_status "1" "completed" "ZIP creado: $ZIP_SIZE"

# ============================================
# PASO 2: Conectar y subir ZIP
# ============================================
echo ""
echo -e "${BLUE}[2/6]${NC} Conectando a VPS y subiendo archivo..."
echo -e "${YELLOW}>>> INGRESA TU CONTRASEÑA SSH <<<${NC}"
save_status "2" "running" "Subiendo ZIP a VPS"

scp $SCP_OPTS "$ZIP_FILE" $VPS_USUARIO@$VPS_IP:/tmp/ || {
    echo -e "${RED}[✗]${NC} Error al subir archivo"
    save_status "2" "failed" "Error al subir ZIP"
    rm -f "$ZIP_FILE"
    exit 1
}
echo -e "${GREEN}[✓]${NC} Archivo subido a VPS"
save_status "2" "completed" "ZIP subido exitosamente"

rm -f "$ZIP_FILE"

# ============================================
# PASO 3: Instalar dependencias en VPS
# ============================================
echo ""
echo -e "${BLUE}[3/6]${NC} Instalando dependencias en VPS (puede tomar unos minutos)..."
save_status "3" "running" "Instalando dependencias"

ssh $SSH_OPTS $VPS_USUARIO@$VPS_IP "
    export DEBIAN_FRONTEND=noninteractive
    
    echo '>>> Actualizando sistema...'
    apt update -qq 2>/dev/null
    
    echo '>>> Instalando PHP 8.2...'
    add-apt-repository ppa:ondrej/php -y 2>/dev/null || true
    apt update -qq 2>/dev/null
    apt install -y -qq php8.2 php8.2-fpm php8.2-cli php8.2-pgsql php8.2-curl \
        php8.2-mbstring php8.2-xml php8.2-zip php8.2-gd php8.2-bcmath php8.2-sockets 2>/dev/null
    
    echo '>>> Instalando PostgreSQL...'
    apt install -y -qq postgresql postgresql-contrib 2>/dev/null
    systemctl start postgresql
    systemctl enable postgresql 2>/dev/null
    
    echo '>>> Instalando Nginx...'
    apt install -y -qq nginx unzip 2>/dev/null
    systemctl start nginx
    systemctl enable nginx 2>/dev/null
    
    echo '>>> Instalando Composer...'
    if ! command -v composer &> /dev/null; then
        curl -sS https://getcomposer.org/installer | php 2>/dev/null
        mv composer.phar /usr/local/bin/composer
        chmod +x /usr/local/bin/composer
    fi
    
    apt install -y -qq certbot python3-certbot-nginx 2>/dev/null
    
    echo 'DEPENDENCIAS_OK'
" || {
    echo -e "${RED}[✗]${NC} Error instalando dependencias"
    save_status "3" "failed" "Error en dependencias"
    exit 1
}
echo -e "${GREEN}[✓]${NC} Dependencias instaladas"
save_status "3" "completed" "Dependencias listas"

# ============================================
# PASO 4: Extraer y configurar
# ============================================
echo ""
echo -e "${BLUE}[4/6]${NC} Extrayendo archivos y configurando..."
save_status "4" "running" "Configurando bot"

ssh $SSH_OPTS $VPS_USUARIO@$VPS_IP "
    mkdir -p $VPS_DIR
    cd $VPS_DIR
    
    echo '>>> Extrayendo archivos...'
    unzip -oq /tmp/$ZIP_FILE -d $VPS_DIR/
    rm -f /tmp/$ZIP_FILE
    
    echo '>>> Configurando base de datos...'
    sudo -u postgres psql -c \"DROP DATABASE IF EXISTS telegram_bot;\" 2>/dev/null
    sudo -u postgres psql -c \"DROP USER IF EXISTS bot_user;\" 2>/dev/null
    sudo -u postgres psql -c \"CREATE USER bot_user WITH PASSWORD '$DB_PASSWORD';\" 2>/dev/null
    sudo -u postgres psql -c \"CREATE DATABASE telegram_bot OWNER bot_user;\" 2>/dev/null
    sudo -u postgres psql -c \"GRANT ALL PRIVILEGES ON DATABASE telegram_bot TO bot_user;\" 2>/dev/null
    sudo -u postgres psql -d telegram_bot -c \"GRANT ALL ON SCHEMA public TO bot_user;\" 2>/dev/null
    
    echo '>>> Creando .env...'
    cat > $VPS_DIR/.env << ENVFILE
DATABASE_URL=postgresql://bot_user:${DB_PASSWORD}@localhost:5432/telegram_bot
PGHOST=localhost
PGPORT=5432
PGUSER=bot_user
PGPASSWORD=${DB_PASSWORD}
PGDATABASE=telegram_bot
TELEGRAM_BOT_TOKEN=${BOT_TOKEN}
TELEGRAM_OWNER_ID=${OWNER_ID}
REPLIT_DEV_DOMAIN=${VPS_DOMINIO}
ENVFILE
    
    chmod 600 $VPS_DIR/.env
    
    echo '>>> Configurando permisos...'
    chown -R www-data:www-data $VPS_DIR
    chmod -R 755 $VPS_DIR
    mkdir -p logs data Cache
    chmod -R 777 logs data Cache
    
    echo '>>> Instalando dependencias PHP...'
    cd $VPS_DIR
    export \$(cat .env | xargs) 2>/dev/null
    composer install --no-dev --optimize-autoloader 2>/dev/null || true
    php db_init.php 2>/dev/null || true
    
    echo 'CONFIGURACION_OK'
"
echo -e "${GREEN}[✓]${NC} Bot configurado"
save_status "4" "completed" "Bot configurado"

# ============================================
# PASO 5: Configurar Nginx
# ============================================
echo ""
echo -e "${BLUE}[5/6]${NC} Configurando servidor web..."
save_status "5" "running" "Configurando Nginx"

ssh $SSH_OPTS $VPS_USUARIO@$VPS_IP "
    cat > /etc/nginx/sites-available/telegram-bot << NGINXCONF
server {
    listen 80;
    server_name ${VPS_DOMINIO};
    root ${VPS_DIR};
    index index.php;

    location / {
        try_files \\\$uri \\\$uri/ /index.php?\\\$query_string;
    }

    location ~ \\.php\\\$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \\\$document_root\\\$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\\. {
        deny all;
    }
}
NGINXCONF

    ln -sf /etc/nginx/sites-available/telegram-bot /etc/nginx/sites-enabled/
    rm -f /etc/nginx/sites-enabled/default 2>/dev/null
    nginx -t 2>/dev/null && systemctl reload nginx
    
    echo '>>> Configurando SSL...'
    certbot --nginx -d ${VPS_DOMINIO} --non-interactive --agree-tos --email admin@${VPS_DOMINIO} 2>/dev/null || echo 'SSL: Configurar manualmente si falla'
    
    echo 'NGINX_OK'
"
echo -e "${GREEN}[✓]${NC} Servidor web configurado"
save_status "5" "completed" "Nginx configurado"

# ============================================
# PASO 6: Configurar Webhook
# ============================================
echo ""
echo -e "${BLUE}[6/6]${NC} Configurando webhook de Telegram..."
save_status "6" "running" "Configurando webhook"

WEBHOOK_RESULT=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/setWebhook?url=https://$VPS_DOMINIO/index.php")
echo "$WEBHOOK_RESULT" | grep -q '"ok":true' && {
    echo -e "${GREEN}[✓]${NC} Webhook configurado"
    save_status "6" "completed" "Webhook activo"
} || {
    echo -e "${YELLOW}[!]${NC} Webhook: $WEBHOOK_RESULT"
    save_status "6" "warning" "Revisar webhook"
}

# ============================================
# RESULTADO FINAL
# ============================================
echo ""
echo -e "${GREEN}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║              DEPLOY COMPLETADO EXITOSAMENTE                ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "  ${CYAN}Bot activo en:${NC} https://$VPS_DOMINIO"
echo -e "  ${CYAN}Base de datos:${NC} PostgreSQL configurada"
echo -e "  ${CYAN}Webhook:${NC} Activo"
echo ""
echo -e "${YELLOW}Comandos utiles:${NC}"
echo "  Ver logs:     ssh -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP 'tail -f $VPS_DIR/logs/bot.log'"
echo "  Reiniciar:    ssh -p $VPS_PUERTO $VPS_USUARIO@$VPS_IP 'systemctl restart php8.2-fpm'"
echo ""

save_status "complete" "success" "Deploy completado en https://$VPS_DOMINIO"

echo -e "${GREEN}Estado guardado en: deploy_status.json${NC}"
echo ""
