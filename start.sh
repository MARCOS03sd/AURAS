#!/bin/bash

echo "=========================================="
echo "   INICIANDO BOT DE TELEGRAM"
echo "=========================================="

echo ""
echo "[1/4] Verificando configuracion..."

if [ -z "$DATABASE_URL" ]; then
    echo "[WARN] DATABASE_URL no detectada, configurando desde PHP..."
fi

echo "[OK] Configuracion verificada"
echo ""
echo "[2/4] Inicializando base de datos y webhook..."
php setup_bot.php

echo ""
echo "[3/4] Verificando dependencias..."
if [ -f "vendor/autoload.php" ]; then
    echo "[OK] Dependencias principales instaladas"
else
    echo "[INFO] Instalando dependencias..."
    composer install --no-dev --optimize-autoloader 2>/dev/null || true
fi

echo ""
echo "[4/4] Iniciando servidor PHP..."
echo "=========================================="
echo "   Bot listo en http://0.0.0.0:5000"
echo "=========================================="
echo ""

php -S 0.0.0.0:5000
