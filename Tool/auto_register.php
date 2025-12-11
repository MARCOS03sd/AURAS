<?php

if (!function_exists('saveUsersToJson')) {
function saveUsersToJson() {
    $conn = getDbConnection();
    if (!$conn) return;
    
    $dataDir = __DIR__ . '/../data';
    if (!is_dir($dataDir)) {
        @mkdir($dataDir, 0755, true);
    }
    
    $usersResult = @pg_query($conn, "SELECT iduser, username, name FROM userpublic ORDER BY id DESC");
    $usersData = [];
    if ($usersResult) {
        while ($row = pg_fetch_assoc($usersResult)) {
            $usersData[] = [
                'id' => $row['iduser'],
                'username' => $row['username'] ?? '',
                'name' => $row['name'] ?? ''
            ];
        }
    }
    @file_put_contents($dataDir . '/users.json', json_encode($usersData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    $premiumResult = @pg_query($conn, "SELECT userid, apodo, timedate FROM prmiumtime");
    $premiumData = [];
    if ($premiumResult) {
        while ($row = pg_fetch_assoc($premiumResult)) {
            $timedate = isset($row['timedate']) ? (int)$row['timedate'] : 0;
            $premiumData[] = [
                'userid' => $row['userid'],
                'apodo' => $row['apodo'] ?? '',
                'timedate' => $row['timedate'] ?? '',
                'expires' => $timedate > 0 ? date('Y-m-d H:i:s', $timedate) : 'N/A'
            ];
        }
    }
    @file_put_contents($dataDir . '/premium.json', json_encode($premiumData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    $adminResult = @pg_query($conn, "SELECT userid FROM admin");
    $adminData = [];
    if ($adminResult) {
        while ($row = pg_fetch_assoc($adminResult)) {
            $adminData[] = $row['userid'];
        }
    }
    @file_put_contents($dataDir . '/admins.json', json_encode($adminData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
}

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
    
    $needsSave = false;
    
    if ($check_result && pg_num_rows($check_result) > 0) {
        $existing = pg_fetch_assoc($check_result);
        if ($existing['username'] !== $username_with_at || $existing['name'] !== $firstname_escaped) {
            $update_sql = "UPDATE userpublic SET username='$username_with_at', name='$firstname_escaped' WHERE iduser='$userId_escaped'";
            @pg_query($conn, $update_sql);
            $needsSave = true;
        }
    } else {
        $sql = "INSERT INTO userpublic (iduser, username, name) VALUES ('$userId_escaped', '$username_with_at', '$firstname_escaped')";
        if (@pg_query($conn, $sql)) {
            $needsSave = true;
        }
    }
    
    if ($needsSave) {
        saveUsersToJson();
    }
    
    return true;
}
}

if (!function_exists('getUserInfo')) {
function getUserInfo($searchUserId) {
    $conn = getDbConnection();
    if (!$conn) {
        return null;
    }
    
    $searchUserId_escaped = pg_escape_string($conn, $searchUserId);
    $currentTime = time();
    
    $sql = "SELECT u.iduser, u.username, u.name, 
            CASE WHEN a.userid IS NOT NULL THEN 'Admin'
                 WHEN p.userid IS NOT NULL AND CAST(p.timedate AS BIGINT) > $currentTime THEN 'Premium'
                 ELSE 'Free' END as role,
            p.timedate as premium_expires,
            p.apodo,
            p.plan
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
