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
  
    date_default_timezone_set('America/New_York'); // Set the default timezone to America/New_York
    $currentTime = date("h:i A"); // Get the current time in the default timezone
    $flag = "🇺🇸"; // Flag of the United States
    
    bot('sendMessage', [
        'chat_id' =>$chatId,
        'reply_to_message_id'=>$message_id,
        'text' =>"<b>👺 IRUMA CHK BOT 👺
━━━━━━━━━━━━━━━━━━
¡Yahallo~! <a href='tg://user?id=$gId'>$firstname</a>-kun! [<code>$userId</code>]

Soy Iruma, tu demonio favorito del Netherworld~
¡Listo para verificar tus tarjetas con estilo!

Usa /cmds para ver todos mis comandos~
━━━━━━━━━━━━━━━━━━
🕐 Hora actual: $currentTime $flag
👹 @DEVAST503SV</b>",
        'parse_mode'=>'HTML',
        'reply_markup'=> json_encode(['inline_keyboard'=>[
            [['text'=>"👺 Grupo Principal",'url'=>"https://t.me/+nRc3oRuMWLMxNzkx"]],
            [['text'=>"📢 Canal @DEVAST503SV",'url'=>"https://t.me/+GlywyMVHJbMzYzgx"]],
            [['text'=>"📋 Comandos",'callback_data'=>"return"]]
            ],'resize_keyboard'=>true])
        ]);    
}

if (strpos($message, "/myid")===0 or strpos($message, "!myid")===0 or strpos($message, ".myid")===0){
    sendaction($chatId, typing);
    
    $userInfo = getUserInfo($userId);
    $role = $userInfo['role'] ?? 'Free';
    $apodo = $userInfo['apodo'] ?? '';
    $premiumExpires = '';
    $premiumStatus = '🔴 Inactive';
    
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
            $premiumExpires = "\n⏳ <b>Expires:</b> {$expireDate}\n⌛ <b>Time left:</b> " . trim($timeText);
            $premiumStatus = '🟢 Active';
        } else {
            $expiredDate = date('d/m/Y H:i', $expireTime);
            $premiumExpires = "\n❌ <b>Expired on:</b> {$expiredDate}";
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
    
    bot('sendMessage', [
        'chat_id' => $chatId,
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'HTML',
        'text' => "<b>👺 USER PROFILE 👺
━━━━━━━━━━━━━━━━━━
🆔 <b>User ID:</b> <code>$userId</code>
👤 <b>Username:</b> @$username
📛 <b>Name:</b> $firstname
━━━━━━━━━━━━━━━━━━
$rankEmoji <b>Rank:</b> $rankText
📊 <b>Premium Status:</b> $premiumStatus$premiumExpires
━━━━━━━━━━━━━━━━━━
📋 <i>Tap your ID to copy it!</i></b>"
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
        if (!empty($apodo) && $role == 'Premium') {
            $rankText = $apodo;
        }
        
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>👤 User Found
━━━━━━━━━━━━━━━━━━
🆔 User ID: <code>{$foundUser['iduser']}</code>
👤 Username: {$foundUser['username']}
📛 Name: {$foundUser['name']}
🎖️ Rank: $rankText
━━━━━━━━━━━━━━━━━━</b>"
        ]);
    } else {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>❌ User not found
━━━━━━━━━━━━━━━━━━
Use: /info @username or /info 123456789</b>"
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
        
        $caption = "<b>👺 JRUMA CHK BOT 👺
━━━━━━━━━━━━━━━━━━
🔥 Premium CC Checker Bot
⚡ Fast & Reliable Gates
💎 Multiple Payment Gateways
━━━━━━━━━━━━━━━━━━
📊 Gateways Activos: $gd
👋 Bienvenido! Usa los botones para navegar.</b>";

        $keyboard = json_encode(['inline_keyboard'=>[
            [['text'=>'«Gateway»','callback_data'=>"tpgate"],
            ['text'=> '«Tools»','callback_data'=>"tool"]],
            [['text'=>"«Language»",'callback_data'=>"Language"]],
        ],'resize_keyboard'=>true]);
        
        $result = botSendLocalPhoto($chatId, $photo_path, $caption, $message_id, $keyboard);
        error_log("DEBUG: sendPhoto result: " . json_encode($result));
        }


       
?>