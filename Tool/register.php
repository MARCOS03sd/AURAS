<?php
if(strpos($message, '!register') === 0 or strpos($message, '/register') === 0 or strpos($message, '.register') === 0){
    sendaction($chatId, typing);
    $roles = getDbConnection();
    
    if (!$roles) {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>Error de conexion a la base de datos</b>"
        ]);
        die();
    }
    
    if (veritimepremium($userId)) {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>Ya te encuentras registrado 🟩</b>"
        ]);  
        die();
    }
    
    $userId_escaped = pg_escape_string($roles, $userId);
    $check_sql = "SELECT COUNT(*) as cnt FROM userpublic WHERE iduser='$userId_escaped'";
    $check_result = pg_query($roles, $check_sql);
    
    if ($check_result) {
        $check_row = pg_fetch_assoc($check_result);
        if ($check_row && $check_row['cnt'] > 0) {
            bot('sendMessage', [
                'chat_id' => $chatId,
                'reply_to_message_id' => $message_id,
                'parse_mode' => 'HTML',
                'text' => "<b>Ya te encuentras registrado 🟩</b>"
            ]);
            die();
        }
    }
    
    $username_escaped = pg_escape_string($roles, $username ?? '');
    $firstname_escaped = pg_escape_string($roles, $firstname ?? '');
    $username_with_at = '@' . $username_escaped;
    $sql = "INSERT INTO userpublic (iduser, username, name) VALUES ('$userId_escaped', '$username_with_at', '$firstname_escaped')";
    
    if (pg_query($roles, $sql)) {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>Registro completo! 🟩</b>"
        ]);
    } else {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>Error en el registro, intenta nuevamente</b>"
        ]);
    }
}
