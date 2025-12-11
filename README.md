# 🤖 Telegram Bot CC Checker

<div align="center">

![Header](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=0,1,2,3&height=300&section=header&text=CC%20Checker%20Bot&fontSize=70&animation=fadeIn&fontAlignY=38&desc=Educational%20Credit%20Card%20Validation%20Bot&descAlignY=51&descAlign=62&fontColor=000000&descFontColor=000000)

<img src="https://readme-typing-svg.herokuapp.com?font=Fira+Code&size=30&pause=1000&color=FF0000&center=true&vCenter=true&width=600&lines=🔥+SISTEMA+DE+VALIDACIÓN+AVANZADO+🔥;💎+MÚLTIPLES+GATEWAYS+PREMIUM+💎;⚡+PROCESAMIENTO+ULTRA+RÁPIDO+⚡;🛡️+MÁXIMA+SEGURIDAD+GARANTIZADA+🛡️" alt="Typing SVG" />

[![GitHub stars](https://img.shields.io/github/stars/mat1520/telegram-bot-cc-checker-.svg?style=for-the-badge&logo=github&logoColor=white&color=DC143C&labelColor=000000)](https://github.com/mat1520/telegram-bot-cc-checker-/stargazers)
[![GitHub forks](https://img.shields.io/github/forks/mat1520/telegram-bot-cc-checker-.svg?style=for-the-badge&logo=github&logoColor=white&color=FF0000&labelColor=1a1a1a)](https://github.com/mat1520/telegram-bot-cc-checker-/network)
[![GitHub issues](https://img.shields.io/github/issues/mat1520/telegram-bot-cc-checker-.svg?style=for-the-badge&logo=github&logoColor=white&color=B22222&labelColor=000000)](https://github.com/mat1520/telegram-bot-cc-checker-/issues)
[![License](https://img.shields.io/github/license/mat1520/telegram-bot-cc-checker-.svg?style=for-the-badge&logo=mit&logoColor=white&color=8B0000&labelColor=1a1a1a)](LICENSE)

[![PHP](https://img.shields.io/badge/PHP-7.4+-FF0000?style=for-the-badge&logo=php&logoColor=white&labelColor=000000)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-DC143C?style=for-the-badge&logo=mysql&logoColor=white&labelColor=1a1a1a)](https://mysql.com)
[![Telegram](https://img.shields.io/badge/Telegram-Bot-B22222?style=for-the-badge&logo=telegram&logoColor=white&labelColor=000000)](https://telegram.org)

<h2>🌟 ¡DALE UNA ESTRELLA SI TE GUSTA EL PROYECTO! 🌟</h2>

![Stars](https://img.shields.io/github/stars/mat1520/telegram-bot-cc-checker-?style=social)
![Watchers](https://img.shields.io/github/watchers/mat1520/telegram-bot-cc-checker-?style=social)
![Forks](https://img.shields.io/github/forks/mat1520/telegram-bot-cc-checker-?style=social)

</div>

## 🎯 Descripción

Bot de Telegram diseñado con **fines educativos** para validar mediante gateways números de tarjetas generadas mediante el algoritmo Luhn. Este proyecto demuestra la implementación de sistemas de validación y procesamiento de pagos en un entorno controlado.

## ✨ Características

<div align="center">
<img src="https://readme-typing-svg.herokuapp.com?font=Fira+Code&size=28&pause=1000&color=DC143C&center=true&vCenter=true&width=600&lines=🎯+CARACTERÍSTICAS+PREMIUM+🎯;💡+TECNOLOGÍA+DE+VANGUARDIA+💡" alt="Typing SVG" />
</div>

<table>
<tr>
<td align="center">
<img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/php/php-original.svg" width="50" height="50"/>

### 🔥 **Funcionalidades Principales**
- 💳 **Validación Multi-Gateway** - Soporte para múltiples procesadores de pago
- 🧩 **Resolución de CAPTCHA** - Integración con Capsolver
- 🔐 **Encriptación Adyen** - Sistema de encriptación seguro
- ⚡ **Procesamiento Multi-hilo** - Validaciones masivas eficientes
- 📊 **Panel de Administración** - Control total del sistema
- 📝 **Sistema de Logs** - Monitoreo completo de actividades

</td>
<td align="center">
<img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/mysql/mysql-original.svg" width="50" height="50"/>

### 🛠️ **Tecnologías**
- 🐘 **PHP 7.4+** - Backend robusto
- 🗄️ **MySQL/MariaDB** - Base de datos confiable
- 🤖 **Telegram Bot API** - Interfaz de usuario
- 🌐 **cURL & HTTP Clients** - Comunicación con APIs
- 🔧 **Composer** - Gestión de dependencias
- 📦 **Multi-threading** - Procesamiento paralelo

</td>
</tr>
</table>

<div align="center">
<img src="https://raw.githubusercontent.com/andreasbm/readme/master/assets/lines/fire.png" width="100%"/>
</div>

## 📁 Estructura del Proyecto

```bash
📦 telegram-bot-cc-checker
├── 🗃️ database/              # Configuración de base de datos
│   ├── 📄 database_structure.sql    # Estructura de BD
│   └── ⚙️ config_example.php        # Configuración de ejemplo
├── 🏠 admin/                 # Panel de administración
├── 💳 adyen/                 # Integración con Adyen
├── 🔓 Capsolver/             # Servicios de resolución de CAPTCHA
├── 🌐 Gateway/               # Gateways de validación
│   ├── 💰 CCN/              # Gateways premium con cargo
│   ├── 💳 CCN CHARGED/      # Gateways con cargo confirmado
│   ├── 🆓 Free/             # Gateways gratuitos
│   ├── ⚙️ Funtcion/         # Funciones de gateway
│   └── 📊 mass/             # Procesamiento masivo
├── 🛠️ Tool/                  # Herramientas auxiliares
├── ⚡ MultiHilos/            # Procesamiento multi-hilo
├── 🔐 Encryptions/           # Sistema de encriptación
├── 📋 logs/                  # Archivos de registro
├── 🌍 traductor/             # Sistema de traducción
└── 📄 index.php              # Archivo principal
```

## 🚀 Instalación Rápida

### 📋 Prerrequisitos

```bash
✅ PHP 7.4 o superior
✅ MySQL/MariaDB 5.7+
✅ Composer
✅ Extensiones PHP: curl, mysqli, json, mbstring
✅ Bot de Telegram (Token de @BotFather)
```

### 🔧 Pasos de Instalación

1. **📥 Clonar el repositorio**
```bash
git clone https://github.com/mat1520/telegram-bot-cc-checker-.git
cd telegram-bot-cc-checker-
```

2. **📦 Instalar dependencias**
```bash
composer install
```

3. **🗄️ Configurar la base de datos**
```bash
# Importar la estructura de BD
mysql -u tu_usuario -p tu_base_datos < database/database_structure.sql
```

4. **⚙️ Configurar el entorno**
```bash
# Copiar el archivo de configuración
cp database/config_example.php config.php
# Editar config.php con tus datos
```

5. **🔑 Configurar las credenciales**
```php
// En config.php
define('DB_HOST', 'tu_host');
define('DB_USERNAME', 'tu_usuario');
define('DB_PASSWORD', 'tu_contraseña');
define('DB_NAME', 'tu_base_datos');
$botToken = "TU_BOT_TOKEN";
$Mi_Id = "TU_TELEGRAM_ID";
```

6. **🚀 Iniciar el bot**
```bash
php index.php
```

---

## 🌐 Migración desde Replit a VPS Hostinger

<div align="center">

<img src="https://readme-typing-svg.herokuapp.com?font=Fira+Code&size=28&pause=1000&color=FF0000&center=true&vCenter=true&width=700&lines=🚀+GUÍA+DE+MIGRACIÓN+A+VPS+🚀;📦+DESDE+REPLIT+A+HOSTINGER+📦" alt="Typing SVG" />

</div>

### 📋 Prerrequisitos en tu VPS Hostinger

Asegúrate de tener instalado en tu VPS:

```bash
✅ PHP 7.4+ con extensiones: curl, mysqli, json, mbstring, zip
✅ MySQL/MariaDB 5.7+
✅ Composer
✅ Acceso SSH habilitado
✅ Dominio o IP pública configurada
```

### 📥 Método 1: Descarga desde Replit (Recomendado)

#### Paso 1: Descargar archivos desde Replit

1. En tu proyecto de Replit, ve a **Files** (panel izquierdo)
2. Haz clic en los **3 puntos (...)** en la parte superior del panel de archivos
3. Selecciona **"Download as zip"**
4. Se descargará un archivo `.zip` con todo el proyecto

#### Paso 2: Subir archivos a VPS Hostinger

```bash
# Conectar a tu VPS por SSH
ssh usuario@tu-ip-hostinger

# Crear directorio para el bot
mkdir -p /var/www/telegram-bot
cd /var/www/telegram-bot

# Subir el archivo zip (desde tu PC local)
scp proyecto.zip usuario@tu-ip-hostinger:/var/www/telegram-bot/

# Descomprimir en el servidor
unzip proyecto.zip

# Instalar dependencias
composer install
```

### 📤 Método 2: Transferencia Directa por SCP/SFTP

#### Usando SFTP (FileZilla/WinSCP)

1. **Conectar a Hostinger:**
   - Host: `tu-ip-hostinger` o `tu-dominio.com`
   - Puerto: `22`
   - Usuario: tu usuario SSH
   - Contraseña: tu contraseña SSH

2. **Navegar a la carpeta destino:**
   ```
   /var/www/telegram-bot/
   ```

3. **Subir todos los archivos** desde tu descarga de Replit

### 🔧 Configuración en VPS Hostinger

#### 1. Configurar Base de Datos MySQL

```bash
# Acceder a MySQL
mysql -u root -p

# Crear base de datos y usuario
CREATE DATABASE telegram_bot;
CREATE USER 'bot_user'@'localhost' IDENTIFIED BY 'tu_contraseña_segura';
GRANT ALL PRIVILEGES ON telegram_bot.* TO 'bot_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Importar estructura de BD
mysql -u bot_user -p telegram_bot < database/database_structure.sql
```

#### 2. Configurar archivo config.php

```php
<?php
// Configuración de Base de Datos para VPS Hostinger
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'bot_user');
define('DB_PASSWORD', 'tu_contraseña_segura');
define('DB_NAME', 'telegram_bot');

// Token del Bot de Telegram
$botToken = "TU_BOT_TOKEN_DE_BOTFATHER";

// Tu ID de Telegram (Admin)
$Mi_Id = "TU_TELEGRAM_ID";

// Configuración adicional para VPS
define('BASE_URL', 'https://tu-dominio.com/');
define('LOG_PATH', '/var/www/telegram-bot/logs/');
?>
```

#### 3. Configurar Permisos

```bash
# Establecer propietario correcto
sudo chown -R www-data:www-data /var/www/telegram-bot

# Permisos de archivos
sudo find /var/www/telegram-bot -type f -exec chmod 644 {} \;

# Permisos de directorios
sudo find /var/www/telegram-bot -type d -exec chmod 755 {} \;

# Permisos especiales para logs
sudo chmod -R 775 /var/www/telegram-bot/logs
```

#### 4. Configurar Webhook (Recomendado para VPS)

```bash
# Configurar webhook de Telegram
curl -F "url=https://tu-dominio.com/index.php" \
     https://api.telegram.org/botTU_BOT_TOKEN/setWebhook
```

#### 5. Ejecutar Bot en Segundo Plano

**Opción A: Usando Screen**
```bash
# Instalar screen
sudo apt install screen

# Crear sesión para el bot
screen -S telegram_bot

# Ejecutar el bot
php /var/www/telegram-bot/index.php

# Salir de screen sin cerrar (Ctrl+A, luego D)
```

**Opción B: Usando Systemd (Recomendado)**
```bash
# Crear archivo de servicio
sudo nano /etc/systemd/system/telegram-bot.service
```

Contenido del archivo:
```ini
[Unit]
Description=Telegram Bot CC Checker
After=network.target mysql.service

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/telegram-bot
ExecStart=/usr/bin/php /var/www/telegram-bot/index.php
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
```

```bash
# Habilitar y arrancar el servicio
sudo systemctl daemon-reload
sudo systemctl enable telegram-bot
sudo systemctl start telegram-bot

# Verificar estado
sudo systemctl status telegram-bot
```

### 🔐 Configuración de Seguridad VPS

```bash
# Configurar firewall
sudo ufw allow 22/tcp    # SSH
sudo ufw allow 80/tcp    # HTTP
sudo ufw allow 443/tcp   # HTTPS
sudo ufw enable

# Instalar SSL con Let's Encrypt
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d tu-dominio.com
```

### ✅ Verificación Final

```bash
# Verificar que el bot está corriendo
sudo systemctl status telegram-bot

# Ver logs en tiempo real
tail -f /var/www/telegram-bot/logs/*.log

# Probar conexión a la BD
mysql -u bot_user -p -e "USE telegram_bot; SHOW TABLES;"
```

### 🆘 Solución de Problemas Comunes

| Problema | Solución |
|----------|----------|
| **Error de permisos** | `sudo chown -R www-data:www-data /var/www/telegram-bot` |
| **Extensión PHP faltante** | `sudo apt install php-curl php-mysqli php-json php-mbstring` |
| **Bot no responde** | Verificar token y webhook con `curl https://api.telegram.org/botTOKEN/getWebhookInfo` |
| **Error de BD** | Verificar credenciales en `config.php` y que MySQL esté corriendo |

<div align="center">
<img src="https://raw.githubusercontent.com/andreasbm/readme/master/assets/lines/fire.png" width="100%"/>
</div>

---

## 📱 Uso del Bot

### 🎮 Comandos Principales

| Comando | Descripción | Ejemplo |
|---------|-------------|---------|
| `!chk` | Validación básica | `!chk 4111111111111111\|12\|25\|123` |
| `!mass` | Procesamiento masivo | `!mass lista_de_tarjetas.txt` |
| `!bin` | Información del BIN | `!bin 411111` |
| `!gen` | Generar tarjetas | `!gen 411111xxxxxxxxxx` |

### 👨‍💼 Comandos de Administración

| Comando | Descripción | Acceso |
|---------|-------------|--------|
| `.ban` | Banear usuario | 🔴 Admin |
| `.gn` | Generar keys premium | 🔴 Owner |
| `.stats` | Estadísticas del sistema | 🟡 Admin |

## 🛡️ Seguridad y Configuración

<details>
<summary>🔒 <strong>Configuración de Seguridad</strong></summary>

### 🔐 Variables de Entorno Críticas

Asegúrate de configurar correctamente:

- ✅ **Token del Bot**: Obtenido de @BotFather
- ✅ **Credenciales de BD**: Usuario, contraseña y host
- ✅ **IDs de Administrador**: Control de acceso
- ✅ **APIs Externas**: Keys de servicios de terceros

### 🛡️ Medidas de Seguridad

- 🔒 Encriptación de datos sensibles
- 🚫 Validación de entrada de usuarios
- 📝 Logging completo de actividades
- 🔐 Control de acceso por roles
- 🚨 Sistema de baneos automático

</details>

## 🤝 Contribuir

<div align="center">

[](https://github.com/mat1520/telegram-bot-cc-checker-/pulls)
[![Pull Requests](https://img.shields.io/badge/Pull%20Requests-Bienvenidos-FF0000?style=for-the-badge&logo=git&logoColor=white&labelColor=000000)](https://github.com/mat1520/telegram-bot-cc-checker-/pulls)
[![Issues](https://img.shields.io/badge/Reportar%20Issues-Ayúdanos%20a%20Mejorar-DC143C?style=for-the-badge&logo=github&logoColor=white&labelColor=1a1a1a)](https://github.com/mat1520/telegram-bot-cc-checker-/issues)

</div>

### 📝 Cómo Contribuir

1. 🍴 Fork el proyecto
2. 🌿 Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. 💻 Commitea tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. 📤 Push a la rama (`git push origin feature/AmazingFeature`)
5. 🔃 Abre un Pull Request

## 💝 Donaciones y Apoyo

<div align="center">

<img src="https://readme-typing-svg.herokuapp.com?font=Fira+Code&size=35&pause=1000&color=FF0000&center=true&vCenter=true&width=700&lines=💰+¡APOYA+EL+DESARROLLO!+💰;🎁+TU+DONACIÓN+HACE+LA+DIFERENCIA+🎁;🚀+AYÚDANOS+A+CRECER+🚀" alt="Typing SVG" />

### 🔥 **¡CADA DONACIÓN CUENTA!** 🔥

<table align="center">
<tr>
<td align="center">
<img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" width="60" height="60"/>
<br>
<strong>PayPal</strong>
<br>
<a href="https://paypal.com/paypalme/ArielMelo200?country.x=EC&locale.x=es_XC">
<img src="https://img.shields.io/badge/💸%20DONAR%20AHORA-FF0000?style=for-the-badge&logo=paypal&logoColor=white&labelColor=000000"/>
</a>
</td>
<td align="center">
<img src="https://cdn.ko-fi.com/cdn/kofi1.png?v=3" width="60" height="60"/>
<br>
<strong>Ko-fi</strong>
<br>
<a href="https://ko-fi.com/arielmelo">
<img src="https://img.shields.io/badge/☕%20COMPRAR%20CAFÉ-DC143C?style=for-the-badge&logo=ko-fi&logoColor=white&labelColor=1a1a1a"/>
</a>
</td>
</tr>
</table>

### 🌟 **OTRAS FORMAS DE APOYAR (¡GRATIS!)** 🌟

<p align="center">
<a href="https://github.com/mat1520/telegram-bot-cc-checker-/stargazers">
<img src="https://img.shields.io/badge/⭐%20DAR%20ESTRELLA-FF6B6B?style=for-the-badge&logo=github&logoColor=white&labelColor=000000"/>
</a>
<a href="https://github.com/mat1520/telegram-bot-cc-checker-/fork">
<img src="https://img.shields.io/badge/🍴%20HACER%20FORK-4ECDC4?style=for-the-badge&logo=github&logoColor=white&labelColor=000000"/>
</a>
<a href="https://github.com/mat1520/telegram-bot-cc-checker-/issues">
<img src="https://img.shields.io/badge/🐛%20REPORTAR%20BUG-FFE66D?style=for-the-badge&logo=github&logoColor=black&labelColor=000000"/>
</a>
</p>

<img src="https://raw.githubusercontent.com/andreasbm/readme/master/assets/lines/colored.png" width="100%"/>

<h3>💎 ¿POR QUÉ DONAR? �</h3>

<table>
<tr>
<td>✅ <strong>Desarrollo Continuo</strong></td>
<td>✅ <strong>Nuevas Funcionalidades</strong></td>
<td>✅ <strong>Soporte 24/7</strong></td>
</tr>
<tr>
<td>✅ <strong>Hosting y Servidores</strong></td>
<td>✅ <strong>Actualizaciones Regulares</strong></td>
<td>✅ <strong>Documentación Mejorada</strong></td>
</tr>
</table>

<img src="https://readme-typing-svg.herokuapp.com?font=Fira+Code&size=25&pause=1000&color=FFD700&center=true&vCenter=true&width=500&lines=¡GRACIAS+POR+TU+APOYO!+💖;¡JUNTOS+HACEMOS+LA+DIFERENCIA!+🚀" alt="Typing SVG" />

</div>

## 📞 Contacto y Comunidad

<div align="center">

<img src="https://readme-typing-svg.herokuapp.com?font=Fira+Code&size=32&pause=1000&color=FF0000&center=true&vCenter=true&width=700&lines=📱+¡ÚNETE+A+NUESTRA+COMUNIDAD!+📱;💬+CONTACTO+DIRECTO+CON+EL+DESARROLLADOR+💬;🤝+NETWORKING+Y+COLABORACIÓN+🤝" alt="Typing SVG" />

### 🌐 **Canales de Comunicación**

<table align="center">
<tr>
<td align="center">
<img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/github/github-original.svg" width="80" height="80"/>
<br>
<strong>GitHub</strong>
<br>
<a href="https://github.com/mat1520">
<img src="https://img.shields.io/badge/👨‍💻%20PERFIL%20GITHUB-DC143C?style=for-the-badge&logo=github&logoColor=white&labelColor=1a1a1a"/>
</a>
</td>
<td align="center">
<img src="https://upload.wikimedia.org/wikipedia/commons/8/82/Telegram_logo.svg" width="80" height="80"/>
<br>
<strong>Telegram</strong>
<br>
<a href="https://t.me/MAT3810">
<img src="https://img.shields.io/badge/💬%20CHAT%20DIRECTO-FF0000?style=for-the-badge&logo=telegram&logoColor=white&labelColor=000000"/>
</a>
</td>
</tr>
</table>

### 📧 **Información de Contacto**

<p align="center">
<img src="https://img.shields.io/badge/👨‍💻%20Desarrollador-mat1520-FF4444?style=for-the-badge&logo=github&logoColor=white&labelColor=000000"/>
<br>
<img src="https://img.shields.io/badge/💬%20Telegram-@MAT3810-0088CC?style=for-the-badge&logo=telegram&logoColor=white&labelColor=000000"/>
<br>
<img src="https://img.shields.io/badge/🌐%20Repositorio-telegram--bot--cc--checker-FF6B6B?style=for-the-badge&logo=github&logoColor=white&labelColor=000000"/>
</p>

<img src="https://raw.githubusercontent.com/andreasbm/readme/master/assets/lines/solar.png" width="100%"/>

<img src="https://readme-typing-svg.herokuapp.com?font=Fira+Code&size=24&pause=1000&color=FFD700&center=true&vCenter=true&width=600&lines=💡+¿TIENES+PREGUNTAS%3F+¡ESCRÍBENOS!+💡;🚀+¡ESTAMOS+AQUÍ+PARA+AYUDARTE!+🚀" alt="Typing SVG" />

</div>

## ⚖️ Licencia

<div align="center">

[![License: MIT](https://img.shields.io/badge/License-MIT-FF0000.svg?style=for-the-badge&logoColor=white&labelColor=000000)](https://opensource.org/licenses/MIT)

Este proyecto está licenciado bajo la **Licencia MIT** - mira el archivo [LICENSE](LICENSE) para más detalles.

</div>

## ⚠️ Disclaimer Legal

<div align="center">

### 🎓 **SOLO PARA FINES EDUCATIVOS**

</div>

> **⚠️ AVISO IMPORTANTE**: Este software se proporciona **exclusivamente con fines educativos y de investigación**. 
> 
> 🔴 **PROHIBIDO**:
> - ❌ Uso para actividades ilegales
> - ❌ Fraude o robo de tarjetas
> - ❌ Violación de términos de servicio
> - ❌ Cualquier actividad maliciosa
> 
> ✅ **PERMITIDO**:
> - 📚 Aprendizaje de seguridad
> - 🔍 Investigación académica
> - 🛡️ Testing de seguridad autorizado
> - 💻 Desarrollo de sistemas seguros

**📖 El usuario es completamente responsable del uso que haga de este software.** Los desarrolladores no se hacen responsables de cualquier uso indebido o ilegal.

---

<div align="center">

![Footer](https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=0,1,2,3&height=100&section=footer&fontColor=FF0000)

<img src="https://readme-typing-svg.herokuapp.com?font=Fira+Code&size=35&pause=1000&color=FF0000&center=true&vCenter=true&width=800&lines=⭐+¡SI+TE+GUSTÓ+EL+PROYECTO+DAR+ESTRELLA!+⭐;🔥+¡COMPARTE+CON+TUS+AMIGOS!+🔥;💖+¡GRACIAS+POR+USAR+NUESTRO+BOT!+💖" alt="Typing SVG" />

<table align="center">
<tr>
<td align="center">
<a href="https://github.com/mat1520/telegram-bot-cc-checker-/stargazers">
<img src="https://img.shields.io/badge/⭐%20DAR%20ESTRELLA-FFD700?style=for-the-badge&logo=github&logoColor=black&labelColor=000000"/>
</a>
</td>
<td align="center">
<a href="https://github.com/mat1520/telegram-bot-cc-checker-/fork">
<img src="https://img.shields.io/badge/🍴%20FORK%20PROYECTO-FF6B6B?style=for-the-badge&logo=github&logoColor=white&labelColor=000000"/>
</a>
</td>
<td align="center">
<a href="https://paypal.com/paypalme/ArielMelo200?country.x=EC&locale.x=es_XC">
<img src="https://img.shields.io/badge/💰%20DONAR-4ECDC4?style=for-the-badge&logo=paypal&logoColor=white&labelColor=000000"/>
</a>
</td>
</tr>
</table>

<img src="https://raw.githubusercontent.com/andreasbm/readme/master/assets/lines/rainbow.png" width="100%"/>

**🔄 Última actualización**: Julio 2025 | **💻 Hecho con ❤️ por [mat1520](https://github.com/mat1520)**

<img src="https://komarev.com/ghpvc/?username=mat1520&label=VISITAS%20AL%20PERFIL&color=FF0000&style=for-the-badge" alt="Profile views" />

</div> 