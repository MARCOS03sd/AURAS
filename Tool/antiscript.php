<?php 

$cmd = Command($message ?? '');
$cmdName = strtolower($cmd['command'] ?? '');

error_log("DEBUG antiscript: message='$message' cmdName='$cmdName'");

if ($cmdName == "ge" || $cmdName == "premium" || $cmdName == "listpremium") {
    error_log("DEBUG antiscript: Comando detectado! Ejecutando listpremium...");
    error_log("DEBUG antiscript: userId=$userId, chatId=$chatId");
    is_duro();
    error_log("DEBUG antiscript: Paso is_duro(), ahora consultando DB...");
    
    $conn = getDbConnection();
    $result = @pg_query($conn, "SELECT userid, timedate, apodo FROM prmiumtime ORDER BY timedate DESC");
    
    $mensajeCompleto = "";
    $count = 0;

    if ($result && pg_num_rows($result) > 0) {
        while ($user = pg_fetch_assoc($result)) {
            $timedate = (int)$user['timedate'];
            $userid = $user['userid'];
            $apodo = $user['apodo'] ?? 'Premium';
            $currentTime = time();
            
            if ($timedate > $currentTime) {
                $timeElapsed = $timedate - $currentTime;
                $days = floor($timeElapsed / (60 * 60 * 24));
                $hours = floor(($timeElapsed % (60 * 60 * 24)) / (60 * 60));
                $minutes = floor(($timeElapsed % (60 * 60)) / 60);
                $timeRemaining = "{$days}d {$hours}h {$minutes}m";
                $status = "ACTIVO";
            } else {
                $expirationDate = date('d/m/Y H:i', $timedate);
                $timeRemaining = "Vencio: $expirationDate";
                $status = "EXPIRADO";
            }

            $mensajeCompleto .= "ID: $userid\n";
            $mensajeCompleto .= "Apodo: $apodo\n";
            $mensajeCompleto .= "Estado: $status\n";
            $mensajeCompleto .= "Tiempo: $timeRemaining\n";
            $mensajeCompleto .= "------------------------\n";
            $count++;
        }

        $fileName = '/tmp/premium_users.txt';
        file_put_contents($fileName, "=== USUARIOS PREMIUM ===\nTotal: $count usuarios\n========================\n\n" . $mensajeCompleto);
        
        $bot_key = getenv('TELEGRAM_BOT_TOKEN') ?: getBotToken();
        $api_url = "https://api.telegram.org/bot$bot_key/sendDocument";
        
        $post_fields = [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'document' => new CURLFile(realpath($fileName)),
            'caption' => "Lista de usuarios Premium ($count total)"
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $docResult = curl_exec($ch);
        curl_close($ch);

    } else {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => '<b>No hay usuarios premium registrados.</b>'
        ]);
    }
}



