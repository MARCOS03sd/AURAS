<?php
$message = $message ?? '';
global $Mi_Id;
$ownerIds = array($Mi_Id);

if(strpos($message, "/addadmin")===0 or strpos($message, "!addadmin")===0 or strpos($message, ".addadmin")===0){
    sendaction($chatId, typing); 
    $userIdD = trim(substr($message, 10));
    if (!in_array($gId, $ownerIds)) {
        sendMessage($chatId, $keyboard, "<b>[STOP] Tu no eres un Owner del bot</b>.");
        exit();
    }
    if (empty($userIdD)) {
        reply_to($chatId, $message_id, $keyboard, "<b>[WARNING] No se esta detectando el id para añadir al admin.</b>");
        exit();
    }

    $conn = getDbConnection();
    if (!$conn) {
        reply_to($chatId, $message_id, $keyboard, "<b>[ERROR] Error de conexión a la base de datos.</b>");
        exit();
    }
    
    $userIdD_escaped = pg_escape_string($conn, $userIdD);
    
    $check_sql = "SELECT COUNT(*) as cnt FROM admin WHERE userid = '$userIdD_escaped'";
    $check_result = @pg_query($conn, $check_sql);
    
    if ($check_result) {
        $row = pg_fetch_assoc($check_result);
        if ($row && $row['cnt'] > 0) {
            reply_to($chatId, $message_id, $keyboard, "<b>Ya existe ese User en la BD Admin.</b>");
            exit();
        }
    }
    
    $sql = "INSERT INTO admin (userid) VALUES ('$userIdD_escaped')";
    $query_result = pg_query($conn, $sql);
    
    if ($query_result) {
        $result = "<b>[CORRECT] El Usuario: <code>$userIdD</code> ya se Actualizo a Admin correctamente.</b>";
    } else {
        $error = pg_last_error($conn);
        error_log("Error adding admin: $error");
        $result = "<b>[ERROR] No se pudo agregar el admin. Intenta de nuevo.</b>";
    }
    reply_to($chatId, $message_id, $keyboard, $result);
    exit();
}


if(strpos($message, "/ban")===0 or strpos($message, "!ban")===0 or strpos($message, ".ban")===0){
    sendaction($chatId, typing); 
    is_duro();
    $userId = trim(substr($message, 4));
    if (empty($userId)) {
        reply_to($chatId, $message_id, $keyboard, "<b>[WARNING] No se esta detectando el id para Banear.</b>");
        exit();
    }
    
    $conn = getDbConnection();
    if (!$conn) {
        reply_to($chatId, $message_id, $keyboard, "<b>[ERROR] Error de conexión a la base de datos.</b>");
        exit();
    }
    
    $userId_escaped = pg_escape_string($conn, $userId);
    
    $check_sql = "SELECT COUNT(*) as cnt FROM ban WHERE iduser = '$userId_escaped'";
    $check_result = @pg_query($conn, $check_sql);
    
    if ($check_result) {
        $row = pg_fetch_assoc($check_result);
        if ($row && $row['cnt'] > 0) {
            reply_to($chatId, $message_id, $keyboard, "<b>Este User ya esta Baneado.</b>");
            exit();
        }
    }
    
    $sql = "INSERT INTO ban (iduser) VALUES ('$userId_escaped')";
    $query_result = pg_query($conn, $sql);
    
    if ($query_result) {
        $result = "<b>[CORRECT] El Usuario: <code>$userId</code> ha sido Baneado del bot.</b>";
    } else {
        $error = pg_last_error($conn);
        error_log("Error banning user: $error");
        $result = "<b>[ERROR] No se pudo banear al usuario. Intenta de nuevo.</b>";
    }
    reply_to($chatId, $message_id, $keyboard, $result);
    exit();
}

if(strpos($message, "/unadmin")===0 or strpos($message, "!unadmin")===0 or strpos($message, ".unadmin")===0){
    sendaction($chatId, typing); 
    if (!in_array($gId, $ownerIds)) {
        sendMessage($chatId, $keyboard, "<b>[STOP] Tu no eres un Owner del bot</b>.");
        exit();
    }
    $userId = trim(substr($message, 9));
    if (empty($userId)) {
        reply_to($chatId, $message_id, $keyboard, "<b>[WARNING] No se esta detectando el id para eliminar de la sección Admin.</b>");
        exit();
    }
    
    $conn = getDbConnection();
    if (!$conn) {
        reply_to($chatId, $message_id, $keyboard, "<b>[ERROR] Error de conexión a la base de datos.</b>");
        exit();
    }
    
    $userId_escaped = pg_escape_string($conn, $userId);
    
    $check_sql = "SELECT COUNT(*) as cnt FROM admin WHERE userid = '$userId_escaped'";
    $check_result = @pg_query($conn, $check_sql);
    
    if ($check_result) {
        $row = pg_fetch_assoc($check_result);
        if (!$row || $row['cnt'] == 0) {
            reply_to($chatId, $message_id, $keyboard, "<b>No existe en esta BD Admin.</b>");
            exit();
        }
    }
    
    $sql = "DELETE FROM admin WHERE userid = '$userId_escaped'";
    $query_result = pg_query($conn, $sql);
    
    if ($query_result && pg_affected_rows($query_result) > 0) {
        $result = "<b>[CORRECT] El Usuario: <code>$userId</code> ha sido eliminado de la sección Admin.</b>";
    } else {
        $error = pg_last_error($conn);
        error_log("Error removing admin: $error");
        $result = "<b>[ERROR] No se pudo eliminar el admin. Intenta de nuevo.</b>";
    }
    reply_to($chatId, $message_id, $keyboard, $result);
    exit();
}

if(strpos($message, "/unban")===0 or strpos($message, "!unban")===0 or strpos($message, ".unban")===0){
    sendaction($chatId, typing); 
    is_duro();
    $userId = trim(substr($message, 7));
    if (empty($userId)) {
        reply_to($chatId, $message_id, $keyboard, "<b>[WARNING] No se esta detectando el id para desbanear.</b>");
        exit();
    }
    
    $conn = getDbConnection();
    if (!$conn) {
        reply_to($chatId, $message_id, $keyboard, "<b>[ERROR] Error de conexión a la base de datos.</b>");
        exit();
    }
    
    $userId_escaped = pg_escape_string($conn, $userId);
    
    $check_sql = "SELECT COUNT(*) as cnt FROM ban WHERE iduser = '$userId_escaped'";
    $check_result = @pg_query($conn, $check_sql);
    
    if ($check_result) {
        $row = pg_fetch_assoc($check_result);
        if (!$row || $row['cnt'] == 0) {
            reply_to($chatId, $message_id, $keyboard, "<b>No existe en esta BD Ban.</b>");
            exit();
        }
    }
    
    $sql = "DELETE FROM ban WHERE iduser = '$userId_escaped'";
    $query_result = pg_query($conn, $sql);
    
    if ($query_result && pg_affected_rows($query_result) > 0) {
        $result = "<b>[CORRECT] El Usuario: <code>$userId</code> ha sido Desbaneado.</b>";
    } else {
        $error = pg_last_error($conn);
        error_log("Error unbanning user: $error");
        $result = "<b>[ERROR] No se pudo desbanear. Intenta de nuevo.</b>";
    }
    reply_to($chatId, $message_id, $keyboard, $result);
    exit();
}

?>
