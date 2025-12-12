#!/bin/bash
# Script para cambiar el webhook a la VPS

BOT_TOKEN="${TELEGRAM_BOT_TOKEN:-8392121956:AAFFsk9XBKWnNHduR2kv9uJtzxfK1XTqNik}"
VPS_DOMAIN="${VPS_DOMAIN:-devsuroeoer.hopto.org}"

echo "Cambiando webhook a VPS: https://$VPS_DOMAIN/index.php"

curl -s "https://api.telegram.org/bot$BOT_TOKEN/deleteWebhook?drop_pending_updates=true"
sleep 2
curl -s "https://api.telegram.org/bot$BOT_TOKEN/setWebhook?url=https://$VPS_DOMAIN/index.php"

echo ""
echo "Verificando:"
curl -s "https://api.telegram.org/bot$BOT_TOKEN/getWebhookInfo"
