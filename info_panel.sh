#!/bin/bash

GREEN='\033[0;32m'
CYAN='\033[0;36m'
YELLOW='\033[1;33m'
NC='\033[0m'

clear
echo -e "${CYAN}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${CYAN}║       REPLIT - SISTEMA DE DEPLOY AUTOMATICO                ║${NC}"
echo -e "${CYAN}║       Bot Iruma - VPS Deploy System v2.0                   ║${NC}"
echo -e "${CYAN}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "  ${YELLOW}Este Replit NO ejecuta el bot.${NC}"
echo -e "  Solo sirve para editar codigo y hacer deploy a tu VPS."
echo ""
echo -e "  ${CYAN}VPS:${NC} 85.31.233.46"
echo -e "  ${CYAN}Dominio:${NC} https://devsuroeoer.hopto.org"
echo ""
echo "────────────────────────────────────────────────────────────"
echo -e "  ${GREEN}COMANDO PRINCIPAL (ejecutar en Shell):${NC}"
echo "────────────────────────────────────────────────────────────"
echo ""
echo -e "  ${CYAN}bash auto_deploy.sh${NC}"
echo ""
echo "  Este comando hace TODO automaticamente:"
echo "  - Crea ZIP con todas las mejoras actuales"
echo "  - Lo sube a la VPS"
echo "  - Descomprime y reemplaza archivos"
echo "  - Borra archivos en conflicto"
echo "  - Instala todas las dependencias"
echo "  - Configura servicios permanentes"
echo "  - El bot NUNCA se apaga"
echo ""
echo "────────────────────────────────────────────────────────────"
echo -e "  ${GREEN}OTROS COMANDOS:${NC}"
echo "────────────────────────────────────────────────────────────"
echo ""
echo "  bash sync_to_vps.sh    - Solo subir archivos (rapido)"
echo "  bash check_vps.sh      - Ver estado del bot en VPS"
echo ""
echo "────────────────────────────────────────────────────────────"
echo -e "  ${GREEN}GATES DISPONIBLES:${NC}"
echo "────────────────────────────────────────────────────────────"

CCN_COUNT=$(ls Gateway/CCN/*.php 2>/dev/null | wc -l)
FREE_COUNT=$(ls Gateway/Free/*.php 2>/dev/null | wc -l)
CHARGED_COUNT=$(ls "Gateway/CCN CHARGED/"*.php 2>/dev/null | wc -l)

echo ""
echo -e "  Gates CCN: ${CYAN}$CCN_COUNT${NC} (incluye TLV)"
echo -e "  Gates Free: ${CYAN}$FREE_COUNT${NC}"
echo -e "  Gates Charged: ${CYAN}$CHARGED_COUNT${NC}"
echo ""
echo "────────────────────────────────────────────────────────────"
echo -e "  ${GREEN}PROXIES CONFIGURADOS:${NC}"
echo "────────────────────────────────────────────────────────────"

PROXY_COUNT=$(wc -l < proxies.txt 2>/dev/null || echo "0")
echo ""
echo -e "  Proxies HTTP: ${CYAN}$PROXY_COUNT${NC}"
echo "  El bot usara los proxies de proxies.txt automaticamente"
echo ""
echo "────────────────────────────────────────────────────────────"
echo -e "  ${GREEN}SERVICIOS PERMANENTES EN VPS:${NC}"
echo "────────────────────────────────────────────────────────────"
echo ""
echo "  - telegram-bot.service (auto-restart)"
echo "  - telegram-websocket.service"
echo "  - telegram-bot-keepalive (mantiene vivo)"
echo "  - telegram-bot-watcher (verifica cada minuto)"
echo ""
echo -e "  ${YELLOW}El bot sigue funcionando aunque:${NC}"
echo "  - Cierres sesion SSH"
echo "  - Cierres Replit"
echo "  - Se agoten creditos"
echo "  - Se reinicie la VPS"
echo ""
echo "────────────────────────────────────────────────────────────"

while true; do
    sleep 60
done
