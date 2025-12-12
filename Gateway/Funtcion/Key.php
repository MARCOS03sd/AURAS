<?php
$message = $message ?? '';

date_default_timezone_set('America/Bogota');
function RandomString($num) {
    $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
    $pass = array();
    $alphaLength = strlen($alphabet) - 1;
    for ($i = 0; $i < $num; $i++) {
    $n = rand(0, $alphaLength);
    $pass[] = $alphabet[$n];}
    return implode($pass);}


if(strpos($message, "/gn")===0 or strpos($message, "!gn")===0 or strpos($message, ".gn")===0){
    global $Mi_Id;
    if ($gId != $Mi_Id){
       die();
    }
        $args = explode("|", substr($message, 4));
        $timer = $args[0];
        if(stripos($timer,'m')){
          $timerunix = add_minutes(time(),$timer);
        }
        elseif(stripos($timer,'d')){
          $timerunix = add_days(time(),$timer);
        }elseif(stripos($timer,'h')){
          $timerunix = add_hours(time(),$timer);
        }
        $DateAndTime = date('d-m-Y h:i:s', $timerunix);
    
    $two = RandomString(5);
    $three = RandomString(5);
    $four = RandomString(5);
    $key = 'Seller-'.$two.'-'.$three.'-'.$four.'-'.$username.'';
    
    $conn = getDbConnection();
    $key_escaped = pg_escape_string($conn, $key);
    $sql = "INSERT INTO createkey (key, timedate) VALUES ('$key_escaped', '$timerunix')";
    
    if(pg_query($conn, $sql)){
    bot('sendMessage', [
        'chat_id' =>$chatId,
        'disable_web_page_preview' => true,
'reply_to_message_id'=>$message_id,
'parse_mode'=>'HTML',
        'text' =>"<b>[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Key Created Successfully: >_ $-Security System ⚠️
━━━━━━━━━━━━━━━━
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Key: <code>$key</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Plan: <code>Premium</code> | AntiSpam : <code>20s</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Duracion: <code>$DateAndTime</code> | Expired in: $timer (s)
━━━━━━━━━━━━━━━━
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Ejem: <code>/claim $key</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] BotChk: @IRUMACHK_BOT
━━━━━━━━━━━━━━━━
</b>",
'reply_markup'=> json_encode(['inline_keyboard'=>[
    [['text'=>"👺 𝐈𝐫𝐮𝐦𝐚 𝐈𝐧𝐟𝐨!",'url'=>"https://t.me/+nRc3oRuMWLMxNzkx"],
    ['text'=>"📢 @DEVAST503SV",'url'=>"https://t.me/+GlywyMVHJbMzYzgx"]],
    ],'resize_keyboard'=>true])
]);
bot('sendMessage', [
            'chat_id' =>'-1002025503615',
'parse_mode'=>'HTML',
            'text' =>"Key Generate <code>$key</code> | Expired in: $timer (s)
<b>🝂 -Username:</b> @$username
<b>🝂 -Userid:</b> [<code>$userId</code>]"
        ]);
        
       
    }else{
        bot('sendMessage', [
            'chat_id' =>$chatId,
'reply_to_message_id'=>$message_id,
'parse_mode'=>'HTML',
            'text' =>"<b>Error: No se pudo crear la key. Intente de nuevo.</b>",
            'reply_markup'=> json_encode(['inline_keyboard'=>[
                [['text'=>"👺 𝐈𝐫𝐮𝐦𝐚 𝐈𝐧𝐟𝐨!",'url'=>"https://t.me/+nRc3oRuMWLMxNzkx"],
                ['text'=>"📢 @DEVAST503SV",'url'=>"https://t.me/+GlywyMVHJbMzYzgx"]],
                ],'resize_keyboard'=>true])
        ]);
    }
}

if(strpos($message, "/neo")===0 or strpos($message, "!neo")===0 or strpos($message, ".neo")===0){
        sendaction($chatId, typing); 
        is_duro();
        $args = explode("|", substr($message, 5));
        $timer = $args[0];
        if(empty($timer) ||empty($args)){
bot('sendMessage', [
                'chat_id' =>$chatId,
                'disable_web_page_preview' => true,
    'reply_to_message_id'=>$message_id,
    'parse_mode'=>'HTML',
                'text' =>"<b>[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Admin Tool: >_ $-Security System ⚠️
━━━━━━━━━━━━━━━━
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Estas Ingresando el tiempo de la Key mal!
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Ej: <code>/neo 30d</code>
━━━━━━━━━━━━━━━━</b>",
'reply_markup'=> json_encode(['inline_keyboard'=>[
    [['text'=>"👺 𝐈𝐫𝐮𝐦𝐚 𝐈𝐧𝐟𝐨!",'url'=>"https://t.me/+nRc3oRuMWLMxNzkx"],
    ['text'=>"📢 @DEVAST503SV",'url'=>"https://t.me/+GlywyMVHJbMzYzgx"]],
    ],'resize_keyboard'=>true])
                ]);
        die();
}
        if(stripos($timer,'m')){
          $timerunix = add_minutes(time(),$timer);
        }elseif(stripos($timer,'d')){
          $timerunix = add_days(time(),$timer);
        }elseif(stripos($timer,'h')){
          $timerunix = add_hours(time(),$timer);
        }
        $DateAndTime = date('d/m/Y H:i', $timerunix);
    
    $two = RandomString(4);
    $three = RandomString(4);
    $four = RandomString(4);
    $key = 'RchkBot-'.$two.'-'.$three.'-'.$four.'-Prm';
    
    $conn = getDbConnection();
    $key_escaped = pg_escape_string($conn, $key);
    $sql = "INSERT INTO createkey (key, timedate) VALUES ('$key_escaped', '$timerunix')";
    
    if(pg_query($conn, $sql)){
    bot('sendMessage', [
        'chat_id' =>$chatId,
        'disable_web_page_preview' => true,
'reply_to_message_id'=>$message_id,
'parse_mode'=>'HTML',
        'text' =>"<b>[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Key Created Successfully: >_ $-Security System ⚠️
━━━━━━━━━━━━━━━━
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Key: <code>$key</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Plan: <code>Premium</code> | AntiSpam : <code>20s</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Duracion: <code>$DateAndTime</code> | Expired in: $timer (s)
━━━━━━━━━━━━━━━━
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Ejem: <code>/claim $key</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] BotChk: @IRUMACHK_BOT
━━━━━━━━━━━━━━━━
</b>",
'reply_markup'=> json_encode(['inline_keyboard'=>[
    [['text'=>"👺 𝐈𝐫𝐮𝐦𝐚 𝐈𝐧𝐟𝐨!",'url'=>"https://t.me/+nRc3oRuMWLMxNzkx"],
    ['text'=>"📢 @DEVAST503SV",'url'=>"https://t.me/+GlywyMVHJbMzYzgx"]],
    ],'resize_keyboard'=>true])
]);

bot('sendMessage', [
            'chat_id' =>'-1002025503615',
'parse_mode'=>'HTML',
            'text' =>"Key Generate <code>$key</code> | Expired in: $timer (s)
<b>🝂 -Username:</b> @$username
<b>🝂 -Userid:</b> [<code>$userId</code>]"
        ]);
        
        
    }else{
        bot('sendMessage', [
            'chat_id' =>$chatId,
'reply_to_message_id'=>$message_id,
'parse_mode'=>'HTML',
            'text' =>"<b>Error: No se pudo crear la key. Intente de nuevo.</b>"
        ]);
    }
}

function timekey($bin){ 
    $conn = getDbConnection();
    $bin_escaped = pg_escape_string($conn, $bin);
    $veripremium = "SELECT timedate FROM createkey WHERE key='$bin_escaped'"; 
    $res = pg_query($conn, $veripremium); 
    if ($res && pg_num_rows($res) != 0) { 
        $fila = pg_fetch_array($res);
        return $fila['timedate']; 
    }
    return False;
}

function verfocarjey($userID){
    $conn = getDbConnection();
    $userID_escaped = pg_escape_string($conn, $userID);
    $veripremium = "SELECT * FROM createkey WHERE key='$userID_escaped'";
    $res = pg_query($conn, $veripremium);
    if ($res && pg_num_rows($res) != 0) {
        return true;
    }
    return False;
}

if(strpos($message, "/claim")===0 or strpos($message, "!claim")===0 or strpos($message, ".claim")===0){
    sendaction($chatId, typing); 
    $keye = substr($message, 7);
     if(empty($keye)){
        reply_to($chatId, $message_id,$keyboard," YOUR KEY IS INVALID.");
        exit();
    }
    if($keye != verfocarjey($keye)){
reply_to($chatId, $message_id,$keyboard,"<b>NO EXISTE LA KEY INGRESADA[INVALIDA]</b>.");
     die();
    }
        $timede = timekey($keye);
        $DateAndTime = date('d-m-Y h:i:s a', $timede);
        

        $conn = getDbConnection();
        $userId_escaped = pg_escape_string($conn, $userId);
        $username_escaped = pg_escape_string($conn, $username ?? '');
        $firstname_escaped = pg_escape_string($conn, $firstname ?? 'User');
        
        $checkUser = @pg_query($conn, "SELECT COUNT(*) as cnt FROM userpublic WHERE iduser='$userId_escaped'");
        $userExists = false;
        if ($checkUser) {
            $row = pg_fetch_assoc($checkUser);
            $userExists = ($row['cnt'] > 0);
        }
        
        if (!$userExists) {
            $username_with_at = '@' . $username_escaped;
            @pg_query($conn, "INSERT INTO userpublic (iduser, username, name) VALUES ('$userId_escaped', '$username_with_at', '$firstname_escaped')");
        }
        
        $checkPremium = @pg_query($conn, "SELECT COUNT(*) as cnt FROM prmiumtime WHERE userid='$userId_escaped'");
        $premiumExists = false;
        if ($checkPremium) {
            $row = pg_fetch_assoc($checkPremium);
            $premiumExists = ($row['cnt'] > 0);
        }
        
        if ($premiumExists) {
            $sql = "UPDATE prmiumtime SET timedate='$timede', apodo='Premium', antispma=20 WHERE userid='$userId_escaped'";
        } else {
            $sql = "INSERT INTO prmiumtime (userid, timedate, apodo, antispma, idioma) VALUES ('$userId_escaped', '$timede', 'Premium', 20, 'es')";
        }

        bot('sendMessage', [
            'chat_id' =>$chatId,
            'disable_web_page_preview' => true,
'reply_to_message_id'=>$message_id,
'parse_mode'=>'HTML',
            'text' =>"<b>
╔══════════════════════════════╗
║      ✅ 𝐊𝐄𝐘 𝐂𝐀𝐍𝐉𝐄𝐀𝐃𝐀 ✅      
╠══════════════════════════════╣
║  🔑 Key: <code>$keye</code>
║  🆔 UserID: <code>$userId</code>
║  👑 Plan: <code>Premium</code>
╠══════════════════════════════╣
║  📅 Expira: <code>$DateAndTime</code>
║  ⏳ Usa /myid para ver tu tiempo
╚══════════════════════════════╝</b>",
        'reply_markup'=> json_encode(['inline_keyboard'=>[
            [['text'=>'👺 Grupo Premium','url'=>'https://t.me/+nRc3oRuMWLMxNzkx'],
            ['text'=>'📢 Canal','url'=>'https://t.me/+GlywyMVHJbMzYzgx']],
            ],'resize_keyboard'=>true])
]);
        
bot('sendMessage', [
            'chat_id' =>'-1002025503615',
'parse_mode'=>'HTML',
            'text' =>"<b>
<b>🝂 -key:</b> <code>$keye</code>
<b>🝂 -Username:</b> @$username
<b>🝂 -Userid:</b> [<code>$userId</code>]</b>"
        ]);
    if(pg_query($conn, $sql)){
        if (function_exists('updateUserState')) {
            updateUserState($conn);
        }
        
        $currentTime = time();
        $premiumUsers = [];
        $freeUsers = [];
        $adminUsers = [];
        
        $premiumResult = @pg_query($conn, "SELECT userid FROM prmiumtime WHERE CAST(timedate AS BIGINT) > $currentTime");
        if ($premiumResult) {
            while ($row = pg_fetch_assoc($premiumResult)) {
                $premiumUsers[] = $row['userid'];
            }
        }
        
        $freeResult = @pg_query($conn, "SELECT iduser FROM userpublic");
        if ($freeResult) {
            while ($row = pg_fetch_assoc($freeResult)) {
                $freeUsers[] = $row['iduser'];
            }
        }
        
        $adminResult = @pg_query($conn, "SELECT userid FROM admin");
        if ($adminResult) {
            while ($row = pg_fetch_assoc($adminResult)) {
                $adminUsers[] = $row['userid'];
            }
        }
        
        $userState = [
            'last_load' => date('Y-m-d H:i:s'),
            'premium_count' => count($premiumUsers),
            'premium_users' => $premiumUsers,
            'free_count' => count($freeUsers),
            'free_users' => $freeUsers,
            'admin_count' => count($adminUsers),
            'admin_users' => $adminUsers
        ];
        @file_put_contents(__DIR__ . '/../../user_state.json', json_encode($userState, JSON_PRETTY_PRINT));
    } else {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>Error al activar premium. Intenta nuevamente.</b>"
        ]);
    }

    $keye_escaped = pg_escape_string($conn, $keye);
    $sql = "DELETE FROM createkey WHERE key='$keye_escaped'";
    pg_query($conn, $sql);
} 
    

      



?>
