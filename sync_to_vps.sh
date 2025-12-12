#!/bin/bash
# ============================================
#   SINCRONIZAR ARCHIVOS A VPS (RAPIDO)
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
TIMESTAMP=$(date +%Y%m%d_%H%M%S)

echo ""
echo -e "${CYAN}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${CYAN}║     SINCRONIZAR ARCHIVOS A VPS                             ║${NC}"
echo -e "${CYAN}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""

SSH_OPTS="-o StrictHostKeyChecking=no -p $VPS_PUERTO"
if [ -f "$SSH_KEY" ]; then
    SSH_OPTS="$SSH_OPTS -i $SSH_KEY"
    echo -e "${GREEN}[OK]${NC} Usando clave SSH configurada"
else
    echo -e "${YELLOW}[!]${NC} Sin clave SSH, se pedira contraseña"
fi

echo ""
echo -e "${YELLOW}[1/3]${NC} Creando archivo ZIP..."

ZIP_FILE="/tmp/bot_sync_$TIMESTAMP.zip"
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
    -x "deploy_log.json" \
    -x ".upm/*"

ZIP_SIZE=$(du -h "$ZIP_FILE" | cut -f1)
echo -e "${GREEN}[OK]${NC} ZIP creado: $ZIP_SIZE"

echo ""
echo -e "${YELLOW}[2/3]${NC} Subiendo a VPS..."

scp $SSH_OPTS "$ZIP_FILE" $VPS_USUARIO@$VPS_IP:/tmp/ || {
    echo -e "${RED}[ERROR]${NC} No se pudo subir el archivo"
    rm -f "$ZIP_FILE"
    exit 1
}

echo -e "${GREEN}[OK]${NC} Archivo subido"

echo ""
echo -e "${YELLOW}[3/3]${NC} Extrayendo en VPS..."

ssh $SSH_OPTS $VPS_USUARIO@$VPS_IP "
    cd $VPS_DIR
    unzip -oq /tmp/bot_sync_$TIMESTAMP.zip -d $VPS_DIR/
    rm -f /tmp/bot_sync_$TIMESTAMP.zip
    chown -R www-data:www-data $VPS_DIR 2>/dev/null || true
    echo 'OK'
"

rm -f "$ZIP_FILE"

echo ""
echo -e "${GREEN}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║     SINCRONIZACION COMPLETADA                              ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "Bot actualizado en: ${CYAN}https://$VPS_DOMINIO${NC}"
echo ""
