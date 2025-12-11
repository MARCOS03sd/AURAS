<?php
if (strpos($message, "/panel") === 0 || strpos($message, "!panel") === 0 || strpos($message, ".panel") === 0) {
    is_duro();
    
    $meg = "🌟 PANEL DE VENDEDOR 🌟
    
💎 PLANES PREMIUM:

📘 STUDENT - \$4 USD (17 días)
👤 PERSONAL - \$7 USD (30 días)
💼 BUSINESS - \$8 USD (34 días)

🔹 Gestión Premium:
    
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] /padd
   - Descripción: <code>Añadir premium</code>
   - Ejemplo Plan: <code>/padd 123456789|STUDENT</code>
   - Ejemplo Custom: <code>/padd 123456789|30d</code>
   
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] /premove
   - Descripción: <code>Eliminar premium</code>
   - Ejemplo: <code>/premove 123456789</code>

🔹 Comandos Disponibles:
    
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] .ucrd
   - Descripción: <code>Eliminar créditos</code>
   - Ejemplo: <code>.ucrd 5466915332</code>
   
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] .cred
   - Descripción: <code>Añadir créditos</code>
   - Ejemplo: <code>.cred 5466915332|111</code>
   - Ejemplo Avanzado: <code>.cred 5466915332|1999999|30d (créditos con días)</code>
   
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] /gn
   - Descripción: <code>Crear key</code>
   - Ejemplo: <code>.gn 3d (días), /gn 4m (minutos), /gn 6h (horas)</code>
   
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] /neo
   - Descripción: <code>Crear key </code>
   - Ejemplo: <code>.neo 3d, /neo 4m, /neo 6h</code>
   
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] /ban
   - Descripción: <code>Banear usuario</code>
   - Ejemplo: <code>.ban 5466915332</code>
   
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] /unban
   - Descripción: <code>Desbanear usuario</code>
   - Ejemplo: <code>.unban 5466915332</code>
   
🔹 Gestión de Grupos:
    
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] .gropmod
   - Descripción: <code>Añadir grupos</code>
   - Ejemplo: <code>.gropmod -1005466915332,30d</code>
   
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] .pdelete
   - Descripción: <code>Eliminar premium</code>
   - Ejemplo: <code>.pdelete 5466915332</code>
   
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] .cdelete
   - Descripción: <code>Eliminar grupos</code>
   - Ejemplo: <code>.cdelete -10005466915332</code>
    
🔔 ¡Utiliza estos comandos con precaución!";

    bot('sendMessage', [
        'chat_id' => $chatId,
        'disable_web_page_preview' => true,
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'HTML',
        'text' => "<b>$meg</b>"
    ]);
}
?>
