#!/bin/bash

echo "=============================================="
echo "   DEPLOY AUTOMATICO A VPS - TELEGRAM BOT"
echo "=============================================="
echo ""

read -p "IP o dominio de tu VPS: " VPS_HOST
read -p "Usuario SSH (ej: root): " VPS_USER
read -p "Puerto SSH [22]: " VPS_PORT
VPS_PORT=${VPS_PORT:-22}
read -p "Directorio destino [/var/www/telegram-bot]: " VPS_DIR
VPS_DIR=${VPS_DIR:-/var/www/telegram-bot}

echo ""
echo "Conectando a $VPS_USER@$VPS_HOST:$VPS_PORT..."
echo "Se te pedira la contraseña SSH."
echo ""

EXCLUDE_FILES="--exclude='.git' --exclude='node_modules' --exclude='.cache' --exclude='.upm' --exclude='attached_assets' --exclude='.replit' --exclude='replit.nix' --exclude='.env' --exclude='webhook_config.json'"

echo "[1/5] Creando directorio en VPS..."
ssh -o StrictHostKeyChecking=no -p $VPS_PORT $VPS_USER@$VPS_HOST "mkdir -p $VPS_DIR"

echo ""
echo "[2/5] Subiendo archivos (esto puede tomar unos minutos)..."
rsync -avz --progress -e "ssh -o StrictHostKeyChecking=no -p $VPS_PORT" \
    $EXCLUDE_FILES \
    ./ $VPS_USER@$VPS_HOST:$VPS_DIR/

echo ""
echo "[3/5] Configurando permisos..."
ssh -p $VPS_PORT $VPS_USER@$VPS_HOST "chown -R www-data:www-data $VPS_DIR 2>/dev/null || chown -R apache:apache $VPS_DIR 2>/dev/null || true; chmod -R 755 $VPS_DIR; chmod -R 777 $VPS_DIR/logs $VPS_DIR/data $VPS_DIR/Cache 2>/dev/null || true"

echo ""
echo "[4/5] Instalando dependencias en VPS..."
ssh -p $VPS_PORT $VPS_USER@$VPS_HOST "cd $VPS_DIR && composer install --no-dev --optimize-autoloader 2>/dev/null || echo 'Composer no encontrado o ya instalado'"

echo ""
echo "[5/5] Verificando instalacion..."
ssh -p $VPS_PORT $VPS_USER@$VPS_HOST "ls -la $VPS_DIR/index.php && echo '' && echo 'Archivos subidos correctamente!'"

echo ""
echo "=============================================="
echo "   DEPLOY COMPLETADO"
echo "=============================================="
echo ""
echo "SIGUIENTE PASO - Crear archivo .env en VPS:"
echo "  ssh -p $VPS_PORT $VPS_USER@$VPS_HOST"
echo "  cd $VPS_DIR"
echo "  cp .env.example .env"
echo "  nano .env"
echo ""
echo "Luego configura el webhook:"
echo "  curl \"https://api.telegram.org/bot\$TELEGRAM_BOT_TOKEN/setWebhook?url=https://TU_DOMINIO/index.php\""
echo ""
