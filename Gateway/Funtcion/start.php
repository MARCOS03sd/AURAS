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