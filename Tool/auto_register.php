<?php

if (!function_exists('autoRegisterUser')) {
function autoRegisterUser() {
    global $userId, $username, $firstname;
    
    if (empty($userId)) {
        return false;
    }
    
    $conn = getDbConnection();
    if (!$conn) {
        return false;
    }
    
    $userId_escaped = pg_escape_string($conn, $userId);
    $username_escaped = pg_escape_string($conn, $username ?? '');
    $firstname_escaped = pg_escape_string($conn, $firstname ?? '');
    $username_with_at = '@' . $username_escaped;
    
    $check_sql = "SELECT iduser, username, name FROM userpublic WHERE iduser='$userId_escaped'";
    $check_result = @pg_query($conn, $check_sql);
    
    if ($check_result && pg_num_rows($check_result) > 0) {
        $existing = pg_fetch_assoc($check_result);
        if ($existing['username'] !== $username_with_at || $existing['name'] !== $firstname_escaped) {
            $update_sql = "UPDATE userpublic SET username='$username_with_at', name='$firstname_escaped' WHERE iduser='$userId_escaped'";
            @pg_query($conn, $update_sql);
        }
        return true;
    }
    
    $sql = "INSERT INTO userpublic (iduser, username, name) VALUES ('$userId_escaped', '$username_with_at', '$firstname_escaped')";
    
    if (@pg_query($conn, $sql)) {
        return true;
    }
    
    return false;
}
}

if (!function_exists('getUserInfo')) {
function getUserInfo($searchUserId) {
    $conn = getDbConnection();
    if (!$conn) {
        return null;
    }
    
    $searchUserId_escaped = pg_escape_string($conn, $searchUserId);
    
    $sql = "SELECT u.iduser, u.username, u.name, 
            CASE WHEN p.userid IS NOT NULL THEN 'Premium' 
                 WHEN a.userid IS NOT NULL THEN 'Admin'
                 ELSE 'Free' END as role,
            p.timedate as premium_expires,
            p.apodo
            FROM userpublic u 
            LEFT JOIN prmiumtime p ON u.iduser = p.userid 
            LEFT JOIN admin a ON u.iduser = a.userid
            WHERE u.iduser='$searchUserId_escaped'";
    
    $result = @pg_query($conn, $sql);
    
    if ($result && pg_num_rows($result) > 0) {
        return pg_fetch_assoc($result);
    }
    
    return null;
}
}

if (!function_exists('findUserByUsername')) {
function findUserByUsername($searchUsername) {
    $conn = getDbConnection();
    if (!$conn) {
        return null;
    }
    
    $searchUsername = ltrim($searchUsername, '@');
    $searchUsername_escaped = pg_escape_string($conn, '@' . $searchUsername);
    
    $sql = "SELECT iduser, username, name FROM userpublic WHERE LOWER(username) = LOWER('$searchUsername_escaped')";
    $result = @pg_query($conn, $sql);
    
    if ($result && pg_num_rows($result) > 0) {
        return pg_fetch_assoc($result);
    }
    
    return null;
}
}
