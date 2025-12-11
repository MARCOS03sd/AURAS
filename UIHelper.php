<?php

class UIHelper {
    
    public static function getLoadingAnimation($step = 0) {
        $frames = ['⏳', '⌛', '🔄', '⚡'];
        return $frames[$step % count($frames)];
    }
    
    public static function getProgressBar($percent, $width = 10) {
        $filled = round($percent / 100 * $width);
        $empty = $width - $filled;
        return str_repeat('▓', $filled) . str_repeat('░', $empty) . " {$percent}%";
    }
    
    public static function processingMessage($gateway, $card, $status = 'checking') {
        $statusIcons = [
            'checking' => '🔄',
            'processing' => '⚡',
            'waiting' => '⏳',
            'success' => '✅',
            'error' => '❌'
        ];
        
        $icon = $statusIcons[$status] ?? '🔄';
        
        return "<b>
╔══════════════════════════╗
║  {$icon} <code>PROCESANDO...</code>  {$icon}
╠══════════════════════════╣
║  📍 Gateway: <code>{$gateway}</code>
║  💳 Card: <code>{$card}</code>
╠══════════════════════════╣
║  " . self::getProgressBar(50) . "
╚══════════════════════════╝</b>";
    }
    
    public static function premiumHeader($title, $emoji = '👺') {
        return "<b>
╔══════════════════════════════╗
║     {$emoji} {$title} {$emoji}     
╚══════════════════════════════╝</b>";
    }
    
    public static function divider() {
        return "┈┈┈┈┈┈┈┈┈┈┈┈┈┈┈┈┈┈┈┈┈┈┈┈┈";
    }
    
    public static function startMessage($firstname, $userId, $currentTime, $flag) {
        return "<b>
╔══════════════════════════════╗
║      👺 𝐉𝐑𝐔𝐌𝐀 𝐂𝐇𝐊 𝐁𝐎𝐓 👺      
╠══════════════════════════════╣
║ 
║  ¡Yahallo~! <a href='tg://user?id=$userId'>$firstname</a>-kun!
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
    }
    
    public static function cmdsHeader($gateways = 0) {
        return "<b>
╔══════════════════════════════╗
║      👺 𝐉𝐑𝐔𝐌𝐀 𝐂𝐇𝐊 𝐁𝐎𝐓 👺      
╠══════════════════════════════╣
║  🔥 Premium CC Checker Bot
║  ⚡ Fast & Reliable Gates  
║  💎 Multiple Payment Gateways
╠══════════════════════════════╣
║  📊 Gateways Activos: <code>{$gateways}</code>
║  👋 Usa los botones para navegar
╚══════════════════════════════╝</b>";
    }
    
    public static function gateResult($status, $gateway, $card, $mes, $ano, $cvv, $country, $emoji, $type, $brand, $scheme, $bank, $tiempo, $username, $rank, $response = '') {
        $statusInfo = self::getStatusInfo($status);
        
        return "<b>
╔══════════════════════════════╗
║  {$statusInfo['icon']} {$statusInfo['title']} {$statusInfo['icon']}
╠══════════════════════════════╣
║  📍 Gateway: <code>{$gateway}</code>
║  💳 Card: <code>{$card}|{$mes}|{$ano}|{$cvv}</code>
╠══════════════════════════════╣
║  🌍 País: <code>{$country}</code> {$emoji}
║  💰 Tipo: <code>{$type}</code> - <code>{$brand}</code>
║  🏷️ Level: <code>{$scheme}</code>
║  🏦 Banco: <code>{$bank}</code>
╠══════════════════════════════╣
║  📝 Respuesta: <code>{$response}</code>
╠══════════════════════════════╣
║  ⏱️ Tiempo: <code>{$tiempo}s</code>
║  👤 Usuario: <a href='tg://user?id={$username}'>{$username}</a>
║  🎖️ Rango: <code>{$rank}</code>
╚══════════════════════════════╝</b>";
    }
    
    public static function getStatusInfo($status) {
        $statuses = [
            'approved' => ['icon' => '✅', 'title' => 'APROBADA', 'color' => '🟢'],
            'live' => ['icon' => '✅', 'title' => 'LIVE', 'color' => '🟢'],
            'charged' => ['icon' => '💰', 'title' => 'CHARGED', 'color' => '🟢'],
            'declined' => ['icon' => '❌', 'title' => 'DECLINADA', 'color' => '🔴'],
            'dead' => ['icon' => '💀', 'title' => 'DEAD', 'color' => '🔴'],
            'error' => ['icon' => '⚠️', 'title' => 'ERROR', 'color' => '🟡'],
            'ccn' => ['icon' => '🔶', 'title' => 'CCN', 'color' => '🟠'],
            'processing' => ['icon' => '🔄', 'title' => 'PROCESANDO', 'color' => '🔵']
        ];
        
        return $statuses[$status] ?? ['icon' => '❓', 'title' => strtoupper($status), 'color' => '⚪'];
    }
    
    public static function userProfile($userId, $username, $firstname, $role, $premiumStatus, $premiumExpires = '') {
        $rankEmoji = ($role == 'Premium' || $role == 'Admin' || $role == 'Owner') ? '👑' : '👤';
        
        return "<b>
╔══════════════════════════════╗
║      👺 𝐔𝐒𝐄𝐑 𝐏𝐑𝐎𝐅𝐈𝐋𝐄 👺      
╠══════════════════════════════╣
║  🆔 User ID: <code>{$userId}</code>
║  👤 Username: @{$username}
║  📛 Nombre: {$firstname}
╠══════════════════════════════╣
║  {$rankEmoji} Rango: <code>{$role}</code>
║  📊 Estado: {$premiumStatus}
{$premiumExpires}
╠══════════════════════════════╣
║  📋 Toca tu ID para copiarlo!
╚══════════════════════════════╝</b>";
    }
    
    public static function gatewayMenu() {
        return "<b>
╔══════════════════════════════╗
║      ⚡ 𝐆𝐀𝐓𝐄𝐖𝐀𝐘𝐒 ⚡      
╠══════════════════════════════╣
║  Selecciona una categoría:
╠══════════════════════════════╣
║  🔥 Auth → Verificar validez
║  💰 Charged → Cobro directo
║  🆓 Free → Gates gratuitos
╚══════════════════════════════╝</b>";
    }
    
    public static function toolsMenu() {
        return "<b>
╔══════════════════════════════╗
║      🛠️ 𝐇𝐄𝐑𝐑𝐀𝐌𝐈𝐄𝐍𝐓𝐀𝐒 🛠️      
╠══════════════════════════════╣
║  Herramientas disponibles:
╠══════════════════════════════╣
║  📇 /gen → Generar tarjetas
║  🔍 /bin → Info de BIN
║  📧 /mail → Generar correos
║  📍 /addr → Direcciones fake
╚══════════════════════════════╝</b>";
    }
    
    public static function errorMessage($message) {
        return "<b>
╔══════════════════════════════╗
║      ⚠️ 𝐄𝐑𝐑𝐎𝐑 ⚠️      
╠══════════════════════════════╣
║  {$message}
╚══════════════════════════════╝</b>";
    }
    
    public static function successMessage($message) {
        return "<b>
╔══════════════════════════════╗
║      ✅ 𝐄𝐗𝐈𝐓𝐎 ✅      
╠══════════════════════════════╣
║  {$message}
╚══════════════════════════════╝</b>";
    }
    
    public static function waitingMessage($gateway) {
        return "<b>
╔══════════════════════════════╗
║      ⏳ 𝐏𝐑𝐎𝐂𝐄𝐒𝐀𝐍𝐃𝐎 ⏳      
╠══════════════════════════════╣
║  🔄 Verificando tarjeta...
║  📍 Gateway: <code>{$gateway}</code>
╠══════════════════════════════╣
║  ░░░░░░░░░░ 0%
║  
║  ⚡ Por favor espera...
╚══════════════════════════════╝</b>";
    }
    
    public static function mainMenuKeyboard() {
        return json_encode([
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
    }
    
    public static function startKeyboard() {
        return json_encode([
            'inline_keyboard' => [
                [
                    ['text' => '📋 Ver Comandos', 'callback_data' => 'return']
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
    }
    
    public static function gatewayKeyboard($page = 1) {
        $keyboards = [
            1 => [
                [
                    ['text' => '🔥 Auth Gates', 'callback_data' => 'auth'],
                    ['text' => '💰 Charged', 'callback_data' => 'cchae']
                ],
                [
                    ['text' => '🆓 Free Gates', 'callback_data' => 'sfp_menu'],
                    ['text' => '📦 Mass Check', 'callback_data' => 'mass_menu']
                ],
                [
                    ['text' => '◀️ Atrás', 'callback_data' => 'return'],
                    ['text' => '🛠️ Tools', 'callback_data' => 'tool']
                ]
            ]
        ];
        
        return json_encode([
            'inline_keyboard' => $keyboards[$page] ?? $keyboards[1],
            'resize_keyboard' => true
        ]);
    }
    
    public static function toolsKeyboard() {
        return json_encode([
            'inline_keyboard' => [
                [
                    ['text' => '📇 Generador', 'callback_data' => 'gen_menu'],
                    ['text' => '🔍 BIN Info', 'callback_data' => 'bin_menu']
                ],
                [
                    ['text' => '📧 Mail Gen', 'callback_data' => 'mail_menu'],
                    ['text' => '📍 Address', 'callback_data' => 'addr_menu']
                ],
                [
                    ['text' => '➡️ Siguiente', 'callback_data' => 'tool2'],
                    ['text' => '⚡ Gateway', 'callback_data' => 'tpgate']
                ],
                [
                    ['text' => '🏠 Menú Principal', 'callback_data' => 'return']
                ]
            ],
            'resize_keyboard' => true
        ]);
    }
    
    public static function backButton($callback = 'return') {
        return json_encode([
            'inline_keyboard' => [
                [
                    ['text' => '◀️ Volver', 'callback_data' => $callback]
                ]
            ],
            'resize_keyboard' => true
        ]);
    }
    
    public static function gateResultKeyboard($showRetry = false) {
        $keyboard = [
            [
                ['text' => '👺 Grupo', 'url' => 'https://t.me/+nRc3oRuMWLMxNzkx'],
                ['text' => '📢 Canal', 'url' => 'https://t.me/+GlywyMVHJbMzYzgx']
            ]
        ];
        
        if ($showRetry) {
            array_unshift($keyboard, [
                ['text' => '🔄 Reintentar', 'callback_data' => 'retry_last']
            ]);
        }
        
        return json_encode([
            'inline_keyboard' => $keyboard,
            'resize_keyboard' => true
        ]);
    }

    public static function languageKeyboard() {
        return json_encode([
            'inline_keyboard' => [
                [
                    ['text' => '🇺🇸 English', 'callback_data' => 'lang_en'],
                    ['text' => '🇪🇸 Español', 'callback_data' => 'lang_es']
                ],
                [
                    ['text' => '🇧🇷 Português', 'callback_data' => 'lang_pt'],
                    ['text' => '🇷🇺 Русский', 'callback_data' => 'lang_ru']
                ],
                [
                    ['text' => '◀️ Volver', 'callback_data' => 'return']
                ]
            ],
            'resize_keyboard' => true
        ]);
    }
}
