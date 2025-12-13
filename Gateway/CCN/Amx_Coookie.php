<?php
$message = $message ?? '';
$roles = $roles ?? null;
$gId = $gId ?? '';
$chatId = $chatId ?? '';
$message_id = $message_id ?? '';
$userId = $userId ?? '';

list($cmd) = explode(" ", $message);
if ($cmd == "/mxc" || $cmd == ".mxc" || $cmd == "!mxc") {
    $cookie = trim(substr($message, 4));
    
    if (empty($cookie)) {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>⚠️ Uso: /mxc [cookie]</b>\n\nEjemplo:\n<code>/mxc tu_cookie_aqui</code>"
        ]);
        die();
    }
    
    if (!$roles) {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>❌ Error de conexión a la base de datos</b>"
        ]);
        die();
    }
    
    $cookie = pg_escape_string($roles, $cookie);
    $gId_escaped = pg_escape_string($roles, $gId);

    $disponible = verificarDisponible($roles, $gId);

    if ($disponible == 1) {
        $sql = "UPDATE Amx_cookie SET cookie='$cookie' WHERE userid='$gId_escaped';";
        $result = @pg_query($roles, $sql);
        if ($result) {
            bot('sendMessage', [
                'chat_id' => $chatId,
                'reply_to_message_id' => $message_id,
                'parse_mode' => 'HTML',
                'text' => "<b>✅ COOKIE ACTUALIZADA EXITOSAMENTE</b>"
            ]);
        } else {
            bot('sendMessage', [
                'chat_id' => $chatId,
                'reply_to_message_id' => $message_id,
                'parse_mode' => 'HTML',
                'text' => "<b>❌ Error al actualizar la cookie</b>"
            ]);
        }
    } else {
        $sql = "INSERT INTO Amx_cookie(userid, cookie) VALUES ('$gId_escaped', '$cookie')";
        $result = @pg_query($roles, $sql);
        if ($result) {
            bot('sendMessage', [
                'chat_id' => $chatId,
                'reply_to_message_id' => $message_id,
                'parse_mode' => 'HTML',
                'text' => "<b>✅ COOKIE REGISTRADA EXITOSAMENTE</b>"
            ]);
        } else {
            bot('sendMessage', [
                'chat_id' => $chatId,
                'reply_to_message_id' => $message_id,
                'parse_mode' => 'HTML',
                'text' => "<b>❌ Error al registrar la cookie</b>"
            ]);
        }
    }
}
