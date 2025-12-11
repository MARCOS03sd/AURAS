<?php
global $message, $chatId, $message_id, $keyboard, $userId, $roles, $Mi_Id, $gId;

function getDefaultTemplates() {
    return [
        'approved' => "<b>[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gate Auth: >_ \$- {gateway_name}
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Card: <code>{card}</code> 
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Status: <code>APPROVED ✅</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Response: <code>{response}</code>
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Country: <code>{country}</code> {emoji}
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Type: <code>{type}</code> - {brand} - {scheme}
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Bank: <code>{bank}</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Time: <code>{time}</code> | Gate: <code>{gateway_name}</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Checked by: <a href='tg://user?id={user_id}'>{username}</a>[<code>{rank}</code>]
━━━━━━━━━━━━━━━━</b>",
        
        'declined' => "<b>[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gate Auth: >_ \$- {gateway_name}
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Card: <code>{card}</code> 
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Status: <code>DECLINED ❌</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Response: <code>{response}</code>
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Country: <code>{country}</code> {emoji}
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Type: <code>{type}</code> - {brand} - {scheme}
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Bank: <code>{bank}</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Time: <code>{time}</code> | Gate: <code>{gateway_name}</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Checked by: <a href='tg://user?id={user_id}'>{username}</a>[<code>{rank}</code>]
━━━━━━━━━━━━━━━━</b>",
        
        'waiting' => "<b>[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gate Auth: >_ \$- {gateway_name}
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Status: <code>WAIT A FEW SECONDS 🟥</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Gateway: <code>{gateway_name}</code>
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Card: <code>{card}</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Country: <code>{country}</code> {emoji}
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Type: <code>{type}</code> - {brand} - {scheme}
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Bank: <code>{bank}</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/JRUMACHK_BOT/35'>ϟ</a>] Checked by: <a href='tg://user?id={user_id}'>{username}</a>[<code>{rank}</code>]
━━━━━━━━━━━━━━━━</b>"
    ];
}

function getTemplate($type = 'approved') {
    $conn = getDbConnection();
    if (!$conn) {
        $templates = getDefaultTemplates();
        return $templates[$type] ?? $templates['approved'];
    }
    
    $type_escaped = pg_escape_string($conn, $type);
    $sql = "SELECT template_content FROM bot_templates WHERE template_name = '$type_escaped'";
    $result = @pg_query($conn, $sql);
    
    if ($result && pg_num_rows($result) > 0) {
        $row = pg_fetch_assoc($result);
        return $row['template_content'];
    }
    
    $templates = getDefaultTemplates();
    return $templates[$type] ?? $templates['approved'];
}

function setTemplate($type, $content) {
    $conn = getDbConnection();
    if (!$conn) {
        return false;
    }
    
    $type_escaped = pg_escape_string($conn, $type);
    $content_escaped = pg_escape_string($conn, $content);
    
    $check_sql = "SELECT COUNT(*) as cnt FROM bot_templates WHERE template_name = '$type_escaped'";
    $check_result = @pg_query($conn, $check_sql);
    
    if ($check_result) {
        $row = pg_fetch_assoc($check_result);
        if ($row && $row['cnt'] > 0) {
            $sql = "UPDATE bot_templates SET template_content = '$content_escaped', updated_at = NOW() WHERE template_name = '$type_escaped'";
        } else {
            $sql = "INSERT INTO bot_templates (template_name, template_content) VALUES ('$type_escaped', '$content_escaped')";
        }
        return @pg_query($conn, $sql) !== false;
    }
    
    return false;
}

function renderTemplate($type, $data) {
    $template = getTemplate($type);
    
    $placeholders = [
        '{gateway_name}' => $data['gateway_name'] ?? '',
        '{card}' => $data['card'] ?? '',
        '{response}' => $data['response'] ?? '',
        '{country}' => $data['country'] ?? '',
        '{emoji}' => $data['emoji'] ?? '',
        '{type}' => $data['type'] ?? '',
        '{brand}' => $data['brand'] ?? '',
        '{scheme}' => $data['scheme'] ?? '',
        '{bank}' => $data['bank'] ?? '',
        '{time}' => $data['time'] ?? '',
        '{user_id}' => $data['user_id'] ?? '',
        '{username}' => $data['username'] ?? '',
        '{rank}' => $data['rank'] ?? ''
    ];
    
    return str_replace(array_keys($placeholders), array_values($placeholders), $template);
}

if(strpos($message, "/settemplate") === 0 || strpos($message, "!settemplate") === 0){
    global $gId, $r_msg;
    $ownerIds = array($Mi_Id);
    
    if (!in_array($gId, $ownerIds) && $gId != $Mi_Id) {
        reply_to($chatId, $message_id, $keyboard, "<b>[STOP] Solo el Owner puede configurar templates</b>");
        die();
    }
    
    $parts = explode(" ", $message, 2);
    $templateType = isset($parts[1]) ? trim($parts[1]) : '';
    
    if (empty($templateType) || !in_array($templateType, ['approved', 'declined', 'waiting'])) {
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>[TEMPLATES] Configura los templates de respuesta</b>

<b>Uso:</b> Responde a un mensaje con el nuevo template usando:
<code>/settemplate approved</code>
<code>/settemplate declined</code>
<code>/settemplate waiting</code>

<b>Variables disponibles:</b>
<code>{gateway_name}</code> - Nombre del gateway
<code>{card}</code> - Tarjeta
<code>{response}</code> - Respuesta
<code>{country}</code> - País
<code>{emoji}</code> - Bandera
<code>{type}</code> - Tipo
<code>{brand}</code> - Marca
<code>{scheme}</code> - Esquema
<code>{bank}</code> - Banco
<code>{time}</code> - Tiempo
<code>{user_id}</code> - ID del usuario
<code>{username}</code> - Username
<code>{rank}</code> - Rango"
        ]);
        die();
    }
    
    if (empty($r_msg)) {
        reply_to($chatId, $message_id, $keyboard, "<b>[ERROR] Debes responder a un mensaje con el nuevo template</b>");
        die();
    }
    
    if (setTemplate($templateType, $r_msg)) {
        reply_to($chatId, $message_id, $keyboard, "<b>[OK] Template '$templateType' actualizado correctamente</b>");
    } else {
        reply_to($chatId, $message_id, $keyboard, "<b>[ERROR] No se pudo guardar el template</b>");
    }
}

if(strpos($message, "/viewtemplates") === 0 || strpos($message, "!viewtemplates") === 0){
    global $gId;
    $ownerIds = array($Mi_Id);
    
    if (!in_array($gId, $ownerIds) && $gId != $Mi_Id && !verifiAdmin($gId)) {
        reply_to($chatId, $message_id, $keyboard, "<b>[STOP] No tienes permiso</b>");
        die();
    }
    
    $approvedTemplate = getTemplate('approved');
    $declinedTemplate = getTemplate('declined');
    $waitingTemplate = getTemplate('waiting');
    
    bot('sendMessage', [
        'chat_id' => $chatId,
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'HTML',
        'text' => "<b>[TEMPLATES ACTUALES]</b>

<b>Approved:</b> Template configurado
<b>Declined:</b> Template configurado  
<b>Waiting:</b> Template configurado

<b>Para ver un template completo usa:</b>
<code>/showtemplate approved</code>
<code>/showtemplate declined</code>
<code>/showtemplate waiting</code>"
    ]);
}

if(strpos($message, "/showtemplate") === 0 || strpos($message, "!showtemplate") === 0){
    global $gId;
    $ownerIds = array($Mi_Id);
    
    if (!in_array($gId, $ownerIds) && $gId != $Mi_Id && !verifiAdmin($gId)) {
        reply_to($chatId, $message_id, $keyboard, "<b>[STOP] No tienes permiso</b>");
        die();
    }
    
    $parts = explode(" ", $message, 2);
    $templateType = isset($parts[1]) ? trim($parts[1]) : 'approved';
    
    if (!in_array($templateType, ['approved', 'declined', 'waiting'])) {
        $templateType = 'approved';
    }
    
    $template = getTemplate($templateType);
    
    bot('sendMessage', [
        'chat_id' => $chatId,
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'HTML',
        'text' => "<b>[TEMPLATE: $templateType]</b>\n\n<code>" . htmlspecialchars($template) . "</code>"
    ]);
}

if(strpos($message, "/resettemplate") === 0 || strpos($message, "!resettemplate") === 0){
    global $gId;
    $ownerIds = array($Mi_Id);
    
    if (!in_array($gId, $ownerIds) && $gId != $Mi_Id) {
        reply_to($chatId, $message_id, $keyboard, "<b>[STOP] Solo el Owner puede resetear templates</b>");
        die();
    }
    
    $parts = explode(" ", $message, 2);
    $templateType = isset($parts[1]) ? trim($parts[1]) : '';
    
    if (empty($templateType) || !in_array($templateType, ['approved', 'declined', 'waiting'])) {
        reply_to($chatId, $message_id, $keyboard, "<b>[ERROR] Especifica el tipo: approved, declined, waiting</b>");
        die();
    }
    
    $conn = getDbConnection();
    if ($conn) {
        $type_escaped = pg_escape_string($conn, $templateType);
        $sql = "DELETE FROM bot_templates WHERE template_name = '$type_escaped'";
        @pg_query($conn, $sql);
    }
    
    reply_to($chatId, $message_id, $keyboard, "<b>[OK] Template '$templateType' reseteado al valor por defecto</b>");
}
