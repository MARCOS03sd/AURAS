<?php
global $message, $chatId, $message_id, $keyboard, $roles;

if(cmd($message, "alluser")){
    is_duro();
    
    $conn = getDbConnection();
    if (!$conn) {
        reply_to($chatId, $message_id, $keyboard, "<b>Error de conexion a la base de datos</b>");
        die();
    }
    
    $userFree = 0;
    $result = @pg_query($conn, "SELECT COUNT(*) as cnt FROM userpublic");
    if ($result) {
        $row = pg_fetch_assoc($result);
        $userFree = $row['cnt'] ?? 0;
    }
    
    $UserPremium = 0;
    $result = @pg_query($conn, "SELECT COUNT(*) as cnt FROM prmiumtime");
    if ($result) {
        $row = pg_fetch_assoc($result);
        $UserPremium = $row['cnt'] ?? 0;
    }
    
    $admin = 0;
    $result = @pg_query($conn, "SELECT COUNT(*) as cnt FROM admin");
    if ($result) {
        $row = pg_fetch_assoc($result);
        $admin = $row['cnt'] ?? 0;
    }
    
    $keygener = 0;
    $result = @pg_query($conn, "SELECT COUNT(*) as cnt FROM GenKey");
    if ($result) {
        $row = pg_fetch_assoc($result);
        $keygener = $row['cnt'] ?? 0;
    }
    
    $grupop = 0;
    $result = @pg_query($conn, "SELECT COUNT(*) as cnt FROM gruoptime");
    if ($result) {
        $row = pg_fetch_assoc($result);
        $grupop = $row['cnt'] ?? 0;
    }
    
    $banuser = 0;
    $result = @pg_query($conn, "SELECT COUNT(*) as cnt FROM ban");
    if ($result) {
        $row = pg_fetch_assoc($result);
        $banuser = $row['cnt'] ?? 0;
    }

    $Total = $userFree + $UserPremium;
    $text = "<b>Usuarios Registrados: <code>$Total</code>
Usuarios Free User: <code>$userFree</code>
Usuarios Premiun: <code>$UserPremium</code>
Usuarios User Ban: <code>$banuser</code>
Admin: <code>$admin</code>
Key Generadas : <code>$keygener</code>
Grupos Registrado : <code>$grupop</code></b>";

    bot('sendmessage', [
        'chat_id' => $chatId,
        'reply_to_message_id' => $message_id,
        'text' => $text,
        'parse_mode' => 'HTML'
    ]);
}
