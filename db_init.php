<?php
require_once __DIR__ . '/config.php';

function initializeDatabase() {
    $conn = getDbConnection();
    if (!$conn) {
        error_log("DB Init: Could not connect to database");
        return false;
    }
    
    $tables = [
        "CREATE TABLE IF NOT EXISTS users (
            id SERIAL PRIMARY KEY,
            iduser BIGINT NOT NULL UNIQUE,
            username VARCHAR(100),
            firstname VARCHAR(100),
            sk_live TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS prmiumtime (
            id SERIAL PRIMARY KEY,
            userid BIGINT NOT NULL UNIQUE,
            timedate VARCHAR(50) NOT NULL,
            apodo VARCHAR(100) DEFAULT 'Premium',
            antispma INTEGER DEFAULT 20,
            idioma VARCHAR(10) DEFAULT 'es',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS gater_status (
            id SERIAL PRIMARY KEY,
            gateway VARCHAR(100) NOT NULL UNIQUE,
            status VARCHAR(20) DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS contador (
            id SERIAL PRIMARY KEY,
            gateway VARCHAR(100) NOT NULL UNIQUE,
            utlz INTEGER DEFAULT 0,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS antispam (
            id SERIAL PRIMARY KEY,
            userid BIGINT NOT NULL UNIQUE,
            last_checked_on BIGINT,
            anti_spam_timer INTEGER DEFAULT 5
        )",
        
        "CREATE TABLE IF NOT EXISTS antispampremiun (
            id SERIAL PRIMARY KEY,
            userid BIGINT NOT NULL UNIQUE,
            last_checked_on BIGINT,
            anti_spam_timer INTEGER DEFAULT 2
        )",
        
        "CREATE TABLE IF NOT EXISTS grupos (
            id SERIAL PRIMARY KEY,
            groupid BIGINT NOT NULL UNIQUE,
            groupname VARCHAR(255),
            timedate VARCHAR(50),
            status VARCHAR(20) DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS admin (
            id SERIAL PRIMARY KEY,
            userid BIGINT NOT NULL UNIQUE,
            username VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS amx_cookie (
            id SERIAL PRIMARY KEY,
            userid BIGINT NOT NULL UNIQUE,
            cookie TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS gruoptime (
            id SERIAL PRIMARY KEY,
            groupid BIGINT NOT NULL UNIQUE,
            timedate BIGINT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS bins (
            id SERIAL PRIMARY KEY,
            bin VARCHAR(10) NOT NULL UNIQUE,
            brand VARCHAR(50),
            country VARCHAR(50),
            bank VARCHAR(100)
        )"
    ];
    
    $errors = [];
    foreach ($tables as $sql) {
        $result = @pg_query($conn, $sql);
        if (!$result) {
            $errors[] = pg_last_error($conn);
        }
    }
    
    if (empty($errors)) {
        return true;
    }
    
    error_log("DB Init errors: " . implode(", ", $errors));
    return false;
}

function checkDbInitialized() {
    $initFile = __DIR__ . '/.db_initialized';
    
    if (file_exists($initFile)) {
        $initTime = filemtime($initFile);
        if (time() - $initTime < 86400) {
            return true;
        }
    }
    
    $result = initializeDatabase();
    if ($result) {
        file_put_contents($initFile, date('Y-m-d H:i:s'));
    }
    return $result;
}
?>
