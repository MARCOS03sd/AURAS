<?php
global $userId, $username, $firstname, $chatId, $message, $roles;

function autoRegisterUser() {
    global $userId, $username, $firstname, $roles;
    
    if (empty($userId)) {
        return false;
    }
    
    $conn = getDbConnection();
    if (!$conn) {
        return false;
    }
    
    if (veritimepremium($userId)) {
        return true;
    }
    
    if (verifiAdmin($userId)) {
        return true;
    }
    
    $userId_escaped = pg_escape_string($conn, $userId);
    $check_sql = "SELECT COUNT(*) as cnt FROM userpublic WHERE iduser='$userId_escaped'";
    $check_result = @pg_query($conn, $check_sql);
    
    if ($check_result) {
        $check_row = pg_fetch_assoc($check_result);
        if ($check_row && $check_row['cnt'] > 0) {
            return true;
        }
    }
    
    $username_escaped = pg_escape_string($conn, $username ?? '');
    $firstname_escaped = pg_escape_string($conn, $firstname ?? '');
    $username_with_at = '@' . $username_escaped;
    
    $sql = "INSERT INTO userpublic (iduser, username, name) VALUES ('$userId_escaped', '$username_with_at', '$firstname_escaped')";
    
    if (@pg_query($conn, $sql)) {
        return true;
    }
    
    return false;
}

if (!empty($userId) && !empty($message)) {
    autoRegisterUser();
}
