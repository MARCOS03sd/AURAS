<?php


$imagenes = array(); 
    $imagenes[0] = 'https://1a389451-4036-4259-b274-9c1fe907a6a8-00-289j9fhrg7pef.spock.replit.dev/jruma_banner_new.png'; // JRUMA CHK Banner 

    $i = rand(0, 0); 
 
    $photo = $imagenes[$i];
    if (strpos($message, "/start")===0 or strpos($message, "!start")===0 or strpos($message, ".start")===0){
    sendaction($chatId, typing);
  
    date_default_timezone_set('America/New_York'); // Set the default timezone to America/New_York
    $currentTime = date("h:i A"); // Get the current time in the default timezone
    $flag = "🇺🇸"; // Flag of the United States
    
    bot('sendMessage', [
        'chat_id' =>$chatId,
        'reply_to_message_id'=>$message_id,
        'text' =>"<b>👺 JRUMA CHK BOT 👺
━━━━━━━━━━━━━━━━━━
Hey <a href='tg://user?id=$gId'>$firstname</a> [<code>$userId</code>]
Welcome to JRUMA CHK!
Use /cmds to see all commands
━━━━━━━━━━━━━━━━━━
🕐 Time in Florida: $currentTime $flag</b>",
        'parse_mode'=>'HTML',
        'reply_markup'=> json_encode(['inline_keyboard'=>[
            [['text'=>"👥 Group",'url'=>"https://t.me/JRUMACHK_BOT"]],
            [['text'=>"📋 Commands",'callback_data'=>"return"]]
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

$photo = $imagenes[$i];
        error_log("DEBUG: Sending photo with URL: $photo to chat $chatId");
        $result = bot('sendPhoto',[
            'chat_id'=>$chatId,
            'caption'=>"<b>👺 JRUMA CHK BOT 👺
━━━━━━━━━━━━━━━━━━
🔥 Premium CC Checker Bot
⚡ Fast & Reliable Gates
💎 Multiple Payment Gateways
━━━━━━━━━━━━━━━━━━
📊 Gateways Activos: $gd
👋 Bienvenido! Usa los botones para navegar.</b>",
            'parse_mode'=>'HTML',
            'photo'=>$photo,
            'reply_to_message_id'=>$message_id,
            'reply_markup'=> json_encode(['inline_keyboard'=>[
                [['text'=>'«Gateway»','callback_data'=>"tpgate"],
                ['text'=> '«Tools»','callback_data'=>"tool"]],
                [['text'=>"«Language»",'callback_data'=>"Language"]],
                ],'resize_keyboard'=>true])
            ]);
        error_log("DEBUG: sendPhoto result: " . json_encode($result));
        }


       
?>