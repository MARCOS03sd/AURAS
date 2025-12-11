<?php
require_once __DIR__ . '/config.php';

function tablesExist($conn) {
    $result = @pg_query($conn, "SELECT COUNT(*) as cnt FROM information_schema.tables WHERE table_schema = 'public' AND table_name IN ('users', 'gater_status', 'contador')");
    if ($result) {
        $row = pg_fetch_assoc($result);
        return ($row['cnt'] >= 3);
    }
    return false;
}

function initializeDatabase() {
    $conn = getDbConnection();
    if (!$conn) {
        error_log("DB Init: Could not connect to database");
        return false;
    }
    
    if (tablesExist($conn)) {
        return true;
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
    
    if (!empty($errors)) {
        error_log("DB Init errors: " . implode(", ", $errors));
        return false;
    }
    
    initializeGates($conn);
    return true;
}

function initializeGates($conn) {
    $check = @pg_query($conn, "SELECT COUNT(*) as cnt FROM gater_status");
    if ($check) {
        $row = pg_fetch_assoc($check);
        if ($row['cnt'] > 0) return;
    }
    
    $gates = [
        'Michilopotzli', 'Recurly', 'Anya', 'AliNova', 'Trvil', 'Morbiut', 'Auth', 'Nova',
        'Auth 2', 'Kroon', 'Lazarus', 'Dreyfus', 'Mons', 'Braintre', 'Citlalli', 'ShBraintre',
        'Mass1', 'Mass2', 'Mass3', 'Paypal', 'Shopify', 'Isola', 'Goblin', 'Poseidón',
        'Yiris', 'Rita', 'Alexa', 'Lytos', 'Samael', 'Kindom', 'Lwvi', 'Telcel', 'Tang',
        'Holger', 'Stranger', 'Queen', 'Adriana', 'Lucky', 'Krispy'
    ];
    
    foreach ($gates as $gate) {
        @pg_query($conn, "INSERT INTO gater_status (gateway, status) VALUES ('$gate', 'ONLINE') ON CONFLICT (gateway) DO NOTHING");
    }
}

function checkDbInitialized() {
    $conn = getDbConnection();
    if (!$conn) {
        return false;
    }
    
    if (tablesExist($conn)) {
        return true;
    }
    
    return initializeDatabase();
}

checkDbInitialized();
?>
