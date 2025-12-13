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
        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => '🔥 OPCIÓN 1: BinsGenRH', 'callback_data' => 'termux_op1']
                ],
                [
                    ['text' => '⚡ OPCIÓN 2: BraintreeCHK', 'callback_data' => 'termux_op2']
                ],
                [
                    ['text' => '💎 OPCIÓN 3: BraintreeCHK Pro', 'callback_data' => 'termux_op3']
                ],
                [
                    ['text' => '📊 Panel', 'callback_data' => 'termux_panel'],
                    ['text' => '⚙️ Tools', 'callback_data' => 'termux_tools']
                ],
                [
                    ['text' => '❌ Cerrar Sesión', 'callback_data' => 'termux_logout']
                ]
            ]
        ];
        
        $consolePanel = "
<b>▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓</b>
<b>▓  ✅ ACCESO CONCEDIDO             ▓</b>
<b>▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓</b>

<code>╔══════════════════════════════════════════╗
║  🖥️ TERMUX SELLER PANEL v3.0            ║
╠══════════════════════════════════════════╣
║                                          ║
║  ┌──────────────────────────────────┐    ║
║  │ root@termux:~# whoami            │    ║
║  │ > seller_authorized              │    ║
║  │                                  │    ║
║  │ root@termux:~# ls ./scripts/     │    ║
║  │ [████████████████████] 100%      │    ║
║  │                                  │    ║
║  │ 📂 ARCHIVOS DISPONIBLES:         │    ║
║  │                                  │    ║
║  │ [1] 🔥 BinsGenRH                 │    ║
║  │     └─ Generador de Bins         │    ║
║  │                                  │    ║
║  │ [2] ⚡ BraintreeCHK              │    ║
║  │     └─ Checker Braintree         │    ║
║  │                                  │    ║
║  │ [3] 💎 BraintreeCHK Pro          │    ║
║  │     └─ Checker Braintree Pro     │    ║
║  │                                  │    ║
║  └──────────────────────────────────┘    ║
║                                          ║
╠══════════════════════════════════════════╣
║  ⚡ STATUS: AUTHENTICATED               ║
║  👤 USER: SELLER                        ║
║  🛡️ LEVEL: FULL ACCESS                 ║
╚══════════════════════════════════════════╝</code>

<b>⚡ Selecciona un archivo para ejecutar:</b>";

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
