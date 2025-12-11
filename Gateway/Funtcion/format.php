<?php

if (!function_exists('getDisplayName')) {
    function getDisplayName($username) {
        if (empty($username)) return "User";
        $clean = str_replace("@", "", trim($username));
        return "@" . $clean;
    }
}

if (!function_exists('formatUserInfo')) {
    function formatUserInfo($userId, $username, $Rank) {
        $displayName = getDisplayName($username);
        return "<a href='tg://user?id=$userId'>$displayName</a> [<code>$Rank</code>]";
    }
}

if (!function_exists('formatCardResult')) {
    function formatCardResult($params) {
        $cc = $params['cc'] ?? '';
        $mes = $params['mes'] ?? '';
        $ano = $params['ano'] ?? '';
        $cvv = $params['cvv'] ?? '';
        $status = $params['status'] ?? 'Unknown';
        $response = $params['response'] ?? '';
        $country = $params['country'] ?? 'Unknown';
        $emoji = $params['emoji'] ?? '';
        $type = $params['type'] ?? 'Unknown';
        $brand = $params['brand'] ?? 'Unknown';
        $scheme = $params['scheme'] ?? 'Unknown';
        $bank = $params['bank'] ?? 'Unknown';
        $tiempo = $params['tiempo'] ?? '0';
        $NameGater = $params['gateway'] ?? 'Gateway';
        $pasarela = $params['pasarela'] ?? $NameGater;
        $userId = $params['userId'] ?? '';
        $username = $params['username'] ?? '';
        $Rank = $params['Rank'] ?? 'User';
        
        $checkedBy = formatCheckedBy($userId, $username, $Rank);
        
        return "<b>[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gate Auth: >_ \$-$pasarela
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Card: <code>$cc|$mes|$ano|$cvv</code> 
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Status: <code>$status</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Response: <code>$response</code>
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Country: <code>$country - $emoji</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Type: <code>$type - $brand - $scheme</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Bank: <code>$bank</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Card Check info: Proxy's: <code>Live ✅</code> 
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Time: <code>$tiempo</code> | Gate: <code>$NameGater</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Checked by: $checkedBy
━━━━━━━━━━━━━━━━</b>";
    }
}

if (!function_exists('formatWaitMessage')) {
    function formatWaitMessage($params) {
        $cc = $params['cc'] ?? '';
        $mes = $params['mes'] ?? '';
        $ano = $params['ano'] ?? '';
        $cvv = $params['cvv'] ?? '';
        $country = $params['country'] ?? 'Unknown';
        $emoji = $params['emoji'] ?? '';
        $type = $params['type'] ?? 'Unknown';
        $brand = $params['brand'] ?? 'Unknown';
        $scheme = $params['scheme'] ?? 'Unknown';
        $bank = $params['bank'] ?? 'Unknown';
        $NameGater = $params['gateway'] ?? 'Gateway';
        $pasarela = $params['pasarela'] ?? $NameGater;
        $userId = $params['userId'] ?? '';
        $username = $params['username'] ?? '';
        $Rank = $params['Rank'] ?? 'User';
        
        $checkedBy = formatCheckedBy($userId, $username, $Rank);
        
        return "<b>[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gate Auth: >_ \$-$pasarela
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Status: <code>WAIT A FEW SECONDS 🟥</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gateway: <code>$NameGater</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Card: <code>$cc|$mes|$ano|$cvv</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Country: <code>$country - $emoji</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Type: <code>$type - $brand - $scheme</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Bank: <code>$bank</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Checked by: $checkedBy
━━━━━━━━━━━━━━━━</b>";
    }
}

if (!function_exists('formatGatewayInfo')) {
    function formatGatewayInfo($NameGater, $pasarela, $format) {
        return "<b>[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gate Auth: >_ \$-Security System ⚠️
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gateway: <code>$NameGater</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Pasarela: <code>$pasarela</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Status: <code>ONLINE! 🟩</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Format: <code>$format</code>
━━━━━━━━━━━━━━━━</b>";
    }
}

if (!function_exists('formatCheckedBy')) {
    function formatCheckedBy($userId, $username, $Rank) {
        $userInfo = getUserRankAndInfo($userId, $username);
        $finalRank = !empty($Rank) && $Rank !== 'User' ? $Rank : $userInfo['rank'];
        $displayUsername = !empty($userInfo['username']) ? $userInfo['username'] : $username;
        $displayName = getDisplayName($displayUsername);
        return "<a href='tg://user?id=$userId'>$displayName</a>[<code>$finalRank</code>]";
    }
}

if (!function_exists('formatOldStyleResult')) {
    function formatOldStyleResult($params) {
        $cc = $params['cc'] ?? '';
        $mes = $params['mes'] ?? '';
        $ano = $params['ano'] ?? '';
        $cvv = $params['cvv'] ?? '';
        $status = $params['status'] ?? 'Unknown';
        $response = $params['response'] ?? '';
        $country = $params['country'] ?? 'Unknown';
        $emoji = $params['emoji'] ?? '';
        $type = $params['type'] ?? 'Unknown';
        $brand = $params['brand'] ?? 'Unknown';
        $scheme = $params['scheme'] ?? 'Unknown';
        $bank = $params['bank'] ?? 'Unknown';
        $tiempo = $params['tiempo'] ?? '0';
        $NameGater = $params['gateway'] ?? 'Gateway';
        $pasarela = $params['pasarela'] ?? $NameGater;
        $userId = $params['userId'] ?? '';
        $username = $params['username'] ?? '';
        $Rank = $params['Rank'] ?? 'User';
        
        $checkedBy = formatCheckedBy($userId, $username, $Rank);
        
        return "<b>[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gate CCN: >_ \$-$pasarela
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Card: <code>$cc|$mes|$ano|$cvv</code> 
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Status: <code>$status</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Response: <code>$response</code>
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Country: <code>$country - $emoji</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Type: <code>$type - $brand - $scheme</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Bank: <code>$bank</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Card Check info: Proxy's: <code>Live ✅</code> 
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Time: <code>$tiempo</code> | Gate: <code>$NameGater</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Checked by: $checkedBy
━━━━━━━━━━━━━━━━</b>";
    }
}

if (!function_exists('formatOldStyleWait')) {
    function formatOldStyleWait($params) {
        $cc = $params['cc'] ?? '';
        $mes = $params['mes'] ?? '';
        $ano = $params['ano'] ?? '';
        $cvv = $params['cvv'] ?? '';
        $country = $params['country'] ?? 'Unknown';
        $emoji = $params['emoji'] ?? '';
        $type = $params['type'] ?? 'Unknown';
        $brand = $params['brand'] ?? 'Unknown';
        $scheme = $params['scheme'] ?? 'Unknown';
        $bank = $params['bank'] ?? 'Unknown';
        $NameGater = $params['gateway'] ?? 'Gateway';
        $pasarela = $params['pasarela'] ?? $NameGater;
        $userId = $params['userId'] ?? '';
        $username = $params['username'] ?? '';
        $Rank = $params['Rank'] ?? 'User';
        
        $checkedBy = formatCheckedBy($userId, $username, $Rank);
        
        return "<b>[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gate Auth: >_ \$-$pasarela
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Status: <code>WAIT A FEW SECONDS 🟥</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gateway: <code>$NameGater</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Card: <code>$cc|$mes|$ano|$cvv</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Country: <code>$country - $emoji</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Type: <code>$type - $brand - $scheme</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Bank: <code>$bank</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Checked by: $checkedBy
━━━━━━━━━━━━━━━━</b>";
    }
}

if (!function_exists('formatOldStyleGatewayInfo')) {
    function formatOldStyleGatewayInfo($NameGater, $pasarela, $format) {
        return "<b>[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gate Auth: >_ \$-Security System ⚠️
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gateway: <code>$NameGater</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Pasarela: <code>$pasarela</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Status: <code>ONLINE! 🟩</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Format: <code>$format</code>
━━━━━━━━━━━━━━━━</b>";
    }
}
