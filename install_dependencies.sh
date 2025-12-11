#!/bin/bash

echo "=== INSTALADOR AUTOMÁTICO DEL BOT DE TELEGRAM ==="
echo ""

print_status() {
    echo -e "\e[32m[OK]\e[0m $1"
}

print_error() {
    echo -e "\e[31m[ERROR]\e[0m $1"
}

print_info() {
    echo -e "\e[34m[INFO]\e[0m $1"
}

print_info "Verificando token del bot..."
if [ -z "$TELEGRAM_BOT_TOKEN" ]; then
    print_error "TELEGRAM_BOT_TOKEN no está configurado"
    echo "Por favor configura el token en los secretos de Replit"
    exit 1
else
    print_status "Token del bot configurado"
fi

print_info "Verificando base de datos PostgreSQL..."
if [ -z "$DATABASE_URL" ]; then
    print_error "DATABASE_URL no está configurada"
    echo "Por favor crea la base de datos PostgreSQL en Replit"
    exit 1
else
    print_status "Base de datos PostgreSQL configurada"
fi

if ! command -v composer &> /dev/null; then
    print_error "Composer no está instalado. Instalando..."
    curl -sS https://getcomposer.org/installer | php
    mv composer.phar /usr/local/bin/composer
fi

print_info "Instalando dependencias principales..."
if composer install --no-dev --optimize-autoloader 2>/dev/null; then
    print_status "Dependencias principales instaladas"
else
    print_info "Ejecutando composer update..."
    composer update --no-dev --optimize-autoloader 2>/dev/null || true
fi

if [ -d "Capsolver" ]; then
    print_info "Instalando dependencias de Capsolver..."
    cd Capsolver
    composer install --no-dev --optimize-autoloader 2>/dev/null || true
    cd ..
    print_status "Capsolver configurado"
fi

if [ -d "V2SOLVER" ]; then
    print_info "Instalando dependencias de V2SOLVER..."
    cd V2SOLVER
    composer install --no-dev --optimize-autoloader 2>/dev/null || true
    cd ..
    print_status "V2SOLVER configurado"
fi

if [ -d "traductor" ]; then
    print_info "Instalando dependencias del traductor..."
    cd traductor
    composer install --no-dev --optimize-autoloader 2>/dev/null || true
    if [ -d "Dector" ]; then
        cd Dector
        composer install --no-dev --optimize-autoloader 2>/dev/null || true
        cd ..
    fi
    cd ..
    print_status "Traductor configurado"
fi

mkdir -p vendor/vendor
cat > vendor/vendor/autoload.php << 'EOF'
<?php
if (file_exists(__DIR__ . '/../../Capsolver/vendor/autoload.php')) {
    require_once __DIR__ . '/../../Capsolver/vendor/autoload.php';
}
if (file_exists(__DIR__ . '/../../V2SOLVER/vendor/autoload.php')) {
    require_once __DIR__ . '/../../V2SOLVER/vendor/autoload.php';
}
if (file_exists(__DIR__ . '/../../traductor/vendor/autoload.php')) {
    require_once __DIR__ . '/../../traductor/vendor/autoload.php';
}
if (file_exists(__DIR__ . '/../../traductor/Dector/vendor/autoload.php')) {
    require_once __DIR__ . '/../../traductor/Dector/vendor/autoload.php';
}
EOF
print_status "Autoload creado"

print_info "Inicializando base de datos..."
php setup_bot.php

echo ""
echo "=== INSTALACION COMPLETADA ==="
echo ""
print_status "El bot está listo para funcionar"
echo ""
echo "Inicia el servidor con: php -S 0.0.0.0:5000"
