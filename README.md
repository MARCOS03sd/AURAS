# TELEGRAM BOT CC CHECKER - IRUMA

<div align="center">

![Header](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=0,1,2,3&height=300&section=header&text=IRUMA%20BOT&fontSize=70&animation=fadeIn&fontAlignY=38&desc=Telegram%20CC%20Checker%20Bot&descAlignY=51&descAlign=62&fontColor=000000&descFontColor=000000)

[![PHP](https://img.shields.io/badge/PHP-8.2+-FF0000?style=for-the-badge&logo=php&logoColor=white&labelColor=000000)](https://php.net)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-DC143C?style=for-the-badge&logo=postgresql&logoColor=white&labelColor=1a1a1a)](https://postgresql.org)
[![Polling](https://img.shields.io/badge/Modo-POLLING-00C853?style=for-the-badge&logo=telegram&logoColor=white&labelColor=000000)](https://core.telegram.org/bots/api)

</div>

---

# INSTALACION VPS UBUNTU - COPIAR Y PEGAR

## Herramientas Necesarias

| Herramienta | Para que sirve | Descarga |
|-------------|----------------|----------|
| **PuTTY** | Consola SSH (ejecutar comandos) | [putty.org](https://www.putty.org/) |
| **WinSCP** | Subir archivos (arrastrar y soltar) | [winscp.net](https://winscp.net/eng/download.php) |

---

## PASO 1: Conectar al VPS con PuTTY

```
Host Name: TU-IP-DEL-VPS
Port: 22
Connection type: SSH
```

Login:
```
login as: root
Password: (escribe tu contraseña)
```

---

## PASO 2: Actualizar Sistema

```bash
apt update && apt upgrade -y
```

---

## PASO 3: Instalar PHP 8.2

```bash
apt install -y software-properties-common
```

```bash
add-apt-repository ppa:ondrej/php -y
```

```bash
apt update
```

```bash
apt install -y php8.2 php8.2-cli php8.2-pgsql php8.2-curl php8.2-mbstring php8.2-xml php8.2-zip php8.2-gd php8.2-sockets php8.2-bcmath unzip screen
```

---

## PASO 4: Instalar PostgreSQL

```bash
apt install -y postgresql postgresql-contrib
```

```bash
systemctl start postgresql && systemctl enable postgresql
```

---

## PASO 5: Crear Base de Datos

```bash
sudo -u postgres psql -c "CREATE USER bot_user WITH PASSWORD 'IrumaBot2024Pass';"
```

```bash
sudo -u postgres psql -c "CREATE DATABASE telegram_bot OWNER bot_user;"
```

```bash
sudo -u postgres psql -c "GRANT ALL PRIVILEGES ON DATABASE telegram_bot TO bot_user;"
```

---

## PASO 6: Instalar Composer

```bash
curl -sS https://getcomposer.org/installer | php && mv composer.phar /usr/local/bin/composer
```

---

## PASO 7: Crear Carpeta del Bot

```bash
mkdir -p /var/www/telegram-bot/logs /var/www/telegram-bot/data
```

---

## PASO 8: Subir Archivos con WinSCP

1. Abre **WinSCP**
2. Protocolo: **SFTP**
3. Servidor: **TU-IP-DEL-VPS**
4. Puerto: **22**
5. Usuario: **root**
6. Clic **Conectar**
7. Navega a: `/var/www/telegram-bot`
8. Arrastra TODOS los archivos del proyecto ahi

---

## PASO 9: Crear Archivo .env

```bash
cat > /var/www/telegram-bot/.env << 'EOF'
DATABASE_URL=postgresql://bot_user:IrumaBot2024Pass@localhost:5432/telegram_bot
PGHOST=localhost
PGPORT=5432
PGUSER=bot_user
PGPASSWORD=IrumaBot2024Pass
PGDATABASE=telegram_bot
TELEGRAM_BOT_TOKEN=8392121956:AAFFsk9XBKWnNHduR2kv9uJtzxfK1XTqNik
TELEGRAM_OWNER_ID=5466915332
EOF
```

---

## PASO 10: Crear Bot Polling

```bash
cat > /var/www/telegram-bot/polling.php << 'POLLINGPHP'
<?php
error_reporting(E_ALL);
set_time_limit(0);
ini_set('memory_limit', '512M');

$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            putenv(trim($key) . '=' . trim($value));
            $_ENV[trim($key)] = trim($value);
        }
    }
}

$token = getenv('TELEGRAM_BOT_TOKEN');
$ownerId = getenv('TELEGRAM_OWNER_ID');
$offset = 0;

echo "========================================\n";
echo "   IRUMA BOT - POLLING MODE\n";
echo "========================================\n";
echo "Token: " . substr($token, 0, 15) . "...\n";
echo "Owner ID: $ownerId\n";
echo "Tiempo: " . date('Y-m-d H:i:s') . "\n";
echo "========================================\n\n";

$ch = curl_init("https://api.telegram.org/bot{$token}/deleteWebhook");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_exec($ch);
curl_close($ch);
echo "[INIT] Webhook eliminado, usando polling\n\n";

function getUpdates($token, $offset) {
    $ch = curl_init("https://api.telegram.org/bot{$token}/getUpdates?offset={$offset}&timeout=30");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT => 35
    ]);
    $result = curl_exec($ch);
    curl_close($ch);
    return json_decode($result, true);
}

echo "[POLLING] Iniciando...\n\n";

while (true) {
    try {
        $updates = getUpdates($token, $offset);
        
        if ($updates && isset($updates['ok']) && $updates['ok'] && !empty($updates['result'])) {
            foreach ($updates['result'] as $update) {
                $offset = $update['update_id'] + 1;
                
                $text = $update['message']['text'] ?? $update['callback_query']['data'] ?? '';
                $userId = $update['message']['from']['id'] ?? $update['callback_query']['from']['id'] ?? 0;
                $username = $update['message']['from']['username'] ?? $update['callback_query']['from']['username'] ?? 'N/A';
                
                echo "[" . date('H:i:s') . "] @$username ($userId): $text\n";
                
                $_SERVER['REQUEST_METHOD'] = 'POST';
                $GLOBALS['telegram_update'] = $update;
                $GLOBALS['polling_mode'] = true;
                
                $tempFile = tempnam(sys_get_temp_dir(), 'tg_input_');
                file_put_contents($tempFile, json_encode($update));
                file_put_contents('php://input', json_encode($update));
                
                $indexFile = __DIR__ . '/index.php';
                if (file_exists($indexFile)) {
                    ob_start();
                    try {
                        include $indexFile;
                    } catch (Exception $e) {
                        echo "[ERROR] " . $e->getMessage() . "\n";
                    }
                    ob_end_clean();
                }
                
                @unlink($tempFile);
            }
        }
    } catch (Exception $e) {
        echo "[ERROR] " . $e->getMessage() . "\n";
        sleep(5);
    }
    
    usleep(100000);
}
POLLINGPHP
```

---

## PASO 11: Crear Servicio Systemd

```bash
cat > /etc/systemd/system/telegram-bot.service << 'EOF'
[Unit]
Description=IRUMA Telegram Bot - Polling Mode
After=network.target postgresql.service

[Service]
Type=simple
User=root
WorkingDirectory=/var/www/telegram-bot
EnvironmentFile=/var/www/telegram-bot/.env
ExecStart=/usr/bin/php /var/www/telegram-bot/polling.php
Restart=always
RestartSec=5
StandardOutput=append:/var/www/telegram-bot/logs/bot.log
StandardError=append:/var/www/telegram-bot/logs/bot_error.log

[Install]
WantedBy=multi-user.target
EOF
```

---

## PASO 12: Permisos

```bash
chown -R root:root /var/www/telegram-bot && chmod -R 755 /var/www/telegram-bot
```

---

## PASO 13: Abrir Puertos

```bash
ufw allow 22/tcp && ufw allow 80/tcp && ufw allow 443/tcp && ufw --force enable
```

---

## PASO 14: Activar y Ejecutar

```bash
systemctl daemon-reload
```

```bash
systemctl enable telegram-bot
```

```bash
systemctl start telegram-bot
```

---

## PASO 15: Verificar

```bash
systemctl status telegram-bot
```

Si dice **"active (running)"** el bot ya esta funcionando!

---

# COMANDOS DE CONTROL VPS

## Iniciar Bot

```bash
systemctl start telegram-bot
```

## Detener Bot

```bash
systemctl stop telegram-bot
```

## Reiniciar Bot

```bash
systemctl restart telegram-bot
```

## Ver Estado

```bash
systemctl status telegram-bot
```

## Ver Logs en Tiempo Real

```bash
tail -f /var/www/telegram-bot/logs/bot.log
```

---

# CAMBIAR TOKEN

## Metodo Rapido

```bash
sed -i 's/TELEGRAM_BOT_TOKEN=.*/TELEGRAM_BOT_TOKEN=NUEVO-TOKEN-AQUI/' /var/www/telegram-bot/.env && systemctl restart telegram-bot
```

## Metodo Manual

```bash
nano /var/www/telegram-bot/.env
```

Edita `TELEGRAM_BOT_TOKEN=`, guarda con `Ctrl+O`, `Enter`, `Ctrl+X`

```bash
systemctl restart telegram-bot
```

---

# COMANDOS DEL BOT EN TELEGRAM

## Comandos Basicos

| Comando | Descripcion | Acceso |
|---------|-------------|--------|
| `/start` | Menu de inicio | Todos |
| `/cmds` | Ver todos los comandos y gateways | Todos |
| `/myid` o `/me` | Ver tu perfil y rango | Todos |
| `/info @user` | Ver info de otro usuario | Todos |

## Herramientas

| Comando | Descripcion | Acceso |
|---------|-------------|--------|
| `/bin 424242` | Consultar informacion del BIN | Premium/Free |
| `/gen 424242` | Generar tarjetas desde BIN | Premium/Free |
| `/gen 424242xxxxxx\|MM\|YY\|CVV` | Generar con formato | Premium/Free |

## Gateways Auth (Validacion)

| Comando | Gateway | Pasarela | Acceso |
|---------|---------|----------|--------|
| `/mbt` | Morbiut | Stripe Auth | Free |
| `/at` | Auth | Stripe Auth | Free |
| `/nks` | Auth 2 | Stripe Auth | Free |
| `/chk` | Recurly | Recurly | Free |
| `/au` | Nova | Add Payment | Premium |
| `/ko` | Kroon | Stripe Auth | Premium |
| `/mt` | Michilopotzli | Moneri | Premium |
| `/ali` | AliNova | Adyen Auth | Premium |
| `/tlv` | Trvil | Auth | Premium |

## Gateways Charged (Con Cargo)

| Comando | Gateway | Pasarela | Acceso |
|---------|---------|----------|--------|
| `/zs` | Lazarus | Stripe | Free |
| `/br` | Braintre | Braintree | Free |
| `/pp` | Paypal | Paypal | Free |
| `/shp` | Shopify | Shopify Auth | Free |
| `/dr` | Dreyfus | Paypal | Premium |
| `/ms` | Mons | Adyen | Premium |
| `/ct` | Citlalli | Shopify+B3 | Premium |
| `/sf` | ShBraintre | Shopify+B3 | Premium |
| `/iz` | Isola | Payflow | Premium |
| `/gb` | Goblin | Unknown | Premium |
| `/ps` | Poseidon | Spreedly | Premium |
| `/ys` | Yiris | BluePay | Premium |
| `/rt` | Rita | Bolt | Premium |
| `/ax` | Alexa | Zuora | Premium |
| `/ly` | Lytos | Square Avs | Premium |
| `/sm` | Samael | Shopify | Premium |
| `/wf` | Wolf | Square Avs | Premium |
| `/ne` | Never | Payflow+AVS | Premium |
| `/ew` | Undeer | Payflow PRO | Premium |
| `/st` | Stranger | Payflow | Premium |
| `/nl` | Noelle | Charged AVS | Premium |
| `/dm` | Deimos | Shopify | Premium |
| `/es` | Estrella | Square | Premium |
| `/pw` | Payflow | Payflow | Premium |
| `/rl` | Reality | Braintree | Premium |
| `/inu` | Inumaki | Braintree Auth | Premium |
| `/adr` | Adriana | Braintree | Premium |
| `/sd` | Soldier | Square Avs | Premium |
| `/za` | Zara | Adyen | Premium |
| `/mp` | Mercado Pago | Mercado Pago | Premium |
| `/rx` | Roxy | Shopify+Braintree | Premium |

## VBV / 3D Secure

| Comando | Gateway | Pasarela | Acceso |
|---------|---------|----------|--------|
| `/vbv` | VBV | 3D Braintree | Free |

## Mass Check (Validacion Masiva)

| Comando | Gateway | Acceso |
|---------|---------|--------|
| `/mass1` | Mass Shopify 1 | Creditos |
| `/mass2` | Mass Shopify 2 | Creditos |
| `/mass3` | Mass Payeezy | Creditos |

## Comandos de Admin

| Comando | Descripcion | Acceso |
|---------|-------------|--------|
| `/ban ID` | Banear usuario | Admin |
| `/unban ID` | Desbanear usuario | Admin |
| `/addadmin ID` | Agregar admin | Owner |
| `/unadmin ID` | Quitar admin | Owner |

## Comandos de Owner

| Comando | Descripcion | Acceso |
|---------|-------------|--------|
| `/gn 30d` | Generar key premium (30 dias) | Owner |
| `/neo 7d` | Generar key admin (7 dias) | Admin |

## Sistema de Keys

| Comando | Descripcion |
|---------|-------------|
| `/claim KEY` | Canjear key premium |

**Formatos de tiempo para keys:**
- `30d` = 30 dias
- `24h` = 24 horas
- `60m` = 60 minutos

---

# FORMATO DE TARJETAS

```
/chk 4111111111111111|12|25|123
```

O con separadores:
```
/chk 4111111111111111/12/25/123
```

**Formato:** `CC|MES|AÑO|CVV`

---

# ESTRUCTURA DEL PROYECTO

```
/var/www/telegram-bot/
├── index.php               # Procesador principal
├── polling.php             # Bot polling (VPS)
├── config.php              # Configuracion
├── .env                    # Variables (TOKEN, DB)
├── Telegram.php            # Clase Telegram API
├── CurlX.php               # Cliente HTTP
├── Gen_Card.php            # Generador de CCs
├── data/                   # Archivos JSON
│   ├── users.json
│   ├── premium.json
│   └── admins.json
├── Gateway/                # Gateways
│   ├── CCN/               # Premium gates
│   ├── CCN CHARGED/       # Gates con cargo
│   ├── Free/              # Gates gratuitos
│   ├── Funtcion/          # Funciones (start, premium, key)
│   └── mass/              # Mass check
├── Tool/                   # Herramientas
│   ├── gen.php            # Generador
│   ├── antiscript.php     # Anti-script
│   └── auto_register.php  # Auto registro
├── logs/                   # Logs
└── vendor/                 # Composer
```

---

# SOLUCION DE PROBLEMAS

## Bot no responde

```bash
systemctl status telegram-bot
```

```bash
tail -50 /var/www/telegram-bot/logs/bot.log
```

```bash
systemctl restart telegram-bot
```

## Error de PostgreSQL

```bash
systemctl status postgresql
```

```bash
systemctl restart postgresql
```

## Verificar PHP

```bash
php -v
```

## Ver configuracion

```bash
cat /var/www/telegram-bot/.env
```

---

# CONFIGURACION ACTUAL

```
TOKEN: 8392121956:AAFFsk9XBKWnNHduR2kv9uJtzxfK1XTqNik
OWNER: 5466915332
DATABASE: telegram_bot
DB USER: bot_user
DB PASS: IrumaBot2024Pass
```

---

<div align="center">

![Footer](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=0,1,2,3&height=100&section=footer)

**IRUMA BOT** - Diciembre 2025

</div>
