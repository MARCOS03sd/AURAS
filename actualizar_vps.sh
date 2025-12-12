#!/bin/bash
# ============================================
#   ACTUALIZAR BOT EN VPS
#   Sube los cambios de Replit a la VPS
# ============================================

GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m'

VPS_IP="85.31.233.46"
VPS_USER="root"
VPS_PORT="22"
VPS_DIR="/var/www/telegram-bot"

echo ""
echo -e "${YELLOW}============================================${NC}"
echo -e "${YELLOW}   ACTUALIZANDO BOT EN VPS${NC}"
echo -e "${YELLOW}============================================${NC}"
echo ""

# Verificar si tenemos la clave SSH
if [ -z "$VPS_SSH_PASSWORD" ]; then
    echo -e "${RED}[ERROR]${NC} No se encontro VPS_SSH_PASSWORD"
    echo "Asegurate de tener el secreto configurado en Replit"
    exit 1
fi

echo -e "${YELLOW}[1/4]${NC} Verificando conexion..."
sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -o ConnectTimeout=10 -p $VPS_PORT $VPS_USER@$VPS_IP "echo 'OK'" || {
    echo -e "${RED}[ERROR]${NC} No se puede conectar a la VPS"
    exit 1
}
echo -e "${GREEN}[OK]${NC} Conexion establecida"

echo ""
echo -e "${YELLOW}[2/4]${NC} Subiendo archivos actualizados..."
sshpass -p "$VPS_SSH_PASSWORD" rsync -avz --progress -e "ssh -o StrictHostKeyChecking=no -p $VPS_PORT" \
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
    --exclude='__pycache__' \
    --exclude='.config' \
    --exclude='.local' \
    --exclude='VPS_DEPLOY_STATUS.md' \
    ./ $VPS_USER@$VPS_IP:$VPS_DIR/

echo -e "${GREEN}[OK]${NC} Archivos subidos"

echo ""
echo -e "${YELLOW}[3/4]${NC} Configurando permisos..."
sshpass -p "$VPS_SSH_PASSWORD" ssh -p $VPS_PORT $VPS_USER@$VPS_IP "
    chown -R www-data:www-data $VPS_DIR
    chmod -R 755 $VPS_DIR
    chmod -R 777 $VPS_DIR/logs $VPS_DIR/data $VPS_DIR/Cache 2>/dev/null
    chmod 600 $VPS_DIR/.env
"
echo -e "${GREEN}[OK]${NC} Permisos configurados"

echo ""
echo -e "${YELLOW}[4/4]${NC} Reiniciando PHP-FPM..."
sshpass -p "$VPS_SSH_PASSWORD" ssh -p $VPS_PORT $VPS_USER@$VPS_IP "systemctl restart php8.2-fpm"
echo -e "${GREEN}[OK]${NC} PHP-FPM reiniciado"

echo ""
echo -e "${GREEN}============================================${NC}"
echo -e "${GREEN}   ACTUALIZACION COMPLETADA${NC}"
echo -e "${GREEN}============================================${NC}"
echo ""
echo "Tu bot esta actualizado en: https://devsuroeoer.hopto.org"
echo ""
