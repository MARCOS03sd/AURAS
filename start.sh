#!/bin/bash

echo "=========================================="
echo "   INICIANDO BOT DE TELEGRAM"
echo "=========================================="

echo ""
echo "[1/5] Verificando configuracion..."

if [ -z "$DATABASE_URL" ]; then
    echo "[WARN] DATABASE_URL no detectada, configurando desde PHP..."
fi

echo "[OK] Configuracion verificada"
echo ""
echo "[2/5] Creando directorio de datos..."
mkdir -p data
echo "[OK] Directorio data/ listo"

echo ""
echo "[3/5] Inicializando base de datos, auto-registro y webhook..."
php setup_bot.php

echo ""
echo "[4/5] Verificando dependencias..."
if [ -f "vendor/autoload.php" ]; then
    echo "[OK] Dependencias principales instaladas"
else
    echo "[INFO] Instalando dependencias..."
    composer install --no-dev --optimize-autoloader 2>/dev/null || true
fi

echo ""
echo "[5/5] Iniciando servidor PHP..."
echo "=========================================="
echo "   Bot listo en http://0.0.0.0:5000"
echo "=========================================="
echo ""

php -S 0.0.0.0:5000
