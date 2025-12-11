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
        // Actualizar user_state.json automaticamente
        updateUserState($roles);
        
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

function updateUserState($conn) {
    $currentTime = time();
    $premiumUsers = [];
    $freeUsers = [];
    $adminUsers = [];
    
    // Premium users
    $premiumResult = @pg_query($conn, "SELECT userid FROM prmiumtime WHERE CAST(timedate AS BIGINT) > $currentTime");
    if ($premiumResult) {
        while ($row = pg_fetch_assoc($premiumResult)) {
            $premiumUsers[] = $row['userid'];
        }
    }
    
    // Free users
    $freeResult = @pg_query($conn, "SELECT iduser FROM userpublic");
    if ($freeResult) {
        while ($row = pg_fetch_assoc($freeResult)) {
            $freeUsers[] = $row['iduser'];
        }
    }
    
    // Admin users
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
    
    @file_put_contents(__DIR__ . '/../user_state.json', json_encode($userState, JSON_PRETTY_PRINT));
}
