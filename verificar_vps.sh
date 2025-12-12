#!/bin/bash
# ============================================
#   VERIFICAR ESTADO DE VPS
#   Muestra el estado actual del bot en VPS
# ============================================

GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

VPS_IP="85.31.233.46"
VPS_USER="root"
VPS_PORT="22"
BOT_TOKEN="8392121956:AAFFsk9XBKWnNHduR2kv9uJtzxfK1XTqNik"

echo ""
echo -e "${BLUE}============================================${NC}"
echo -e "${BLUE}   ESTADO DEL BOT EN VPS${NC}"
echo -e "${BLUE}============================================${NC}"
echo ""

# Verificar HTTPS
echo -e "${YELLOW}[1/5]${NC} Verificando HTTPS..."
HTTP_STATUS=$(curl -s -o /dev/null -w "%{http_code}" https://devsuroeoer.hopto.org/ 2>/dev/null)
if [ "$HTTP_STATUS" == "200" ]; then
    echo -e "${GREEN}[OK]${NC} HTTPS funcionando (Status: $HTTP_STATUS)"
else
    echo -e "${RED}[ERROR]${NC} HTTPS no responde (Status: $HTTP_STATUS)"
fi

# Verificar Webhook
echo ""
echo -e "${YELLOW}[2/5]${NC} Verificando Webhook de Telegram..."
WEBHOOK_INFO=$(curl -s "https://api.telegram.org/bot$BOT_TOKEN/getWebhookInfo")
WEBHOOK_URL=$(echo $WEBHOOK_INFO | grep -o '"url":"[^"]*"' | cut -d'"' -f4)
echo -e "${GREEN}[OK]${NC} Webhook: $WEBHOOK_URL"

# Verificar conexion SSH
echo ""
echo -e "${YELLOW}[3/5]${NC} Verificando conexion SSH..."
if [ -z "$VPS_SSH_PASSWORD" ]; then
    echo -e "${YELLOW}[SKIP]${NC} No hay clave SSH configurada"
else
    sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -o ConnectTimeout=5 -p $VPS_PORT $VPS_USER@$VPS_IP "echo 'OK'" 2>/dev/null && \
        echo -e "${GREEN}[OK]${NC} SSH conectado" || \
        echo -e "${RED}[ERROR]${NC} No se puede conectar por SSH"
fi

# Verificar servicios en VPS
echo ""
echo -e "${YELLOW}[4/5]${NC} Verificando servicios en VPS..."
if [ -n "$VPS_SSH_PASSWORD" ]; then
    sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PORT $VPS_USER@$VPS_IP "
        echo 'PHP-FPM:' \$(systemctl is-active php8.2-fpm)
        echo 'Nginx:' \$(systemctl is-active nginx)
        echo 'PostgreSQL:' \$(systemctl is-active postgresql)
    " 2>/dev/null
else
    echo -e "${YELLOW}[SKIP]${NC} Requiere clave SSH"
fi

# Ver ultimos logs
echo ""
echo -e "${YELLOW}[5/5]${NC} Ultimos logs del bot..."
if [ -n "$VPS_SSH_PASSWORD" ]; then
    sshpass -p "$VPS_SSH_PASSWORD" ssh -o StrictHostKeyChecking=no -p $VPS_PORT $VPS_USER@$VPS_IP "
        tail -5 /var/www/telegram-bot/error_log.txt 2>/dev/null || echo 'Sin errores recientes'
    " 2>/dev/null
else
    echo -e "${YELLOW}[SKIP]${NC} Requiere clave SSH"
fi

echo ""
echo -e "${BLUE}============================================${NC}"
echo ""
