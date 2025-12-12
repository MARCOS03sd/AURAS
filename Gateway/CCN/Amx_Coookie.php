<?php
$message = $message ?? '';
list($cmd) = explode(" ", $message);
if ($cmd == "/mxc" || $cmd == ".mxc" || $cmd == "!mxc") {
    $cookie = (substr($message, 4));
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
                'text' => "<b>IT WAS SUCCESSFULLY UPDATED</b>"
            ]);
        } else {
            echo 'no se actualizó';
        }
    } else {
        $sql = "INSERT INTO Amx_cookie(userid, cookie) VALUES ('$gId_escaped', '$cookie')";
        $result = @pg_query($roles, $sql);
        if ($result) {
            bot('sendMessage', [
                'chat_id' => $chatId,
                'reply_to_message_id' => $message_id,
                'parse_mode' => 'HTML',
                'text' => "<b>COMPLETE COOKIE REGISTRATION</b>"
            ]);
        }
    }
}
