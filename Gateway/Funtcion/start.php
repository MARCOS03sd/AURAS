<?php

$domain = getenv('REPLIT_DEV_DOMAIN');
if (empty($domain)) {
    $domain = getenv('REPLIT_APP_URL');
    if (!empty($domain)) {
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = rtrim($domain, '/');
    }
}
if (empty($domain) && isset($_SERVER['HTTP_HOST'])) {
    $domain = $_SERVER['HTTP_HOST'];
}
if (empty($domain)) {
    $domain = 'localhost:5000';
}

$imagenes = array(); 
    $imagenes[0] = "https://{$domain}/jruma_banner_new.png";

    $i = rand(0, 0); 
 
    $photo = $imagenes[$i];
    
    $message = $message ?? '';
    
    if (strpos($message, "/start")===0 or strpos($message, "!start")===0 or strpos($message, ".start")===0){
    sendaction($chatId, typing);
    
    $startParam = trim(str_replace(['/start', '!start', '.start'], '', $message));
    
    if ($startParam === 'cmds') {
        $message = '/cmds';
    } else {
  
    date_default_timezone_set('America/New_York');
    $currentTime = date("h:i A");
    $flag = "🇺🇸";
    
    $startMessage = "<b>
╔══════════════════════════════╗
║      👺 𝐉𝐑𝐔𝐌𝐀 𝐂𝐇𝐊 𝐁𝐎𝐓 👺      
╠══════════════════════════════╣
║ 
║  ¡Yahallo~! <a href='tg://user?id=$gId'>$firstname</a>-kun!
║  
║  🆔 <code>$userId</code>
║ 
╠══════════════════════════════╣
║  🎯 Bot de verificación premium
║  ⚡ Rápido y confiable
║  💎 Múltiples pasarelas
╠══════════════════════════════╣
║  🕐 $currentTime $flag
║  📢 @DEVAST503SV
╚══════════════════════════════╝</b>";

    $startKeyboard = json_encode([
        'inline_keyboard' => [
            [
                ['text' => '📋 Ver Comandos (/cmds)', 'url' => 'https://t.me/IRUMACHK_BOT?start=cmds']
            ],
            [
                ['text' => '👺 Grupo Principal', 'url' => 'https://t.me/+nRc3oRuMWLMxNzkx']
            ],
            [
                ['text' => '📢 Canal @DEVAST503SV', 'url' => 'https://t.me/+GlywyMVHJbMzYzgx']
            ]
        ],
        'resize_keyboard' => true
    ]);
    
    bot('sendMessage', [
        'chat_id' => $chatId,
        'reply_to_message_id' => $message_id,
        'text' => $startMessage,
        'parse_mode' => 'HTML',
        'reply_markup' => $startKeyboard
    ]);
    }
}

if (strpos($message, "/myid")===0 or strpos($message, "!myid")===0 or strpos($message, ".myid")===0 or strpos($message, "/id")===0 or strpos($message, "!id")===0 or strpos($message, ".id")===0 or strpos($message, "/me")===0 or strpos($message, "!me")===0 or strpos($message, ".me")===0){
    sendaction($chatId, typing);
    
    $userInfo = getUserInfo($userId);
    $role = $userInfo['role'] ?? 'Free';
    $apodo = $userInfo['apodo'] ?? '';
    $plan = $userInfo['plan'] ?? '';
    $premiumExpires = '';
    $premiumStatus = '🔴 Inactive';
    $planInfo = '';
    
    if (!empty($userInfo['premium_expires'])) {
        $expireTime = (int)$userInfo['premium_expires'];
        $currentTime = time();
        if ($expireTime > $currentTime) {
            $timeRemaining = $expireTime - $currentTime;
            $days = floor($timeRemaining / 86400);
            $hours = floor(($timeRemaining % 86400) / 3600);
            $minutes = floor(($timeRemaining % 3600) / 60);
            
            $timeText = '';
            if ($days > 0) $timeText .= "{$days}d ";
            if ($hours > 0) $timeText .= "{$hours}h ";
            if ($minutes > 0) $timeText .= "{$minutes}m";
            
            $expireDate = date('d/m/Y H:i', $expireTime);
            $premiumExpires = "\n║  ⏳ Expira: {$expireDate}\n║  ⌛ Restante: " . trim($timeText);
            $premiumStatus = '🟢 Active';
            
            if (!empty($plan)) {
                $planInfo = "\n║  📋 Plan: <code>$plan</code>";
            }
        } else {
            $expiredDate = date('d/m/Y H:i', $expireTime);
            $premiumExpires = "\n║  ❌ Expirado: {$expiredDate}";
            $premiumStatus = '🔴 Expired';
        }
    }
    
    $rankText = $role;
    $rankEmoji = '👤';
    if ($role == 'Premium' || $role == 'Admin' || $role == 'Owner') {
        $rankEmoji = '👑';
    }
    if (!empty($apodo) && $role == 'Premium') {
        $rankText = $apodo;
    }
    
    $profileMessage = "<b>
╔══════════════════════════════╗
║      👺 𝐔𝐒𝐄𝐑 𝐏𝐑𝐎𝐅𝐈𝐋𝐄 👺      
╠══════════════════════════════╣
║  🆔 User ID: <code>$userId</code>
║  👤 Username: @$username
║  📛 Nombre: $firstname
╠══════════════════════════════╣
║  $rankEmoji Rango: <code>$rankText</code>$planInfo
║  📊 Estado: $premiumStatus$premiumExpires
╠══════════════════════════════╣
║  📋 Toca tu ID para copiarlo!
╚══════════════════════════════╝</b>";

    $profileKeyboard = json_encode([
        'inline_keyboard' => [
            [
                ['text' => '⚡ Gateways', 'callback_data' => 'tpgate'],
                ['text' => '🛠️ Tools', 'callback_data' => 'tool']
            ],
            [
                ['text' => '💎 Comprar Premium', 'callback_data' => 'buyplan']
            ],
            [
                ['text' => '📋 Comandos', 'callback_data' => 'return']
            ]
        ],
        'resize_keyboard' => true
    ]);

    bot('sendMessage', [
        'chat_id' => $chatId,
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'HTML',
        'text' => $profileMessage,
        'reply_markup' => $profileKeyboard
    ]);
}

if (strpos($message, "/info ")===0 or strpos($message, "!info ")===0 or strpos($message, ".info ")===0){
    sendaction($chatId, typing);
    
    $searchTerm = trim(substr($message, 6));
    $foundUser = null;
    
    if (is_numeric($searchTerm)) {
        $foundUser = getUserInfo($searchTerm);
    } else {
        $byUsername = findUserByUsername($searchTerm);
        if ($byUsername) {
            $foundUser = getUserInfo($byUsername['iduser']);
        }
    }
    
    if ($foundUser) {
        $role = $foundUser['role'] ?? 'Free';
        $apodo = $foundUser['apodo'] ?? '';
        $rankText = $role;
        $rankEmoji = ($role == 'Premium' || $role == 'Admin' || $role == 'Owner') ? '👑' : '👤';
        if (!empty($apodo) && $role == 'Premium') {
            $rankText = $apodo;
        }
        
        $infoMessage = "<b>
╔══════════════════════════════╗
║      👤 𝐔𝐒𝐔𝐀𝐑𝐈𝐎 𝐄𝐍𝐂𝐎𝐍𝐓𝐑𝐀𝐃𝐎 👤      
╠══════════════════════════════╣
║  🆔 User ID: <code>{$foundUser['iduser']}</code>
║  👤 Username: {$foundUser['username']}
║  📛 Nombre: {$foundUser['name']}
║  $rankEmoji Rango: <code>$rankText</code>
╚══════════════════════════════╝</b>";
        
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => $infoMessage
        ]);
    } else {
        $errorMessage = "<b>
╔══════════════════════════════╗
║      ❌ 𝐔𝐒𝐔𝐀𝐑𝐈𝐎 𝐍𝐎 𝐄𝐍𝐂𝐎𝐍𝐓𝐑𝐀𝐃𝐎 ❌      
╠══════════════════════════════╣
║  Uso: /info @username
║  O: /info 123456789
╚══════════════════════════════╝</b>";
        
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => $errorMessage
        ]);
    }
}

if (strpos($message, "/cmds")===0 or strpos($message, "!cmds")===0 or strpos($message, ".cmds")===0){
    global $roles;
    error_log("DEBUG: /cmds command received from user $userId");
    $phpversion = PHP_VERSION;
 
$idioma_cambiar = IdiomaUser($gId);
if(empty($idioma_cambiar)){
  $idioma_cambiar = 'en';
}

// Usar PostgreSQL en lugar de MySQL
$gd_result = @pg_query($roles, "SELECT COUNT(*) as total FROM gater_status");
$gd = 0;
if ($gd_result) {
    $row = pg_fetch_assoc($gd_result);
    $gd = $row['total'] ?? 0;
}

error_log("DEBUG: Sending cmds photo to chat $chatId");
        $photo_path = __DIR__ . '/../jruma_banner_new.png';
        if (!file_exists($photo_path)) {
            $photo_path = __DIR__ . '/../../jruma_banner_new.png';
        }
        
        $caption = "<b>
╔══════════════════════════════╗
║      👺 𝐉𝐑𝐔𝐌𝐀 𝐂𝐇𝐊 𝐁𝐎𝐓 👺      
╠══════════════════════════════╣
║  🔥 Premium CC Checker Bot
║  ⚡ Fast & Reliable Gates
║  💎 Multiple Payment Gateways
╠══════════════════════════════╣
║  📊 Gateways Activos: <code>$gd</code>
║  👋 Usa los botones para navegar
╚══════════════════════════════╝</b>";

        $keyboard = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => '⚡ Gateway', 'callback_data' => 'tpgate'],
                    ['text' => '🛠️ Tools', 'callback_data' => 'tool']
                ],
                [
                    ['text' => '👤 Mi Perfil', 'callback_data' => 'myprofile'],
                    ['text' => '🌐 Idioma', 'callback_data' => 'Language']
                ],
                [
                    ['text' => '📢 Canal', 'url' => 'https://t.me/+GlywyMVHJbMzYzgx'],
                    ['text' => '👺 Grupo', 'url' => 'https://t.me/+nRc3oRuMWLMxNzkx']
                ]
            ],
            'resize_keyboard' => true
        ]);
        
        $result = botSendLocalPhoto($chatId, $photo_path, $caption, $message_id, $keyboard);
        error_log("DEBUG: sendPhoto result: " . json_encode($result));
        }


       
?>