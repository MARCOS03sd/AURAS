<?php
$message = $message ?? '';
/**
 * Gate Progress Helper
 * Muestra contador con colores cambiantes mientras se procesa
 * Colores: 🟥 (rojo) → 🟧 (naranja) → 🟨 (amarillo) → 🟦 (azul) → 🟪 (morado)
 */

function getProgressColor($step) {
    $colors = ['🟥', '🟧', '🟨', '🟦', '🟪', '🟩'];
    return $colors[$step % count($colors)];
}

function getProgressText($step) {
    $texts = [
        'INITIALIZING...',
        'CONNECTING...',
        'PROCESSING...',
        'VALIDATING...',
        'FINALIZING...',
        'COMPLETE'
    ];
    return $texts[min($step, count($texts) - 1)];
}

function updateGateProgress($chatId, $messageId, $step, $cc, $mes, $ano, $cvv, $NameGater, $country, $emoji, $type, $brand, $scheme, $bank, $displayUsername, $userId, $Rank, $keyboard = null) {
    $color = getProgressColor($step);
    $progressText = getProgressText($step);
    $seconds = ($step + 1) * 2;
    
    $text = "<b>[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Gate Auth: >_ \$- Stripe Auth
━━━━━━━━━━━━━━━━
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Status: <code>$progressText $color</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Gateway: <code>$NameGater</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Card: <code>$cc|$mes|$ano|$cvv</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Country: <code>$country - $emoji</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Type: <code>$type - $brand - $scheme</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Bank: <code>$bank</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Time: <code>{$seconds}s</code> | Gate: <code>$NameGater</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Checked by: <a href='tg://user?id=$userId'>$displayUsername</a>[<code>$Rank</code>]
━━━━━━━━━━━━━━━━</b>";

    bot('editMessageText', [
        'chat_id' => $chatId,
        'message_id' => $messageId,
        'text' => $text,
        'parse_mode' => 'HTML',
        'disable_web_page_preview' => true
    ]);
}

function updateGateProgressCharged($chatId, $messageId, $step, $cc, $mes, $ano, $cvv, $NameGater, $country, $emoji, $type, $brand, $scheme, $bank, $displayUsername, $userId, $Rank, $amount = '10$', $keyboard = null) {
    $color = getProgressColor($step);
    $progressText = getProgressText($step);
    $seconds = ($step + 1) * 2;
    
    $text = "<b>[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Gate Charged: >_ \$-Payflow $amount
━━━━━━━━━━━━━━━━
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Status: <code>$progressText $color</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Gateway: <code>$NameGater</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Card: <code>$cc|$mes|$ano|$cvv</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Country: <code>$country - $emoji</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Type: <code>$type - $brand - $scheme</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Bank: <code>$bank</code> 
━━━━━━━━━━━━━━━━
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Time: <code>{$seconds}s</code> | Gate: <code>$NameGater</code>
[<a href='https://t.me/IRUMACHK_BOT/35'>ϟ</a>] Checked by: <a href='tg://user?id=$userId'>$displayUsername</a>[<code>$Rank</code>]
━━━━━━━━━━━━━━━━</b>";

    bot('editMessageText', [
        'chat_id' => $chatId,
        'message_id' => $messageId,
        'text' => $text,
        'parse_mode' => 'HTML',
        'disable_web_page_preview' => true
    ]);
}

function showProgressWithSteps($chatId, $messageId, $totalSteps, $cc, $mes, $ano, $cvv, $NameGater, $country, $emoji, $type, $brand, $scheme, $bank, $displayUsername, $userId, $Rank, $isCharged = false, $amount = '10$') {
    for ($i = 0; $i < $totalSteps; $i++) {
        if ($isCharged) {
            updateGateProgressCharged($chatId, $messageId, $i, $cc, $mes, $ano, $cvv, $NameGater, $country, $emoji, $type, $brand, $scheme, $bank, $displayUsername, $userId, $Rank, $amount);
        } else {
            updateGateProgress($chatId, $messageId, $i, $cc, $mes, $ano, $cvv, $NameGater, $country, $emoji, $type, $brand, $scheme, $bank, $displayUsername, $userId, $Rank);
        }
        usleep(800000);
    }
}

function showSingleProgress($chatId, $messageId, $step, $cc, $mes, $ano, $cvv, $NameGater, $country, $emoji, $type, $brand, $scheme, $bank, $displayUsername, $userId, $Rank) {
    updateGateProgress($chatId, $messageId, $step, $cc, $mes, $ano, $cvv, $NameGater, $country, $emoji, $type, $brand, $scheme, $bank, $displayUsername, $userId, $Rank);
}

function getStatusEmoji($status) {
    $statusLower = strtolower($status);
    if (strpos($statusLower, 'approved') !== false || strpos($statusLower, 'success') !== false || strpos($statusLower, 'cvv') !== false || strpos($statusLower, 'insufficient') !== false) {
        return '🟩';
    } elseif (strpos($statusLower, 'declined') !== false || strpos($statusLower, 'error') !== false || strpos($statusLower, 'failed') !== false) {
        return '❌';
    } elseif (strpos($statusLower, 'processing') !== false) {
        return '🟦';
    } elseif (strpos($statusLower, 'wait') !== false) {
        return '🟥';
    }
    return '🟧';
}
?>
