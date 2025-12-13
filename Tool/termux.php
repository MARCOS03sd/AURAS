<?php
list($cmd) = explode(" ", $message);

if($cmd == "/termux" or $cmd == ".termux" or $cmd == "!termux"){
    sendaction($chatId, 'typing');
    
    $keyboard = [
        'inline_keyboard' => [
            [
                ['text' => '🔐 Ingresar con Password', 'callback_data' => 'termux_login']
            ],
            [
                ['text' => '📋 Info Sistema', 'callback_data' => 'termux_info']
            ]
        ]
    ];
    
    $banner = "
<b>▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓</b>
<b>▓                                  ▓</b>
<b>▓  ████████╗███████╗██████╗ ███╗   ███╗██╗   ██╗██╗  ██╗  ▓</b>
<b>▓  ╚══██╔══╝██╔════╝██╔══██╗████╗ ████║██║   ██║╚██╗██╔╝  ▓</b>
<b>▓     ██║   █████╗  ██████╔╝██╔████╔██║██║   ██║ ╚███╔╝   ▓</b>
<b>▓     ██║   ██╔══╝  ██╔══██╗██║╚██╔╝██║██║   ██║ ██╔██╗   ▓</b>
<b>▓     ██║   ███████╗██║  ██║██║ ╚═╝ ██║╚██████╔╝██╔╝ ██╗  ▓</b>
<b>▓     ╚═╝   ╚══════╝╚═╝  ╚═╝╚═╝     ╚═╝ ╚═════╝ ╚═╝  ╚═╝  ▓</b>
<b>▓                                  ▓</b>
<b>▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓</b>

<code>╔══════════════════════════════════════╗
║  🖥️ ULTRA MODERN TERMINAL v3.0       ║
╠══════════════════════════════════════╣
║                                      ║
║  ┌──────────────────────────────┐    ║
║  │ $ sudo ./init_system.sh      │    ║
║  │ [████████████████████] 100%  │    ║
║  │                              │    ║
║  │ ✓ Kernel loaded              │    ║
║  │ ✓ Services started           │    ║
║  │ ✓ Network connected          │    ║
║  │ ✓ Security protocols active  │    ║
║  │                              │    ║
║  │ 🔒 Awaiting authentication   │    ║
║  └──────────────────────────────┘    ║
║                                      ║
╠══════════════════════════════════════╣
║  ⚡ STATUS: ONLINE                   ║
║  🛡️ SECURITY: MAXIMUM               ║
║  💼 MODE: SELLER PANEL               ║
╚══════════════════════════════════════╝</code>

<b>🔑 Presiona el botón para acceder al sistema</b>";

    bot('sendMessage', [
        'chat_id' => $chatId,
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'HTML',
        'text' => $banner,
        'reply_markup' => json_encode($keyboard)
    ]);
}

if($cmd == "/termuxpass" or $cmd == ".termuxpass" or $cmd == "!termuxpass"){
    sendaction($chatId, 'typing');
    
    if(!isOwner($userId)){
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>❌ Acceso Denegado - Solo Owner</b>"
        ]);
        return;
    }
    
    $parts = explode(" ", $message);
    if(count($parts) < 2){
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<code>╔═══════════════════════════════════╗
║  🔐 GENERADOR DE PASSWORDS        ║
╠═══════════════════════════════════╣
║                                   ║
║  Uso: /termuxpass [password]      ║
║                                   ║
║  Ejemplo:                         ║
║  /termuxpass MiClave2025          ║
║                                   ║
╚═══════════════════════════════════╝</code>"
        ]);
        return;
    }
    
    $newPassword = trim($parts[1]);
    
    $passFile = __DIR__ . '/../data/termux_passwords.json';
    $passwords = [];
    
    if(file_exists($passFile)){
        $passwords = json_decode(file_get_contents($passFile), true) ?? [];
    }
    
    $passId = substr(md5(uniqid()), 0, 8);
    $passwords[] = [
        'id' => $passId,
        'password' => $newPassword,
        'created_by' => $userId,
        'created_at' => date('Y-m-d H:i:s'),
        'active' => true
    ];
    
    file_put_contents($passFile, json_encode($passwords, JSON_PRETTY_PRINT));
    
    bot('sendMessage', [
        'chat_id' => $chatId,
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'HTML',
        'text' => "<code>╔═══════════════════════════════════╗
║  ✅ PASSWORD GENERADO             ║
╠═══════════════════════════════════╣
║                                   ║
║  🔑 ID: $passId             ║
║  🔐 Pass: $newPassword                  ║
║  📅 Fecha: ".date('Y-m-d H:i')."        ║
║  📊 Status: ACTIVO               ║
║                                   ║
╠═══════════════════════════════════╣
║  📤 Comparte esta clave con tus   ║
║     vendedores autorizados        ║
╚═══════════════════════════════════╝</code>"
    ]);
}

if($cmd == "/termuxlist" or $cmd == ".termuxlist" or $cmd == "!termuxlist"){
    sendaction($chatId, 'typing');
    
    if(!isOwner($userId)){
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>❌ Acceso Denegado - Solo Owner</b>"
        ]);
        return;
    }
    
    $passFile = __DIR__ . '/../data/termux_passwords.json';
    
    if(!file_exists($passFile)){
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<code>╔═══════════════════════════════════╗
║  📋 NO HAY PASSWORDS REGISTRADOS  ║
╚═══════════════════════════════════╝</code>"
        ]);
        return;
    }
    
    $passwords = json_decode(file_get_contents($passFile), true) ?? [];
    
    if(empty($passwords)){
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<code>╔═══════════════════════════════════╗
║  📋 NO HAY PASSWORDS REGISTRADOS  ║
╚═══════════════════════════════════╝</code>"
        ]);
        return;
    }
    
    $list = "<code>╔═══════════════════════════════════════╗
║  📋 LISTA DE PASSWORDS TERMUX         ║
╠═══════════════════════════════════════╣</code>\n\n";
    
    foreach($passwords as $pass){
        $status = $pass['active'] ? '🟢 ACTIVO' : '🔴 INACTIVO';
        $list .= "<code>┌───────────────────────────────────┐
│ 🔑 ID: {$pass['id']}
│ 🔐 Pass: {$pass['password']}
│ 📅 Creado: {$pass['created_at']}
│ 📊 Estado: {$status}
└───────────────────────────────────┘</code>\n";
    }
    
    bot('sendMessage', [
        'chat_id' => $chatId,
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'HTML',
        'text' => $list
    ]);
}

if($cmd == "/termuxdel" or $cmd == ".termuxdel" or $cmd == "!termuxdel"){
    sendaction($chatId, 'typing');
    
    if(!isOwner($userId)){
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>❌ Acceso Denegado - Solo Owner</b>"
        ]);
        return;
    }
    
    $parts = explode(" ", $message);
    if(count($parts) < 2){
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<code>╔═══════════════════════════════════╗
║  🗑️ ELIMINAR PASSWORD             ║
╠═══════════════════════════════════╣
║                                   ║
║  Uso: /termuxdel [id]             ║
║                                   ║
╚═══════════════════════════════════╝</code>"
        ]);
        return;
    }
    
    $passId = trim($parts[1]);
    $passFile = __DIR__ . '/../data/termux_passwords.json';
    
    if(!file_exists($passFile)){
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>❌ No hay passwords registrados</b>"
        ]);
        return;
    }
    
    $passwords = json_decode(file_get_contents($passFile), true) ?? [];
    $found = false;
    
    foreach($passwords as $key => $pass){
        if($pass['id'] == $passId){
            unset($passwords[$key]);
            $found = true;
            break;
        }
    }
    
    if($found){
        file_put_contents($passFile, json_encode(array_values($passwords), JSON_PRETTY_PRINT));
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<code>╔═══════════════════════════════════╗
║  ✅ PASSWORD ELIMINADO            ║
║  ID: $passId                ║
╚═══════════════════════════════════╝</code>"
        ]);
    } else {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>❌ No se encontró el ID: $passId</b>"
        ]);
    }
}

if($cmd == "/termux_auth" or $cmd == ".termux_auth" or $cmd == "!termux_auth"){
    sendaction($chatId, 'typing');
    
    $parts = explode(" ", $message);
    if(count($parts) < 2){
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<code>╔═══════════════════════════════════╗
║  🔐 AUTENTICACIÓN REQUERIDA       ║
╠═══════════════════════════════════╣
║                                   ║
║  Uso: /termux_auth [password]     ║
║                                   ║
║  Ejemplo:                         ║
║  /termux_auth MiClave2025         ║
║                                   ║
╚═══════════════════════════════════╝</code>"
        ]);
        return;
    }
    
    $inputPassword = trim($parts[1]);
    $passFile = __DIR__ . '/../data/termux_passwords.json';
    
    if(!file_exists($passFile)){
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<code>╔═══════════════════════════════════╗
║  ❌ SISTEMA SIN CONFIGURAR        ║
║  No hay passwords en el sistema   ║
╚═══════════════════════════════════╝</code>"
        ]);
        return;
    }
    
    $passwords = json_decode(file_get_contents($passFile), true) ?? [];
    $authenticated = false;
    
    foreach($passwords as $pass){
        if($pass['password'] == $inputPassword && $pass['active']){
            $authenticated = true;
            break;
        }
    }
    
    if($authenticated){
        $sessionToken = bin2hex(random_bytes(32));
        $sessionFile = __DIR__ . '/../data/termux_sessions.json';
        $sessions = [];
        if(file_exists($sessionFile)){
            $sessions = json_decode(file_get_contents($sessionFile), true) ?? [];
        }
        $sessions = array_filter($sessions, function($s) {
            return isset($s['expires']) && $s['expires'] > time();
        });
        $sessions[] = [
            'token' => $sessionToken,
            'user_id' => $userId,
            'password' => $inputPassword,
            'created_at' => time(),
            'expires' => time() + 3600
        ];
        file_put_contents($sessionFile, json_encode($sessions, JSON_PRETTY_PRINT));
        
        $replitDomain = getenv('REPLIT_DOMAINS') ?: getenv('REPLIT_DEV_DOMAIN') ?: '';
        global $VPS_DOMAIN;
        $consolaUrl = '';
        if(!empty($replitDomain)){
            $consolaUrl = 'https://' . $replitDomain . '/termux?token=' . $sessionToken;
        } elseif(isset($VPS_DOMAIN) && !empty($VPS_DOMAIN)){
            $consolaUrl = $VPS_DOMAIN . '/termux?token=' . $sessionToken;
        }
        
        $keyboard = [
            'inline_keyboard' => []
        ];
        
        if(!empty($consolaUrl)){
            $keyboard['inline_keyboard'][] = [
                ['text' => '🖥️ ABRIR CONSOLA WEB PRO', 'web_app' => ['url' => $consolaUrl]]
            ];
        }
        
        $keyboard['inline_keyboard'][] = [
            ['text' => '🔥 BinsGenRH', 'callback_data' => 'termux_op1'],
            ['text' => '⚡ BraintreeCHK', 'callback_data' => 'termux_op2']
        ];
        $keyboard['inline_keyboard'][] = [
            ['text' => '💎 BraintreeCHK Pro', 'callback_data' => 'termux_op3']
        ];
        $keyboard['inline_keyboard'][] = [
            ['text' => '📊 Panel', 'callback_data' => 'termux_panel'],
            ['text' => '⚙️ Tools', 'callback_data' => 'termux_tools']
        ];
        $keyboard['inline_keyboard'][] = [
            ['text' => '❌ Cerrar Sesion', 'callback_data' => 'termux_logout']
        ];
        
        $consolePanel = "
<b>✅ ACCESO CONCEDIDO</b>

<code>╔══════════════════════════════════════════╗
║  🖥️ TERMUX CONSOLE PRO v3.0             ║
╠══════════════════════════════════════════╣
║                                          ║
║  root@termux:~# whoami                   ║
║  > seller_authorized                     ║
║                                          ║
║  root@termux:~# ls ./scripts/            ║
║  [████████████████████] 100%             ║
║                                          ║
║  📂 SCRIPTS DISPONIBLES:                 ║
║                                          ║
║  [1] 🔥 BinsGenRH                        ║
║  [2] ⚡ BraintreeCHK                     ║
║  [3] 💎 BraintreeCHK Pro                 ║
║                                          ║
╠══════════════════════════════════════════╣
║  ⚡ STATUS: AUTHENTICATED                ║
║  👤 USER: SELLER                         ║
║  🛡️ LEVEL: FULL ACCESS                  ║
╚══════════════════════════════════════════╝</code>

<b>🖥️ Abre la CONSOLA WEB para una experiencia completa
o selecciona un script directamente:</b>";

        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => $consolePanel,
            'reply_markup' => json_encode($keyboard)
        ]);
    } else {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<code>╔═══════════════════════════════════╗
║  ❌ ACCESO DENEGADO               ║
╠═══════════════════════════════════╣
║                                   ║
║  Password incorrecto o inactivo   ║
║  Verifica e intenta de nuevo      ║
║                                   ║
╚═══════════════════════════════════╝</code>"
        ]);
    }
}

if($cmd == "/termuxhelp" or $cmd == ".termuxhelp" or $cmd == "!termuxhelp"){
    sendaction($chatId, 'typing');
    
    $helpText = "
<b>▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓</b>
<b>▓  📚 TERMUX HELP CENTER          ▓</b>
<b>▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓</b>

<code>╔══════════════════════════════════════╗
║  👤 COMANDOS USUARIO                 ║
╠══════════════════════════════════════╣
║                                      ║
║  /termux                             ║
║  └─ Abre el panel principal          ║
║                                      ║
║  /termux_auth [pass]                 ║
║  └─ Autenticarse con password        ║
║                                      ║
╠══════════════════════════════════════╣
║  👑 COMANDOS OWNER                   ║
╠══════════════════════════════════════╣
║                                      ║
║  /termuxpass [pass]                  ║
║  └─ Crear nuevo password             ║
║                                      ║
║  /termuxlist                         ║
║  └─ Ver todos los passwords          ║
║                                      ║
║  /termuxdel [id]                     ║
║  └─ Eliminar un password             ║
║                                      ║
╠══════════════════════════════════════╣
║  ℹ️ INFORMACIÓN                      ║
╠══════════════════════════════════════╣
║                                      ║
║  • Owner genera los passwords        ║
║  • Cualquier persona con password    ║
║    válido puede acceder              ║
║  • Las claves pueden desactivarse    ║
║                                      ║
╚══════════════════════════════════════╝</code>

<b>🔒 Sistema seguro con acceso por password</b>";

    bot('sendMessage', [
        'chat_id' => $chatId,
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'HTML',
        'text' => $helpText
    ]);
}
