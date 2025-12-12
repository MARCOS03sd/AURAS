<?php
$message = $message ?? '';

date_default_timezone_set('America/Bogota');

$cmd = Command($message);

if (strtolower($cmd['command']) == "padd") {  
    $data = $cmd['data'];
 
    global $Mi_Id;
    if (!isOwner($userId)){
        die();
    }
    
    $args = explode("|", $data);
    $userID = isset($args[0]) ? trim($args[0]) : '';
    $planOrTime = isset($args[1]) ? strtoupper(trim($args[1])) : '';
    
    $plans = [
        'STUDENT' => ['days' => 17, 'name' => 'Student', 'price' => '$4 USD'],
        'PERSONAL' => ['days' => 30, 'name' => 'Personal', 'price' => '$7 USD'],
        'BUSINESS' => ['days' => 34, 'name' => 'Business', 'price' => '$8 USD']
    ];
    
    $plan = 'Custom';
    $timer = $planOrTime;
    
    if (isset($plans[$planOrTime])) {
        $plan = $plans[$planOrTime]['name'];
        $timer = $plans[$planOrTime]['days'] . 'd';
        $timerunix = add_days(time(), $timer);
    } elseif(stripos($timer, 'm') !== false) {
        $timerunix = add_minutes(time(), $timer);
    } elseif(stripos($timer, 'd') !== false) {
        $timerunix = add_days(time(), $timer);
    } else {
        reply_to($chatId, $message_id, $keyboard, "<b>[ERROR] Formato invalido. Usa: /padd ID|PLAN o /padd ID|30d

Planes disponibles:
- STUDENT (17 dias - \$4 USD)
- PERSONAL (30 dias - \$7 USD)
- BUSINESS (34 dias - \$8 USD)

Ejemplo: /padd 123456789|STUDENT</b>");
        die();
    }
    
    $DateAndTime = date('d-m-Y h:i:s', $timerunix);
    
    if (empty($userID)) {
        reply_to($chatId, $message_id, $keyboard, "<b> - [WARNING] No se esta detectando el id para añadir al usuario premium.</b>");
        die();
    }
    
    $conn = getDbConnection();
    $userID_escaped = pg_escape_string($conn, $userID);
    $plan_escaped = pg_escape_string($conn, $plan);
    
    $checkSql = "SELECT userid FROM prmiumtime WHERE userid = '$userID_escaped'";
    $checkResult = @pg_query($conn, $checkSql);
    
    if ($checkResult && pg_num_rows($checkResult) > 0) {
        $sql = "UPDATE prmiumtime SET timedate = '$timerunix', plan = '$plan_escaped', apodo = 'Premium' WHERE userid = '$userID_escaped'";
    } else {
        $sql = "INSERT INTO prmiumtime (userid, timedate, apodo, antispma, idioma, plan) VALUES ('$userID_escaped', '$timerunix', 'Premium', 15, 'en', '$plan_escaped')";
    }
    
    if(pg_query($conn, $sql)){
        $timeRemaining = $timerunix - time();
        $days = floor($timeRemaining / 86400);
        $hours = floor(($timeRemaining % 86400) / 3600);
        
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>✅ Premium Activado Correctamente

↯ UserID: <code>$userID</code>
📋 Plan: $plan
🝂 Status: Premium
🝂 AntiSpam: 15s
📅 Expira: <code>$DateAndTime</code>
⏳ Tiempo restante: {$days}d {$hours}h</b>"
        ]);

        $claim = clean($userID);
        bot('sendMessage', [
            'chat_id' => "$claim",
            'parse_mode' => 'HTML',
            'text' => "<b>🎉 Tu cuenta fue activada como Premium!

📋 Plan: $plan
📅 Expira: $DateAndTime
⏳ Tiempo: {$days} dias

Usa /me para ver tu informacion.</b>"
        ]);
        
        bot('sendMessage', [
            'chat_id' => '-1001963171571',
            'parse_mode' => 'HTML',
            'text' => "<b>🝂 Nueva activacion Premium
━━━━━━━━━━━━━━━━
👤 UserId: <code>$userID</code>
📋 Plan: $plan
📅 Expira: <code>$DateAndTime</code></b>"
        ]);
    } else {
        $error = pg_last_error($conn);
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>❌ Error al activar premium. Error: $error</b>"
        ]);
    }
}

if (strtolower($cmd['command']) == "premove" || strtolower($cmd['command']) == "pdel") {  
    $data = $cmd['data'];
 
    global $Mi_Id;
    if (!isOwner($userId)){
        die();
    }
    
    $userID = trim($data);
    
    if (empty($userID)) {
        reply_to($chatId, $message_id, $keyboard, "<b>[WARNING] Uso: /premove ID_USUARIO</b>");
        die();
    }
    
    $conn = getDbConnection();
    $userID_escaped = pg_escape_string($conn, $userID);
    
    $sql = "DELETE FROM prmiumtime WHERE userid = '$userID_escaped'";
    $result = pg_query($conn, $sql);
    
    if ($result && pg_affected_rows($result) > 0) {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>✅ Premium removido para el usuario: <code>$userID</code></b>"
        ]);
    } else {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>❌ El usuario <code>$userID</code> no tiene premium activo.</b>"
        ]);
    }
}

?>
