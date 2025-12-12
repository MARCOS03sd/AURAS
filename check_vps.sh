#!/bin/bash
# ============================================
#   VERIFICAR ESTADO DEL BOT EN VPS
# ============================================

GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m'

source deploy.config 2>/dev/null || {
    echo -e "${RED}[ERROR]${NC} No se encontro deploy.config"
    exit 1
}

VPS_USUARIO=${VPS_USUARIO:-root}
VPS_PUERTO=${VPS_PUERTO:-22}
VPS_DIR="/var/www/telegram-bot"
SSH_KEY="$HOME/.ssh/vps_key"

echo ""
echo -e "${CYAN}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${CYAN}║     ESTADO DEL BOT EN VPS                                  ║${NC}"
echo -e "${CYAN}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""

SSH_OPTS="-o StrictHostKeyChecking=no -o ConnectTimeout=10 -p $VPS_PUERTO"
if [ -f "$SSH_KEY" ]; then
    SSH_OPTS="$SSH_OPTS -i $SSH_KEY"
fi

echo -e "${YELLOW}Verificando servicios...${NC}"
echo ""

ssh $SSH_OPTS $VPS_USUARIO@$VPS_IP "
    echo '=== SERVICIOS ==='
    echo ''
    
    if systemctl is-active --quiet nginx; then
        echo '[OK] Nginx: Activo'
    else
        echo '[X] Nginx: Inactivo'
    fi
    
    if systemctl is-active --quiet php8.2-fpm; then
        echo '[OK] PHP-FPM: Activo'
    else
        echo '[X] PHP-FPM: Inactivo'
    fi
    
    if systemctl is-active --quiet postgresql; then
        echo '[OK] PostgreSQL: Activo'
    else
        echo '[X] PostgreSQL: Inactivo'
    fi
    
    echo ''
    echo '=== WEBHOOK ==='
    curl -s 'https://api.telegram.org/bot$BOT_TOKEN/getWebhookInfo' | grep -o '\"url\":\"[^\"]*\"' | head -1
    
    echo ''
    echo '=== ULTIMOS LOGS ==='
    if [ -f '$VPS_DIR/logs/bot.log' ]; then
        tail -5 $VPS_DIR/logs/bot.log 2>/dev/null || echo 'Sin logs'
    else
        echo 'Archivo de log no existe'
    fi
    
    echo ''
    echo '=== ERRORES RECIENTES ==='
    if [ -f '$VPS_DIR/error_log.txt' ]; then
        tail -5 $VPS_DIR/error_log.txt 2>/dev/null || echo 'Sin errores'
    else
        echo 'Sin errores registrados'
    fi
" 2>/dev/null || {
    echo -e "${RED}[ERROR]${NC} No se pudo conectar a la VPS"
    echo ""
    echo "Verifica:"
    echo "  1. Que la VPS este encendida"
    echo "  2. Que tu clave SSH este configurada (bash setup_ssh.sh)"
    echo "  3. Que la IP sea correcta: $VPS_IP"
}

echo ""
echo -e "Bot URL: ${CYAN}https://$VPS_DOMINIO${NC}"
echo ""
