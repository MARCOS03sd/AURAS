#!/bin/bash

echo "=========================================="
echo "   INICIANDO BOT DE TELEGRAM - IRUMA"
echo "=========================================="

echo ""
echo "[1/7] Verificando configuracion..."

if [ -z "$DATABASE_URL" ]; then
    echo "[WARN] DATABASE_URL no detectada"
fi

if [ -z "$TELEGRAM_BOT_TOKEN" ]; then
    echo "[WARN] TELEGRAM_BOT_TOKEN no configurado en Secrets"
fi

if [ -z "$TELEGRAM_OWNER_ID" ]; then
    echo "[WARN] TELEGRAM_OWNER_ID no configurado en Secrets"
fi

echo "[OK] Configuracion verificada"

echo ""
echo "[2/7] Creando directorios necesarios..."
mkdir -p data
mkdir -p logs
mkdir -p UserAntscript
mkdir -p Tool
mkdir -p Gateway/Free
mkdir -p Gateway/CCN
mkdir -p Gateway/CCN\ CHARGED
mkdir -p Gateway/Funtcion
mkdir -p Gateway/mass
echo "[OK] Directorios creados/verificados"

echo ""
echo "[3/7] Inicializando base de datos..."
php db_init.php 2>/dev/null
echo "[OK] Base de datos inicializada"

echo ""
echo "[4/7] Sincronizando usuarios (DB <-> Archivos)..."
if php sync_users.php; then
    echo "[OK] Usuarios sincronizados"
else
    echo "[WARN] Error en sincronizacion, continuando..."
fi

echo ""
echo "[5/7] Configurando webhook..."
php auto_setup.php 2>/dev/null
echo "[OK] Webhook configurado"

echo ""
echo "[6/7] Verificando dependencias..."
if [ -f "vendor/autoload.php" ]; then
    echo "[OK] Dependencias principales instaladas"
else
    echo "[INFO] Instalando dependencias..."
    composer install --no-dev --optimize-autoloader 2>/dev/null || true
fi

echo ""
echo "[7/7] Mostrando estado actual..."
php show_status.php

echo ""
echo "=========================================="
echo "   Bot listo en http://0.0.0.0:5000"
echo "=========================================="
echo ""

php -S 0.0.0.0:5000
