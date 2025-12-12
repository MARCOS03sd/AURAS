#!/bin/bash
# ============================================
#   CONFIGURAR CLAVE SSH PARA VPS
# ============================================

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m'

SSH_DIR="$HOME/.ssh"
KEY_FILE="$SSH_DIR/vps_key"

echo ""
echo -e "${CYAN}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${CYAN}║     CONFIGURACION DE CLAVE SSH PARA VPS                    ║${NC}"
echo -e "${CYAN}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""

mkdir -p "$SSH_DIR"
chmod 700 "$SSH_DIR"

if [ -f "$KEY_FILE" ]; then
    echo -e "${GREEN}[OK]${NC} Ya existe una clave SSH configurada"
    echo ""
    echo "Opciones:"
    echo "  1. Usar la clave existente"
    echo "  2. Reemplazar con una nueva"
    echo ""
    read -p "Selecciona (1/2): " OPCION
    
    if [ "$OPCION" != "2" ]; then
        echo ""
        echo -e "${GREEN}Usando clave existente.${NC}"
        exit 0
    fi
fi

echo ""
echo "Tienes dos opciones:"
echo ""
echo "  1. PEGAR TU CLAVE PRIVADA (si ya tienes una)"
echo "  2. GENERAR UNA NUEVA CLAVE (y copiarla a VPS)"
echo ""
read -p "Selecciona (1/2): " METODO

if [ "$METODO" == "1" ]; then
    echo ""
    echo -e "${YELLOW}Pega tu clave privada SSH completa${NC}"
    echo "(Empieza con '-----BEGIN' y termina con 'PRIVATE KEY-----')"
    echo "Cuando termines, presiona Enter, luego Ctrl+D"
    echo ""
    
    cat > "$KEY_FILE"
    chmod 600 "$KEY_FILE"
    
    echo ""
    echo -e "${GREEN}[OK]${NC} Clave guardada en $KEY_FILE"
    
else
    echo ""
    echo "Generando nueva clave SSH..."
    ssh-keygen -t ed25519 -f "$KEY_FILE" -N "" -q
    chmod 600 "$KEY_FILE"
    
    echo ""
    echo -e "${GREEN}[OK]${NC} Clave generada"
    echo ""
    echo -e "${YELLOW}IMPORTANTE: Copia esta clave publica a tu VPS:${NC}"
    echo ""
    cat "${KEY_FILE}.pub"
    echo ""
    echo "Ejecuta esto en tu VPS:"
    echo "  echo '$(cat ${KEY_FILE}.pub)' >> ~/.ssh/authorized_keys"
    echo ""
fi

source deploy.config 2>/dev/null

cat > "$SSH_DIR/config" << EOF
Host vps
    HostName $VPS_IP
    User ${VPS_USUARIO:-root}
    Port ${VPS_PUERTO:-22}
    IdentityFile $KEY_FILE
    StrictHostKeyChecking no
EOF

chmod 600 "$SSH_DIR/config"

echo ""
echo -e "${GREEN}Configuracion SSH completada.${NC}"
echo ""
echo "Ahora puedes usar estos comandos sin contraseña:"
echo "  bash DEPLOY_VPS.sh"
echo "  bash sync_to_vps.sh"
echo ""
